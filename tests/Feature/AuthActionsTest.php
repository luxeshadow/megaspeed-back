<?php

namespace Tests\Feature;

use App\Actions\Auth\LoginUserAction;
use App\Actions\Auth\LogoutUserAction;
use App\Actions\Auth\RegisterUserAction;
use App\Actions\Auth\ResetUserPasswordAction;
use App\Actions\Auth\SendUserOtpAction;
use App\Actions\Auth\VerifyUserOtpAction;
use App\Enums\Users\UserRolesEnum;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class AuthActionsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_registration_creates_a_customer_without_sending_otp(): void
    {
        Mail::fake();

        $result = app(RegisterUserAction::class)->execute([
            'fullname' => 'Alice',
            'username' => 'alice',
            'phone' => '+15145550123',
            'has_accepted_policy' => true,
            'email' => 'alice@example.com',
            'password' => 'Secret-password-123!',
        ]);

        $user = $result['user'];
        $this->assertSame('5.00', $result['wallet']->fresh()->balance);
        $this->assertDatabaseHas('wallet_transactions', ['wallet_id' => $result['wallet']->id, 'type' => 'bonus', 'direction' => 'credit', 'amount' => '5.00']);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'fullname' => 'Alice',
            'username' => 'alice',
            'phone' => '+15145550123',
            'has_accepted_policy' => true, 'email' => 'alice@example.com']);
        $this->assertTrue(Hash::check('Secret-password-123!', $user->password));
        $this->assertTrue($user->hasRole(UserRolesEnum::CUSTOMER->value));
        $this->assertNull($user->email_verified_at);
        Mail::assertNothingSent();
    }

    public function test_login_returns_a_token_without_email_verification_or_otp(): void
    {
        $user = User::factory()->unverified()->create();
        Mail::fake();

        $result = (new LoginUserAction)->execute(['credential' => $user->email, 'password' => 'password']);

        $this->assertTrue($result['user']->is($user));
        $this->assertTrue(PersonalAccessToken::findToken($result['token'])->tokenable->is($user));
        Mail::assertNothingSent();
    }

    public function test_login_rejects_a_wrong_password_without_creating_a_token(): void
    {
        $user = User::factory()->create();

        try {
            (new LoginUserAction)->execute(['credential' => $user->email, 'password' => 'wrong-password']);
            $this->fail('Les identifiants incorrects doivent être refusés.');
        } catch (ValidationException $exception) {
            $this->assertSame(['Identifiant ou mot de passe incorrect.'], $exception->errors()['credential']);
        }

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_login_rejects_an_unknown_email(): void
    {
        $this->expectException(ValidationException::class);

        (new LoginUserAction)->execute(['credential' => 'unknown@example.com', 'password' => 'password']);
    }

    public function test_logout_only_revokes_the_current_token(): void
    {
        $user = User::factory()->create();
        $current = $user->createToken('current');
        $other = $user->createToken('other');
        $user->withAccessToken($current->accessToken);

        (new LogoutUserAction)->execute($user);

        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $current->accessToken->id]);
        $this->assertDatabaseHas('personal_access_tokens', ['id' => $other->accessToken->id]);
    }

    public function test_logout_without_a_current_token_keeps_other_tokens(): void
    {
        $user = User::factory()->create();
        $other = $user->createToken('other');

        (new LogoutUserAction)->execute($user);

        $this->assertDatabaseHas('personal_access_tokens', ['id' => $other->accessToken->id]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        config(['cache.default' => 'array', 'cache.limiter' => 'array']);
        Cache::flush();
    }

    private function resetToken(User $user): string
    {
        Mail::fake();
        app(SendUserOtpAction::class)->execute($user);
        $mail = Mail::sent(OtpMail::class)->first();

        return app(VerifyUserOtpAction::class)->execute($user->email, $mail->otp);
    }

    public function test_password_reset_email_contains_a_six_character_otp(): void
    {
        $user = User::factory()->create();
        Mail::fake();
        app(SendUserOtpAction::class)->execute($user);

        Mail::assertSent(OtpMail::class, function (OtpMail $mail) use ($user): bool {
            $this->assertMatchesRegularExpression('/^[A-Z0-9]{6}$/', $mail->otp);
            $this->assertSame(hash('sha256', $mail->otp), Cache::get("password-reset:otp:{$user->email}"));
            $mail->assertSeeInHtml('Megaspeed');

            return $mail->hasTo($user->email);
        });
    }

    public function test_password_reset_emails_are_throttled(): void
    {
        $user = User::factory()->create();
        Mail::fake();
        app(SendUserOtpAction::class)->execute($user);

        try {
            app(SendUserOtpAction::class)->execute($user);
            $this->fail('Un second envoi immédiat doit être refusé.');
        } catch (HttpException $exception) {
            $this->assertSame(429, $exception->getStatusCode());
        }

        Mail::assertSentCount(1);
    }

    public function test_password_reset_changes_password_revokes_tokens_and_consumes_the_token(): void
    {
        $user = User::factory()->create();
        $oldRememberToken = $user->remember_token;
        $user->createToken('device');
        $token = $this->resetToken($user);
        $this->assertNull(Cache::get("password-reset:otp:{$user->email}"));

        app(ResetUserPasswordAction::class)->execute([
            'email' => $user->email, 'token' => $token, 'password' => 'New-password-123!',
        ]);

        $this->assertTrue(Hash::check('New-password-123!', $user->fresh()->password));
        $this->assertNotSame($oldRememberToken, $user->fresh()->remember_token);
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertNull(Cache::get("password-reset:token:{$user->email}"));
    }

    public function test_password_reset_rejects_an_invalid_token_without_changing_credentials(): void
    {
        $user = User::factory()->create();
        $user->createToken('device');
        $this->resetToken($user);

        try {
            app(ResetUserPasswordAction::class)->execute([
                'email' => $user->email, 'token' => 'invalid-token', 'password' => 'New-password-123!',
            ]);
            $this->fail('Un token invalide doit être refusé.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('token', $exception->errors());
        }

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_password_reset_rejects_an_expired_token(): void
    {
        $this->freezeTime();
        $user = User::factory()->create();
        $token = $this->resetToken($user);
        $this->travel(11)->minutes();
        $this->expectException(ValidationException::class);

        app(ResetUserPasswordAction::class)->execute([
            'email' => $user->email, 'token' => $token, 'password' => 'New-password-123!',
        ]);
    }

    public function test_password_reset_rejects_the_previous_password_without_consuming_the_token(): void
    {
        $user = User::factory()->create();
        $token = $this->resetToken($user);

        try {
            app(ResetUserPasswordAction::class)->execute([
                'email' => $user->email, 'token' => $token, 'password' => 'password',
            ]);
            $this->fail('Le nouveau mot de passe doit être différent.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('password', $exception->errors());
        }

        $this->assertSame(hash('sha256', $token), Cache::get("password-reset:token:{$user->email}"));
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }
}

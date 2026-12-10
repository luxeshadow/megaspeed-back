<?php

namespace Tests\Feature;

use App\Actions\Auth\LoginUserAction;
use App\Actions\Auth\LogoutUserAction;
use App\Actions\Auth\RegisterUserAction;
use App\Actions\Auth\ResetUserPasswordAction;
use App\Actions\Auth\SendPasswordResetLinkAction;
use App\Enums\Users\UserRolesEnum;
use App\Mail\PasswordResetLinkMail;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class AuthActionsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_registration_creates_a_customer_without_sending_otp(): void
    {
        Mail::fake();

        $user = (new RegisterUserAction)->execute([
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => 'Secret-password-123!',
        ]);

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Alice', 'email' => 'alice@example.com']);
        $this->assertTrue(Hash::check('Secret-password-123!', $user->password));
        $this->assertTrue($user->hasRole(UserRolesEnum::CUSTOMER->value));
        $this->assertNull($user->email_verified_at);
        Mail::assertNothingSent();
    }

    public function test_login_returns_a_token_without_email_verification_or_otp(): void
    {
        $user = User::factory()->unverified()->create();
        Mail::fake();

        $result = (new LoginUserAction)->execute(['email' => $user->email, 'password' => 'password']);

        $this->assertTrue($result['user']->is($user));
        $this->assertTrue(PersonalAccessToken::findToken($result['token'])->tokenable->is($user));
        Mail::assertNothingSent();
    }

    public function test_login_rejects_a_wrong_password_without_creating_a_token(): void
    {
        $user = User::factory()->create();

        try {
            (new LoginUserAction)->execute(['email' => $user->email, 'password' => 'wrong-password']);
            $this->fail('Les identifiants incorrects doivent être refusés.');
        } catch (ValidationException $exception) {
            $this->assertSame(['Email ou mot de passe incorrect.'], $exception->errors()['email']);
        }

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_login_rejects_an_unknown_email(): void
    {
        $this->expectException(ValidationException::class);

        (new LoginUserAction)->execute(['email' => 'unknown@example.com', 'password' => 'password']);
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

    public function test_password_reset_email_contains_a_valid_frontend_link(): void
    {
        $user = User::factory()->create();
        config(['app.frontend_url' => 'https://megaspeed.example/']);
        Mail::fake();

        (new SendPasswordResetLinkAction)->execute($user);

        Mail::assertSent(PasswordResetLinkMail::class, function (PasswordResetLinkMail $mail) use ($user): bool {
            parse_str(parse_url($mail->resetUrl, PHP_URL_QUERY), $query);
            $this->assertSame('https://megaspeed.example/auth/new-password', strtok($mail->resetUrl, '?'));
            $this->assertSame($user->email, $query['email']);
            $this->assertTrue(Password::tokenExists($user, $query['token']));
            $mail->assertSeeInHtml('Megaspeed');

            return $mail->hasTo($user->email);
        });
    }

    public function test_password_reset_emails_are_throttled(): void
    {
        $user = User::factory()->create();
        Password::createToken($user);
        Mail::fake();

        try {
            (new SendPasswordResetLinkAction)->execute($user);
            $this->fail('Un second envoi immédiat doit être refusé.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('email', $exception->errors());
        }

        Mail::assertNothingSent();
    }

    public function test_password_reset_changes_password_revokes_tokens_and_consumes_the_link(): void
    {
        $user = User::factory()->create();
        $oldRememberToken = $user->remember_token;
        $user->createToken('device');
        $token = Password::createToken($user);

        (new ResetUserPasswordAction)->execute($user, $token, 'New-password-123!');

        $this->assertTrue(Hash::check('New-password-123!', $user->fresh()->password));
        $this->assertNotSame($oldRememberToken, $user->fresh()->remember_token);
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertFalse(Password::tokenExists($user, $token));
    }

    public function test_password_reset_rejects_an_invalid_link_without_changing_credentials(): void
    {
        $user = User::factory()->create();
        $user->createToken('device');

        try {
            (new ResetUserPasswordAction)->execute($user, 'invalid-token', 'New-password-123!');
            $this->fail('Un lien invalide doit être refusé.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('token', $exception->errors());
        }

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_password_reset_rejects_an_expired_link(): void
    {
        $this->freezeTime();
        $user = User::factory()->create();
        $token = Password::createToken($user);
        $this->travel(61)->minutes();

        $this->expectException(ValidationException::class);

        (new ResetUserPasswordAction)->execute($user, $token, 'New-password-123!');
    }

    public function test_password_reset_rejects_the_previous_password_without_consuming_the_link(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        try {
            (new ResetUserPasswordAction)->execute($user, $token, 'password');
            $this->fail('Le nouveau mot de passe doit être différent.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('password', $exception->errors());
        }

        $this->assertTrue(Password::tokenExists($user, $token));
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }
}

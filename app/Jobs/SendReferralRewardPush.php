<?php

namespace App\Jobs;

use App\Enums\Notifications\NotificationTypeEnum;
use App\Models\Device;
use App\Models\Notification;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SendReferralRewardPush implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60;

    public function __construct(public int $notificationId, public int $deviceId) {}

    public function backoff(): array
    {
        return [10, 60];
    }

    public function handle(): void
    {
        $notification = Notification::find($this->notificationId);
        $device = Device::find($this->deviceId);

        if (! $notification || ! in_array($notification->type, [NotificationTypeEnum::REFERRAL_REWARD->value, NotificationTypeEnum::TRANSFER_COMPLETED->value], true) || ! $device
            || $device->user_id !== $notification->user_id || $device->status !== 'active'
            || ! $device->device_token) {
            return;
        }

        $projectId = config('services.firebase.project_id');
        $credentialsPath = config('services.firebase.credentials');

        if (! $projectId || ! $credentialsPath || ! is_readable($credentialsPath)) {
            throw new RuntimeException('Configurez FIREBASE_PROJECT_ID et FIREBASE_CREDENTIALS pour les notifications push.');
        }

        $accessToken = Cache::remember(
            'firebase:access-token:'.hash('sha256', $projectId.'|'.$credentialsPath),
            now()->addMinutes(50),
            function () use ($credentialsPath): string {
                $credentials = new ServiceAccountCredentials(
                    'https://www.googleapis.com/auth/firebase.messaging',
                    $credentialsPath,
                );

                $token = $credentials->fetchAuthToken();

                if (empty($token['access_token'])) {
                    throw new RuntimeException('Impossible d’obtenir le token Firebase.');
                }

                return $token['access_token'];
            },
        );

        $metadata = $notification->metadata ?? [];
        $response = Http::withToken($accessToken)
            ->connectTimeout(5)
            ->timeout(20)
            ->post('https://fcm.googleapis.com/v1/projects/'.rawurlencode($projectId).'/messages:send', [
                'message' => [
                    'token' => $device->device_token,
                    'notification' => [
                        'title' => $notification->title,
                        'body' => $notification->message,
                    ],
                    'data' => [
                        'notification_id' => (string) $notification->id,
                        'type' => $notification->type,
                        'referral_id' => (string) ($metadata['referral_id'] ?? ''),
                        'transfer_id' => (string) ($metadata['transfer_id'] ?? ''),
                        'amount' => (string) ($metadata['amount'] ?? ''),
                        'currency' => (string) ($metadata['currency'] ?? ''),
                    ],
                    'android' => ['collapse_key' => $notification->type.'_'.$notification->id],
                    'apns' => ['headers' => ['apns-collapse-id' => $notification->type.'_'.$notification->id]],
                ],
            ]);

        $errorCodes = array_column($response->json('error.details') ?? [], 'errorCode');

        if (in_array('UNREGISTERED', $errorCodes, true)) {
            $device->update(['status' => 'inactive']);

            return;
        }

        if ($response->clientError() && $response->status() !== 429) {
            $this->fail(new RuntimeException('Firebase a refusé le push : HTTP '.$response->status()));

            return;
        }

        $response->throw();
    }
}

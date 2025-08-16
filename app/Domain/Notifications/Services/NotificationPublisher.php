<?php

namespace App\Domain\Notifications\Services;

use App\Models\User;
use App\Notifications\TypedNotification;
use App\Domain\Notifications\DTOs\ComposeNotificationData;

class NotificationPublisher
{
    public function __construct() {}

    public function send(ComposeNotificationData $data): array
    {
        $sent = 0;
        $skipped = 0;

        if ($data->destination === 'user') {
            $u = User::findOrFail($data->userId);
            $this->notifyIfEnabled($u, $data, $sent, $skipped);
            return compact('sent', 'skipped');
        }


        User::chunk(1000, function ($rows) use ($data, &$sent, &$skipped) {
            foreach ($rows as $u) {
                $this->notifyIfEnabled($u, $data, $sent, $skipped);
            }
        });

        return compact('sent', 'skipped'); // skipped remains 0 for 'all' since we pre-filter
    }

    private function notifyIfEnabled(User $u, ComposeNotificationData $data, int &$sent, int &$skipped): void
    {
        if (! $u->notifications_enabled) {
            $skipped++;
            return;
        }
        $u->notify(new TypedNotification($data->type, $data->text, $data->expiresIso, $data->batchId));
        $sent++;
    }
}

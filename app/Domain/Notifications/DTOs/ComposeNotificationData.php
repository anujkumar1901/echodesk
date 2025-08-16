<?php
namespace App\Domain\Notifications\DTOs;

class ComposeNotificationData
{
    public function __construct(
        public string $type,
        public string $text,
        public ?string $expiresIso,
        public string $destination, // 'all'|'user'
        public ?int $userId,
        public ?string $batchId
    ) {}
}

<?php

namespace App\Jobs;

use App\Models\PollutionTest;
use App\Services\Messaging\PucExpiryReminderService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendPucExpiryWhatsAppJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(
        public readonly int $pollutionTestId,
        public readonly ?int $reminderDays = null,
    ) {
        $this->onQueue('notifications');
    }

    public function handle(PucExpiryReminderService $reminderService): void
    {
        $test = PollutionTest::with(['vehicle', 'center'])->find($this->pollutionTestId);

        if (! $test) {
            return;
        }

        $reminderService->sendWhatsApp($test, $this->reminderDays);
    }
}

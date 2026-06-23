<?php

namespace App\Console\Commands;

use App\Jobs\SendPucExpirySmsJob;
use App\Jobs\SendPucExpiryWhatsAppJob;
use App\Services\Messaging\PucExpiryReminderService;
use Illuminate\Console\Command;

class SendPucExpiryRemindersCommand extends Command
{
    protected $signature = 'puc:send-expiry-reminders
                            {--days= : Days before expiry to send reminder (default from config)}
                            {--sync : Send immediately instead of queueing jobs}
                            {--sms-only : Send SMS only}
                            {--whatsapp-only : Send WhatsApp only}';

    protected $description = 'Queue SMS and WhatsApp reminders for PUC certificates expiring soon';

    public function handle(PucExpiryReminderService $reminderService): int
    {
        $days = (int) ($this->option('days') ?: config('msg91.puc_expiry_reminder_days', 7));
        $tests = $reminderService->testsDueForReminder($days);

        if ($tests->isEmpty()) {
            $this->info("No PUC certificates expiring in {$days} day(s).");

            return self::SUCCESS;
        }

        $sendSms      = ! $this->option('whatsapp-only');
        $sendWhatsApp = ! $this->option('sms-only');
        $sync         = (bool) $this->option('sync');
        $queued       = 0;

        $this->info("Found {$tests->count()} certificate(s) expiring in {$days} day(s).");

        foreach ($tests as $test) {
            $reg = $test->vehicle?->registration_number ?? 'unknown';

            if ($sendSms) {
                if ($sync) {
                    $log = $reminderService->sendSms($test, $days);
                    $this->line("SMS [{$reg}]: {$log->status}");
                } else {
                    SendPucExpirySmsJob::dispatch($test->id, $days);
                    $this->line("SMS [{$reg}]: queued");
                }
                $queued++;
            }

            if ($sendWhatsApp) {
                if ($sync) {
                    $log = $reminderService->sendWhatsApp($test, $days);
                    $this->line("WhatsApp [{$reg}]: {$log->status}");
                } else {
                    SendPucExpiryWhatsAppJob::dispatch($test->id, $days);
                    $this->line("WhatsApp [{$reg}]: queued");
                }
                $queued++;
            }
        }

        $mode = $sync ? 'processed' : 'queued';
        $this->info("Done — {$queued} reminder(s) {$mode}.");

        if (! config('msg91.enabled')) {
            $this->warn('MSG91_ENABLED=false — messages are logged only until you enable and configure MSG91.');
        }

        return self::SUCCESS;
    }
}

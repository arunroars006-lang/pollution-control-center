<?php

namespace App\Services\Messaging;

use App\Models\NotificationLog;
use App\Models\PollutionTest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class PucExpiryReminderService
{
    public function __construct(
        private readonly Msg91SmsGateway $sms,
        private readonly Msg91WhatsAppGateway $whatsapp,
    ) {}

    public function reminderTypeForDays(int $days): string
    {
        return NotificationLog::REMINDER_PUC_EXPIRY . "_{$days}d";
    }

    /**
     * @return Collection<int, PollutionTest>
     */
    public function testsDueForReminder(?int $days = null): Collection
    {
        $days = $days ?? (int) config('msg91.puc_expiry_reminder_days', 7);
        $targetDate = now()->addDays($days)->toDateString();

        return PollutionTest::query()
            ->with(['vehicle', 'center'])
            ->where('result', 'pass')
            ->whereDate('valid_until', $targetDate)
            ->whereHas('vehicle', function ($query) {
                $query->whereNotNull('owner_phone')
                    ->where('owner_phone', '!=', '');
            })
            ->get();
    }

    /**
     * @return array<string, string>
     */
    public function buildVariables(PollutionTest $test): array
    {
        $vehicle = $test->vehicle;
        $center  = $test->center;

        return [
            'owner_name'           => $vehicle?->owner_name ?: 'Customer',
            'registration_number'  => $vehicle?->formatted_reg_number ?? $vehicle?->registration_number ?? 'N/A',
            'expiry_date'          => $test->valid_until?->format('d-M-Y') ?? 'N/A',
            'center_name'          => $center?->name ?? config('msg91.center_display_name'),
            'certificate_number'   => $test->certificate_number ?? 'N/A',
        ];
    }

    public function alreadySent(PollutionTest $test, string $channel, string $reminderType): bool
    {
        return NotificationLog::query()
            ->where('pollution_test_id', $test->id)
            ->where('channel', $channel)
            ->where('reminder_type', $reminderType)
            ->where('status', NotificationLog::STATUS_SENT)
            ->exists();
    }

    public function sendSms(PollutionTest $test, ?int $days = null): NotificationLog
    {
        $days         = $days ?? (int) config('msg91.puc_expiry_reminder_days', 7);
        $reminderType = $this->reminderTypeForDays($days);
        $phone        = PhoneNumber::normalize($test->vehicle?->owner_phone);
        $variables    = $this->buildVariables($test);

        $log = NotificationLog::firstOrCreate(
            [
                'pollution_test_id' => $test->id,
                'channel'           => NotificationLog::CHANNEL_SMS,
                'reminder_type'     => $reminderType,
            ],
            [
                'phone'   => $phone ?? '',
                'status'  => NotificationLog::STATUS_PENDING,
                'payload' => $variables,
            ]
        );

        if (! $phone) {
            $log->markFailed('Invalid or missing owner phone number.');

            return $log;
        }

        if ($this->alreadySent($test, NotificationLog::CHANNEL_SMS, $reminderType)) {
            return $log;
        }

        if (! $this->sms->isEnabled() && config('msg91.enabled')) {
            $log->markFailed('MSG91 SMS credentials are incomplete.');

            return $log;
        }

        try {
            $result = $this->sms->sendTemplate($phone, $variables);

            if ($result['success']) {
                if ($result['dry_run']) {
                    Log::info('PUC expiry SMS dry-run', [
                        'pollution_test_id' => $test->id,
                        'phone'             => $phone,
                        'variables'         => $variables,
                    ]);
                    $log->update([
                        'status'            => NotificationLog::STATUS_SKIPPED,
                        'provider_response' => 'Dry-run — MSG91 disabled',
                        'payload'           => $variables,
                    ]);
                } else {
                    $log->markSent(
                        $result['message_id'],
                        is_string($result['response']) ? $result['response'] : json_encode($result['response'])
                    );
                }
            } else {
                $log->markFailed(
                    'MSG91 SMS API returned failure.',
                    is_string($result['response']) ? $result['response'] : json_encode($result['response'])
                );
            }
        } catch (\Throwable $e) {
            Log::error('PUC expiry SMS failed', [
                'pollution_test_id' => $test->id,
                'error'             => $e->getMessage(),
            ]);
            $log->markFailed($e->getMessage());
        }

        return $log;
    }

    public function sendWhatsApp(PollutionTest $test, ?int $days = null): NotificationLog
    {
        $days         = $days ?? (int) config('msg91.puc_expiry_reminder_days', 7);
        $reminderType = $this->reminderTypeForDays($days);
        $phone        = PhoneNumber::normalize($test->vehicle?->owner_phone);
        $variables    = $this->buildVariables($test);

        $log = NotificationLog::firstOrCreate(
            [
                'pollution_test_id' => $test->id,
                'channel'           => NotificationLog::CHANNEL_WHATSAPP,
                'reminder_type'     => $reminderType,
            ],
            [
                'phone'   => $phone ?? '',
                'status'  => NotificationLog::STATUS_PENDING,
                'payload' => $variables,
            ]
        );

        if (! $phone) {
            $log->markFailed('Invalid or missing owner phone number.');

            return $log;
        }

        if ($this->alreadySent($test, NotificationLog::CHANNEL_WHATSAPP, $reminderType)) {
            return $log;
        }

        if (! $this->whatsapp->isEnabled() && config('msg91.enabled')) {
            $log->markFailed('MSG91 WhatsApp credentials are incomplete.');

            return $log;
        }

        try {
            $result = $this->whatsapp->sendTemplate($phone, $variables);

            if ($result['success']) {
                if ($result['dry_run']) {
                    Log::info('PUC expiry WhatsApp dry-run', [
                        'pollution_test_id' => $test->id,
                        'phone'             => $phone,
                        'variables'         => $variables,
                    ]);
                    $log->update([
                        'status'            => NotificationLog::STATUS_SKIPPED,
                        'provider_response' => 'Dry-run — MSG91 disabled',
                        'payload'           => $variables,
                    ]);
                } else {
                    $log->markSent(
                        $result['message_id'],
                        is_string($result['response']) ? $result['response'] : json_encode($result['response'])
                    );
                }
            } else {
                $log->markFailed(
                    'MSG91 WhatsApp API returned failure.',
                    is_string($result['response']) ? $result['response'] : json_encode($result['response'])
                );
            }
        } catch (\Throwable $e) {
            Log::error('PUC expiry WhatsApp failed', [
                'pollution_test_id' => $test->id,
                'error'             => $e->getMessage(),
            ]);
            $log->markFailed($e->getMessage());
        }

        return $log;
    }
}

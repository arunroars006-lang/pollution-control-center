<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationLog extends Model
{
    public const CHANNEL_SMS = 'sms';

    public const CHANNEL_WHATSAPP = 'whatsapp';

    public const STATUS_PENDING = 'pending';

    public const STATUS_SENT = 'sent';

    public const STATUS_FAILED = 'failed';

    public const STATUS_SKIPPED = 'skipped';

    public const REMINDER_PUC_EXPIRY = 'puc_expiry';

    protected $fillable = [
        'pollution_test_id',
        'channel',
        'reminder_type',
        'phone',
        'status',
        'provider_message_id',
        'provider_response',
        'error_message',
        'payload',
        'sent_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'sent_at' => 'datetime',
    ];

    public function pollutionTest(): BelongsTo
    {
        return $this->belongsTo(PollutionTest::class);
    }

    public function markSent(?string $providerMessageId = null, ?string $providerResponse = null): void
    {
        $this->update([
            'status'              => self::STATUS_SENT,
            'provider_message_id' => $providerMessageId,
            'provider_response'   => $providerResponse,
            'error_message'       => null,
            'sent_at'             => now(),
        ]);
    }

    public function markFailed(string $error, ?string $providerResponse = null): void
    {
        $this->update([
            'status'            => self::STATUS_FAILED,
            'error_message'     => $error,
            'provider_response' => $providerResponse,
        ]);
    }
}

<?php

namespace App\Services\Messaging;

use RuntimeException;

class Msg91SmsGateway
{
    public function __construct(
        private readonly Msg91Client $client,
    ) {}

    public function isEnabled(): bool
    {
        return config('msg91.sms.enabled')
            && config('msg91.sms.template_id')
            && config('msg91.sms.sender_id');
    }

    /**
     * @param  array<string, string>  $variables  e.g. owner_name, registration_number, …
     * @return array{success: bool, dry_run: bool, message_id: ?string, response: mixed}
     */
    public function sendTemplate(string $mobile, array $variables): array
    {
        if (! $this->isEnabled()) {
            throw new RuntimeException('MSG91 SMS is not configured. Set MSG91_SMS_SENDER_ID and MSG91_SMS_TEMPLATE_ID.');
        }

        $normalized = PhoneNumber::normalize($mobile);
        if (! $normalized) {
            throw new RuntimeException('Invalid mobile number for SMS.');
        }

        $payload = [
            'template_id' => config('msg91.sms.template_id'),
            'sender'      => config('msg91.sms.sender_id'),
            'short_url'   => config('msg91.sms.short_url', '0'),
            'mobiles'     => $normalized,
        ];

        foreach (config('msg91.sms.variable_map', []) as $varKey => $field) {
            $payload[$varKey] = $variables[$field] ?? '';
        }

        $result = $this->client->post('/flow/', $payload);

        return [
            'success'    => $result['success'],
            'dry_run'    => $result['dry_run'],
            'message_id' => $this->extractMessageId($result['data']),
            'response'   => $result['data'],
        ];
    }

    private function extractMessageId(mixed $data): ?string
    {
        if (! is_array($data)) {
            return null;
        }

        return $data['request_id'] ?? $data['message_id'] ?? $data['id'] ?? null;
    }
}

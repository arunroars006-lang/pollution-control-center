<?php

namespace App\Services\Messaging;

use RuntimeException;

class Msg91WhatsAppGateway
{
    public function __construct(
        private readonly Msg91Client $client,
    ) {}

    public function isEnabled(): bool
    {
        return config('msg91.whatsapp.enabled')
            && config('msg91.whatsapp.integrated_number')
            && config('msg91.whatsapp.template_name');
    }

    /**
     * @param  array<string, string>  $variables
     * @return array{success: bool, dry_run: bool, message_id: ?string, response: mixed}
     */
    public function sendTemplate(string $mobile, array $variables): array
    {
        if (! $this->isEnabled()) {
            throw new RuntimeException('MSG91 WhatsApp is not configured. Set MSG91_WHATSAPP_INTEGRATED_NUMBER and MSG91_WHATSAPP_TEMPLATE_NAME.');
        }

        $normalized = PhoneNumber::normalize($mobile);
        if (! $normalized) {
            throw new RuntimeException('Invalid mobile number for WhatsApp.');
        }

        $components = [];
        foreach (config('msg91.whatsapp.component_map', []) as $componentKey => $field) {
            $components[$componentKey] = [
                'type'  => 'text',
                'value' => (string) ($variables[$field] ?? ''),
            ];
        }

        $payload = [
            'integrated_number' => config('msg91.whatsapp.integrated_number'),
            'content_type'      => 'template',
            'payload'           => [
                'messaging_product' => 'whatsapp',
                'type'              => 'template',
                'template'          => [
                    'name' => config('msg91.whatsapp.template_name'),
                    'language' => [
                        'code'   => config('msg91.whatsapp.language', 'en'),
                        'policy' => 'deterministic',
                    ],
                    'to_and_components' => [
                        [
                            'to'         => [$normalized],
                            'components' => $components,
                        ],
                    ],
                ],
            ],
        ];

        $result = $this->client->post('/whatsapp/whatsapp-outbound-message/bulk/', $payload);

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

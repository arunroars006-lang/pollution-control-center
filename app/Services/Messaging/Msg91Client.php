<?php

namespace App\Services\Messaging;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class Msg91Client
{
    public function isConfigured(): bool
    {
        return (bool) config('msg91.auth_key');
    }

    public function isEnabled(): bool
    {
        return (bool) config('msg91.enabled') && $this->isConfigured();
    }

    /**
     * @return array{success: bool, dry_run: bool, data: mixed, raw: ?string}
     */
    public function post(string $path, array $payload): array
    {
        if (! config('msg91.enabled')) {
            Log::info('MSG91 dry-run (disabled)', [
                'path'    => $path,
                'payload' => $payload,
            ]);

            return [
                'success' => true,
                'dry_run' => true,
                'data'    => ['message' => 'MSG91 disabled — logged only'],
                'raw'     => null,
            ];
        }

        if (! $this->isConfigured()) {
            throw new RuntimeException('MSG91 auth key is not configured.');
        }

        $url = rtrim(config('msg91.base_url'), '/') . '/' . ltrim($path, '/');

        $response = Http::timeout(30)
            ->withHeaders([
                'authkey'      => config('msg91.auth_key'),
                'Content-Type' => 'application/json',
                'accept'       => 'application/json',
            ])
            ->post($url, $payload);

        return $this->parseResponse($response);
    }

  /**
     * @return array{success: bool, dry_run: bool, data: mixed, raw: ?string}
     */
    private function parseResponse(Response $response): array
    {
        $raw  = $response->body();
        $data = $response->json() ?? $raw;

        $success = $response->successful() && $this->responseIndicatesSuccess($data);

        if (! $success) {
            Log::warning('MSG91 API error', [
                'status' => $response->status(),
                'body'   => $raw,
            ]);
        }

        return [
            'success' => $success,
            'dry_run' => false,
            'data'    => $data,
            'raw'     => is_string($raw) ? $raw : null,
        ];
    }

    private function responseIndicatesSuccess(mixed $data): bool
    {
        if (! is_array($data)) {
            return true;
        }

        if (isset($data['type']) && strtolower((string) $data['type']) === 'success') {
            return true;
        }

        if (isset($data['status']) && in_array(strtolower((string) $data['status']), ['success', 'sent', 'queued'], true)) {
            return true;
        }

        if (isset($data['message']) && is_string($data['message']) && str_contains(strtolower($data['message']), 'success')) {
            return true;
        }

        return ! isset($data['type']) || strtolower((string) $data['type']) !== 'error';
    }
}

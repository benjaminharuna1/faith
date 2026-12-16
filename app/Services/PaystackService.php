<?php

namespace App\Services;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaystackService
{
    protected const BASE_URL = 'https://api.paystack.co';

    public static function enabled(): bool
    {
        return setting_enabled('paystack_enabled', false)
            && filled((string) setting('paystack_secret_key', ''));
    }

    public static function publicKey(): string
    {
        return (string) setting('paystack_public_key', '');
    }

    public static function currency(): string
    {
        return (string) setting('paystack_currency', 'NGN');
    }

    /**
     * Initialize a Paystack transaction for a donation.
     *
     * @return array{authorization_url: string, reference: string}|null
     */
    public static function initialize(Donation $donation, string $callbackUrl): ?array
    {
        $secret = (string) setting('paystack_secret_key', '');

        if ($secret === '') {
            return null;
        }

        try {
            $response = Http::withToken($secret)
                ->acceptJson()
                ->timeout(20)
                ->post(static::BASE_URL.'/transaction/initialize', [
                    'email' => $donation->email,
                    'amount' => (int) round(((float) $donation->amount) * 100),
                    'currency' => $donation->currency,
                    'reference' => $donation->reference,
                    'callback_url' => $callbackUrl,
                    'metadata' => [
                        'donation_id' => $donation->id,
                        'name' => $donation->name,
                        'phone' => $donation->phone,
                        'purpose' => $donation->purpose,
                    ],
                ]);

            $json = $response->json();

            if ($response->failed() || ! ($json['status'] ?? false) || empty($json['data']['authorization_url'])) {
                Log::error('Paystack initialize failed', [
                    'donation' => $donation->reference,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            $data = $json['data'];
            $donation->update([
                'paystack_reference' => $data['reference'] ?? $donation->reference,
                'metadata' => array_merge($donation->metadata ?? [], [
                    'paystack_initialized' => [
                        'reference' => $data['reference'] ?? null,
                        'access_code' => $data['access_code'] ?? null,
                    ],
                ]),
            ]);

            return [
                'authorization_url' => $data['authorization_url'],
                'reference' => $data['reference'] ?? $donation->reference,
            ];
        } catch (\Throwable $e) {
            Log::error('Paystack initialize exception', [
                'donation' => $donation->reference,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Verify a transaction by reference.
     *
     * @return array<string, mixed>|null
     */
    public static function verify(string $reference): ?array
    {
        $secret = (string) setting('paystack_secret_key', '');

        if ($secret === '') {
            return null;
        }

        try {
            $response = Http::withToken($secret)
                ->acceptJson()
                ->timeout(20)
                ->get(static::BASE_URL.'/transaction/verify/'.rawurlencode($reference));

            $json = $response->json();

            if ($response->failed() || ! ($json['status'] ?? false)) {
                return null;
            }

            return $json['data'] ?? null;
        } catch (\Throwable $e) {
            Log::error('Paystack verify exception', ['reference' => $reference, 'error' => $e->getMessage()]);

            return null;
        }
    }

    public static function verifyWebhookSignature(Request $request): bool
    {
        $secret = (string) setting('paystack_secret_key', '');
        $signature = (string) $request->header('x-paystack-signature', '');

        if ($secret === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha512', $request->getContent(), $secret);

        return hash_equals($expected, $signature);
    }
}

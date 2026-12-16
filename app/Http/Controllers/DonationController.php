<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Services\CaptchaService;
use App\Services\PaystackService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DonationController extends Controller
{
    public function start(Request $request): RedirectResponse
    {
        if (! CaptchaService::verify($request)) {
            throw ValidationException::withMessages([
                'captcha' => 'Please complete the security check correctly and try again.',
            ]);
        }

        $validated = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:60'],
            'amount' => ['required', 'numeric', 'min:100', 'max:100000000'],
            'purpose' => ['nullable', Rule::in(array_keys(Donation::purposes()))],
            'payment_method' => ['required', Rule::in(['paystack', 'bank_transfer'])],
            'message' => ['nullable', 'string', 'max:2000'],
        ], [
            'amount.min' => 'The donation amount must be at least 100.',
        ])->validate();

        $method = $validated['payment_method'];

        if ($method === 'paystack' && ! PaystackService::enabled()) {
            $method = 'bank_transfer';
        }

        do {
            $reference = 'FFG-'.strtoupper(Str::random(10));
        } while (Donation::query()->where('reference', $reference)->exists());

        $donation = Donation::query()->create([
            'reference' => $reference,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'amount' => $validated['amount'],
            'currency' => PaystackService::currency(),
            'channel' => $method,
            'status' => 'pending',
            'purpose' => $validated['purpose'] ?? 'General Fund',
            'message' => $validated['message'] ?? null,
            'metadata' => [
                'ip' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
            ],
        ]);

        if ($method === 'paystack') {
            $initialized = PaystackService::initialize($donation, route('donations.callback'));

            if (! $initialized) {
                $donation->update(['status' => 'failed']);

                throw ValidationException::withMessages([
                    'payment_method' => "We couldn't reach Paystack to start your payment. Please try again or choose bank transfer.",
                ]);
            }

            return redirect()->away($initialized['authorization_url']);
        }

        return redirect()
            ->route('donations.show', $donation->reference)
            ->with('success', 'Thank you! Your donation pledge has been recorded. Complete your bank transfer using the reference below.');
    }

    public function callback(Request $request): RedirectResponse
    {
        $reference = (string) ($request->query('reference') ?: $request->query('trxref') ?: '');

        if ($reference === '') {
            abort(404);
        }

        $donation = Donation::query()
            ->where('reference', $reference)
            ->orWhere('paystack_reference', $reference)
            ->firstOrFail();

        if ($donation->status !== 'completed') {
            $verifyReference = $donation->paystack_reference ?: $reference;
            $verified = PaystackService::verify($verifyReference);

            if ($verified && ($verified['status'] ?? null) === 'success') {
                $expected = (int) round(((float) $donation->amount) * 100);
                $paid = (int) ($verified['amount'] ?? 0);

                if ($paid >= $expected) {
                    $donation->update([
                        'status' => 'completed',
                        'paid_at' => now(),
                        'paystack_transaction_id' => isset($verified['id']) ? (string) $verified['id'] : $donation->paystack_transaction_id,
                        'paystack_reference' => $verified['reference'] ?? $donation->paystack_reference,
                        'metadata' => array_merge($donation->metadata ?? [], [
                            'paystack_verification' => [
                                'id' => $verified['id'] ?? null,
                                'status' => $verified['status'] ?? null,
                                'amount' => $verified['amount'] ?? null,
                                'currency' => $verified['currency'] ?? null,
                                'reference' => $verified['reference'] ?? null,
                                'gateway_response' => $verified['gateway_response'] ?? null,
                                'channel' => $verified['channel'] ?? null,
                                'paid_at' => $verified['paid_at'] ?? null,
                            ],
                        ]),
                    ]);
                } else {
                    $donation->update(['status' => 'failed', 'metadata' => array_merge($donation->metadata ?? [], ['paystack_error' => 'Amount mismatch'])]);
                }
            } elseif ($verified && in_array($verified['status'] ?? '', ['failed', 'abandoned'], true)) {
                $donation->update(['status' => $verified['status']]);
            }

            $donation->refresh();
        }

        return redirect()
            ->route('donations.show', $donation->reference)
            ->with('success', $donation->status === 'completed'
                ? 'Thank you for your generous donation! Your payment was successful.'
                : 'We have not received a successful payment confirmation yet. Please check the status below.');
    }

    public function webhook(Request $request): JsonResponse
    {
        if (! PaystackService::verifyWebhookSignature($request)) {
            abort(403);
        }

        $event = (string) $request->input('event', '');
        $data = (array) $request->input('data', []);
        $reference = (string) ($data['reference'] ?? '');

        if ($reference === '') {
            return response()->json(['status' => 'ignored']);
        }

        $donation = Donation::query()
            ->where('reference', $reference)
            ->orWhere('paystack_reference', $reference)
            ->first();

        if (! $donation) {
            return response()->json(['status' => 'not_found']);
        }

        if ($event === 'charge.success' && $donation->status !== 'completed') {
            $expected = (int) round(((float) $donation->amount) * 100);
            $paid = (int) ($data['amount'] ?? 0);

            if ($paid >= $expected && (($data['status'] ?? 'success') === 'success')) {
                $donation->update([
                    'status' => 'completed',
                    'paid_at' => now(),
                    'paystack_transaction_id' => isset($data['id']) ? (string) $data['id'] : $donation->paystack_transaction_id,
                    'paystack_reference' => $data['reference'] ?? $donation->paystack_reference,
                    'metadata' => array_merge($donation->metadata ?? [], [
                        'paystack_webhook' => [
                            'event' => $event,
                            'id' => $data['id'] ?? null,
                            'status' => $data['status'] ?? null,
                            'amount' => $data['amount'] ?? null,
                            'currency' => $data['currency'] ?? null,
                            'reference' => $data['reference'] ?? null,
                            'gateway_response' => $data['gateway_response'] ?? null,
                            'channel' => $data['channel'] ?? null,
                            'paid_at' => $data['paid_at'] ?? null,
                        ],
                    ]),
                ]);
            }
        } elseif (in_array($event, ['charge.failed', 'charge.abandoned'], true) && $donation->status === 'pending') {
            $donation->update(['status' => $event === 'charge.failed' ? 'failed' : 'abandoned']);
        }

        return response()->json(['status' => 'ok']);
    }

    public function show(string $reference): \Illuminate\Contracts\View\View
    {
        $donation = Donation::query()->where('reference', $reference)->firstOrFail();

        return view('donations.show', [
            'donation' => $donation,
            'pageKey' => 'donation',
            'presetAmounts' => [],
            'activeForm' => null,
            'paystackEnabled' => PaystackService::enabled(),
        ]);
    }
}

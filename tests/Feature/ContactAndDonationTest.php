<?php

namespace Tests\Feature;

use App\Models\ContactSubmission;
use App\Models\Donation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ContactAndDonationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function captchaSession(int $answer = 9, string $token = 'test-captcha-token'): array
    {
        return [
            'captcha.'.$token => [
                'answer' => $answer,
                'expires' => Carbon::now()->addMinutes(10)->timestamp,
            ],
        ];
    }

    public function test_contact_submission_is_stored_when_captcha_is_correct(): void
    {
        $response = $this->withSession($this->captchaSession(9))
            ->post('/contact', [
                'form_type' => 'volunteer',
                'name' => 'Jane Doe',
                'email' => 'jane@example.com',
                'phone' => '+2348000000000',
                'interest' => 'Education & Life Skills',
                'availability' => 'Weekends',
                'message' => 'I would love to volunteer.',
                'captcha_token' => 'test-captcha-token',
                'captcha_answer' => '9',
                'website' => '',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $submission = ContactSubmission::query()->firstOrFail();
        $this->assertSame('volunteer', $submission->type);
        $this->assertSame('Jane Doe', $submission->name);
        $this->assertSame('new', $submission->status);
        $this->assertSame('Education & Life Skills', $submission->extra['interest']);
    }

    public function test_contact_submission_is_rejected_with_wrong_captcha(): void
    {
        $this->withSession($this->captchaSession(9))
            ->post('/contact', [
                'form_type' => 'enquiry',
                'name' => 'Jane Doe',
                'email' => 'jane@example.com',
                'subject' => 'Hello',
                'message' => 'General question',
                'captcha_token' => 'test-captcha-token',
                'captcha_answer' => '3',
            ])
            ->assertSessionHasErrors('captcha');

        $this->assertDatabaseCount('contact_submissions', 0);
    }

    public function test_contact_submission_is_rejected_when_honeypot_is_filled(): void
    {
        $this->withSession($this->captchaSession(9))
            ->post('/contact', [
                'form_type' => 'enquiry',
                'name' => 'Spammer',
                'email' => 'spam@example.com',
                'subject' => 'Buy now',
                'message' => 'Spam message',
                'captcha_token' => 'test-captcha-token',
                'captcha_answer' => '9',
                'website' => 'http://spam.example',
            ])
            ->assertSessionHasErrors('captcha');

        $this->assertDatabaseCount('contact_submissions', 0);
    }

    public function test_partnership_requires_organization(): void
    {
        $this->withSession($this->captchaSession(9))
            ->post('/contact', [
                'form_type' => 'partnership',
                'name' => 'Partner Person',
                'email' => 'partner@example.com',
                'message' => 'Let us partner.',
                'captcha_token' => 'test-captcha-token',
                'captcha_answer' => '9',
            ])
            ->assertSessionHasErrors('organization');
    }

    public function test_donation_bank_transfer_creates_pending_donation_and_shows_details(): void
    {
        $response = $this->withSession($this->captchaSession(9))
            ->post('/donate', [
                'name' => 'John Donor',
                'email' => 'john@example.com',
                'phone' => '+2348000000001',
                'amount' => 5000,
                'purpose' => 'General Fund',
                'payment_method' => 'bank_transfer',
                'message' => 'Keep up the good work.',
                'captcha_token' => 'test-captcha-token',
                'captcha_answer' => '9',
            ]);

        $donation = Donation::query()->firstOrFail();

        $response->assertRedirect(route('donations.show', $donation->reference));
        $this->assertSame('bank_transfer', $donation->channel);
        $this->assertSame('pending', $donation->status);
        $this->assertEquals(5000, (float) $donation->amount);

        $this->get(route('donations.show', $donation->reference))
            ->assertOk()
            ->assertSee($donation->reference)
            ->assertSee('Complete Your Bank Transfer')
            ->assertSee('Example Bank');
    }

    public function test_donation_rejects_amount_below_minimum(): void
    {
        $this->withSession($this->captchaSession(9))
            ->post('/donate', [
                'name' => 'John Donor',
                'email' => 'john@example.com',
                'amount' => 50,
                'payment_method' => 'bank_transfer',
                'captcha_token' => 'test-captcha-token',
                'captcha_answer' => '9',
            ])
            ->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('donations', 0);
    }

    public function test_paystack_initialization_redirects_to_authorization_url(): void
    {
        \App\Models\Setting::setValue('paystack_enabled', '1');
        \App\Models\Setting::setValue('paystack_secret_key', 'sk_test_123');
        \App\Models\Setting::setValue('paystack_public_key', 'pk_test_123');

        \Illuminate\Support\Facades\Http::fake([
            'api.paystack.co/transaction/initialize' => \Illuminate\Support\Facades\Http::response([
                'status' => true,
                'message' => 'Authorization URL created',
                'data' => [
                    'authorization_url' => 'https://checkout.paystack.com/abc123',
                    'access_code' => 'abc123',
                    'reference' => 'FFG-MOCKREF',
                ],
            ], 200),
        ]);

        $response = $this->withSession($this->captchaSession(9))
            ->post('/donate', [
                'name' => 'Online Donor',
                'email' => 'online@example.com',
                'amount' => 10000,
                'purpose' => 'Child Sponsorship',
                'payment_method' => 'paystack',
                'captcha_token' => 'test-captcha-token',
                'captcha_answer' => '9',
            ]);

        $response->assertRedirect('https://checkout.paystack.com/abc123');

        $donation = Donation::query()->firstOrFail();
        $this->assertSame('paystack', $donation->channel);
        $this->assertSame('pending', $donation->status);
        $this->assertSame('FFG-MOCKREF', $donation->paystack_reference);
    }

    public function test_paystack_callback_verifies_and_completes_donation(): void
    {
        \App\Models\Setting::setValue('paystack_enabled', '1');
        \App\Models\Setting::setValue('paystack_secret_key', 'sk_test_123');

        $donation = Donation::query()->create([
            'reference' => 'FFG-CALLBACK01',
            'name' => 'Online Donor',
            'email' => 'online@example.com',
            'amount' => 10000,
            'currency' => 'NGN',
            'channel' => 'paystack',
            'status' => 'pending',
            'purpose' => 'General Fund',
        ]);

        \Illuminate\Support\Facades\Http::fake([
            'api.paystack.co/transaction/verify/*' => \Illuminate\Support\Facades\Http::response([
                'status' => true,
                'message' => 'Verification successful',
                'data' => [
                    'id' => 987654,
                    'status' => 'success',
                    'reference' => 'FFG-CALLBACK01',
                    'amount' => 1000000,
                    'currency' => 'NGN',
                    'gateway_response' => 'Successful',
                    'channel' => 'card',
                    'paid_at' => '2026-12-16T10:00:00.000Z',
                ],
            ], 200),
        ]);

        $this->get('/donations/callback?reference=FFG-CALLBACK01')
            ->assertRedirect(route('donations.show', 'FFG-CALLBACK01'));

        $donation->refresh();
        $this->assertSame('completed', $donation->status);
        $this->assertNotNull($donation->paid_at);
        $this->assertSame('987654', $donation->paystack_transaction_id);
    }

    public function test_paystack_callback_does_not_complete_on_amount_mismatch(): void
    {
        \App\Models\Setting::setValue('paystack_enabled', '1');
        \App\Models\Setting::setValue('paystack_secret_key', 'sk_test_123');

        $donation = Donation::query()->create([
            'reference' => 'FFG-CALLBACK02',
            'name' => 'Online Donor',
            'email' => 'online@example.com',
            'amount' => 10000,
            'currency' => 'NGN',
            'channel' => 'paystack',
            'status' => 'pending',
        ]);

        \Illuminate\Support\Facades\Http::fake([
            'api.paystack.co/transaction/verify/*' => \Illuminate\Support\Facades\Http::response([
                'status' => true,
                'data' => [
                    'id' => 111,
                    'status' => 'success',
                    'reference' => 'FFG-CALLBACK02',
                    'amount' => 100,
                ],
            ], 200),
        ]);

        $this->get('/donations/callback?reference=FFG-CALLBACK02')->assertRedirect();

        $this->assertSame('failed', $donation->fresh()->status);
    }

    public function test_paystack_webhook_rejects_invalid_signature(): void
    {
        \App\Models\Setting::setValue('paystack_secret_key', 'sk_test_123');

        $this->postJson('/payments/paystack/webhook', ['event' => 'charge.success', 'data' => []], [
            'x-paystack-signature' => 'invalid',
        ])->assertForbidden();
    }

    public function test_paystack_webhook_completes_donation_with_valid_signature(): void
    {
        \App\Models\Setting::setValue('paystack_secret_key', 'sk_test_123');

        Donation::query()->create([
            'reference' => 'FFG-WEBHOOK01',
            'name' => 'Webhook Donor',
            'email' => 'webhook@example.com',
            'amount' => 5000,
            'currency' => 'NGN',
            'channel' => 'paystack',
            'status' => 'pending',
        ]);

        $payload = json_encode([
            'event' => 'charge.success',
            'data' => [
                'id' => 555,
                'status' => 'success',
                'reference' => 'FFG-WEBHOOK01',
                'amount' => 500000,
                'currency' => 'NGN',
                'gateway_response' => 'Successful',
            ],
        ]);

        $signature = hash_hmac('sha512', $payload, 'sk_test_123');

        $this->call('POST', '/payments/paystack/webhook', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_PAYSTACK_SIGNATURE' => $signature,
        ], $payload)->assertOk();

        $this->assertSame('completed', Donation::query()->where('reference', 'FFG-WEBHOOK01')->first()->status);
    }
}

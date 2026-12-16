@extends('layouts.app')

@section('content')
    <main class="pt-28 md:pt-36 pb-16 md:pb-24">
        <div class="container mx-auto px-4 max-w-3xl">
            @if ($donation->status === 'completed')
                <div class="bg-card rounded-3xl p-8 md:p-12 border border-border shadow-card text-center mb-8">
                    <div class="w-16 h-16 rounded-full bg-secondary/15 flex items-center justify-center mx-auto mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart w-8 h-8 text-secondary fill-secondary"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></svg>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-extrabold text-foreground mb-4">Thank You for Your Generosity!</h1>
                    <p class="text-muted-foreground leading-relaxed max-w-xl mx-auto">Your donation of <strong class="text-foreground">{{ $donation->formatted_amount }}</strong> has been received. Your support helps us nurture children's wellbeing, values, and life skills through joyful, community-led programmes.</p>
                </div>
            @elseif ($donation->channel === 'bank_transfer' && $donation->status === 'pending')
                <div class="bg-card rounded-3xl p-8 md:p-12 border border-border shadow-card mb-8">
                    <div class="inline-flex items-center gap-2 bg-primary/10 text-primary px-4 py-2 rounded-full mb-5">
                        <span class="text-sm font-semibold">Almost there</span>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-extrabold text-foreground mb-4">Complete Your Bank Transfer</h1>
                    <p class="text-muted-foreground leading-relaxed mb-8">Thank you for your generous pledge of <strong class="text-foreground">{{ $donation->formatted_amount }}</strong>. Please transfer this amount to the account below and use your donation reference as the narration.</p>

                    <div class="rounded-2xl border border-primary/30 bg-primary/5 p-5 mb-8">
                        <span class="block text-xs font-bold uppercase tracking-widest text-primary mb-1">Donation Reference</span>
                        <span class="block text-2xl md:text-3xl font-extrabold text-foreground break-all">{{ $donation->reference }}</span>
                    </div>

                    @if (setting('bank_name') || setting('bank_account_number'))
                        <div class="rounded-2xl border border-border bg-muted/40 p-5 mb-6">
                            <h2 class="text-lg font-bold text-foreground mb-4">Bank Account Details</h2>
                            <div class="grid sm:grid-cols-3 gap-4">
                                <div>
                                    <span class="block text-xs uppercase tracking-wide text-muted-foreground">Bank</span>
                                    <span class="block font-semibold text-foreground">{{ setting('bank_name') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs uppercase tracking-wide text-muted-foreground">Account Name</span>
                                    <span class="block font-semibold text-foreground">{{ setting('bank_account_name') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs uppercase tracking-wide text-muted-foreground">Account Number</span>
                                    <span class="block font-semibold text-foreground">{{ setting('bank_account_number') }}</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (setting('bank_instructions'))
                        <p class="text-sm text-muted-foreground leading-relaxed mb-6">{{ setting('bank_instructions') }}</p>
                    @endif

                    <p class="text-sm text-muted-foreground leading-relaxed">Once we confirm your transfer, your donation status will be updated to completed. If you have any questions, please contact <a href="mailto:{{ setting('contact_email', 'hello@faithandfunglobalfoundation.org') }}" class="text-primary underline">{{ setting('contact_email', 'hello@faithandfunglobalfoundation.org') }}</a>.</p>
                </div>
            @elseif ($donation->status === 'failed')
                <div class="bg-card rounded-3xl p-8 md:p-12 border border-border shadow-card mb-8">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-foreground mb-4">Payment Not Completed</h1>
                    <p class="text-muted-foreground leading-relaxed mb-6">We could not confirm a successful payment for this donation. You have not been charged through this website, or the payment was declined. Please try again or make a bank transfer instead.</p>
                    <a href="/contact?form=donation" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-semibold bg-primary text-primary-foreground hover:bg-primary/90 shadow-soft h-12 rounded-xl px-8 text-base">Try Again</a>
                </div>
            @else
                <div class="bg-card rounded-3xl p-8 md:p-12 border border-border shadow-card mb-8">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-foreground mb-4">Donation Pending</h1>
                    <p class="text-muted-foreground leading-relaxed mb-6">We are waiting for payment confirmation for this donation. If you have already paid, please allow a moment and refresh this page.</p>
                    <a href="{{ $donation->url }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-semibold border-2 border-primary bg-transparent text-primary hover:bg-primary hover:text-primary-foreground h-12 rounded-xl px-8 text-base">Refresh Status</a>
                </div>
            @endif

            <div class="bg-card rounded-2xl p-6 md:p-8 border border-border">
                <h2 class="text-lg font-bold text-foreground mb-4">Donation Summary</h2>
                <dl class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-muted-foreground">Reference</dt>
                        <dd class="font-semibold text-foreground break-all">{{ $donation->reference }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Status</dt>
                        <dd class="font-semibold text-foreground">{{ $donation->status_label }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Donor</dt>
                        <dd class="font-semibold text-foreground">{{ $donation->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Amount</dt>
                        <dd class="font-semibold text-foreground">{{ $donation->formatted_amount }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Purpose</dt>
                        <dd class="font-semibold text-foreground">{{ $donation->purpose ?: 'General Fund' }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Payment Method</dt>
                        <dd class="font-semibold text-foreground">{{ $donation->channel_label }}</dd>
                    </div>
                </dl>
                <div class="mt-6 pt-5 border-t border-border flex flex-wrap gap-3">
                    <a href="/" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-semibold border-2 border-primary bg-transparent text-primary hover:bg-primary hover:text-primary-foreground h-10 rounded-lg px-5 text-sm">Back to Home</a>
                    <a href="/contact?form=donation" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-semibold bg-primary text-primary-foreground hover:bg-primary/90 h-10 rounded-lg px-5 text-sm">Make Another Donation</a>
                </div>
            </div>
        </div>
    </main>
@endsection

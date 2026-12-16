<div data-contact-placeholder class="text-center py-12">
    <p class="text-muted-foreground text-lg">Please select an option above to see the relevant form.</p>
</div>

{{-- Donation --}}
<div data-contact-panel="donation" class="contact-form-panel">
    <div class="mb-6">
        <h3 class="text-xl font-bold text-foreground">Make a Donation</h3>
        <p class="text-muted-foreground text-sm mt-1">Your generous gift helps us reach more children with life-changing programmes. Every contribution, big or small, makes a difference.</p>
    </div>

    <form method="POST" action="{{ route('donate.start') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="form_type" value="donation">
        <div style="position:absolute;left:-9999px" aria-hidden="true">
            <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="don-name" class="form-label">Full Name *</label>
                <input id="don-name" type="text" name="name" value="{{ old('name') }}" required maxlength="191" class="form-input" placeholder="Your full name">
                @error('name')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="don-email" class="form-label">Email Address *</label>
                <input id="don-email" type="email" name="email" value="{{ old('email') }}" required maxlength="191" class="form-input" placeholder="you@example.com">
                @error('email')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="don-phone" class="form-label">Phone Number</label>
                <input id="don-phone" type="text" name="phone" value="{{ old('phone') }}" maxlength="60" class="form-input" placeholder="+234 ...">
                @error('phone')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="don-purpose" class="form-label">Donation Purpose</label>
                <select id="don-purpose" name="purpose" class="form-select">
                    <option value="">General Fund</option>
                    @foreach (\App\Models\Donation::purposes() as $purposeKey => $purposeLabel)
                        <option value="{{ $purposeKey }}" @selected(old('purpose') === $purposeKey)>{{ $purposeLabel }}</option>
                    @endforeach
                </select>
                @error('purpose')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="donation-amount" class="form-label">Donation Amount ({{ setting('paystack_currency', 'NGN') }}) *</label>
            @if (! empty($presetAmounts))
                <div class="flex flex-wrap gap-2 mb-2">
                    @foreach ($presetAmounts as $preset)
                        <button type="button" data-amount-preset="{{ $preset }}" class="amount-preset px-4 py-2 rounded-full border border-border bg-card text-sm font-semibold text-foreground hover:border-primary hover:text-primary transition-colors">{{ setting('paystack_currency', 'NGN') }} {{ number_format((float) $preset) }}</button>
                    @endforeach
                </div>
            @endif
            <input id="donation-amount" type="number" name="amount" value="{{ old('amount') }}" required min="100" step="100" class="form-input" placeholder="Enter amount">
            <p class="form-hint">Minimum donation: {{ setting('paystack_currency', 'NGN') }} 100. You can choose a preset above or enter a custom amount.</p>
            @error('amount')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <span class="form-label">Payment Method *</span>
            @if ($paystackEnabled)
                <div class="grid sm:grid-cols-2 gap-3">
                    <label class="flex items-start gap-3 p-4 rounded-xl border border-border bg-card cursor-pointer hover:border-primary/50 transition-colors">
                        <input type="radio" name="payment_method" value="paystack" class="mt-1" @checked(old('payment_method', 'paystack') === 'paystack')>
                        <span>
                            <span class="block font-semibold text-foreground text-sm">Pay with Paystack</span>
                            <span class="block text-xs text-muted-foreground mt-1">Secure online payment with card, bank, USSD, or transfer.</span>
                        </span>
                    </label>
                    <label class="flex items-start gap-3 p-4 rounded-xl border border-border bg-card cursor-pointer hover:border-primary/50 transition-colors">
                        <input type="radio" name="payment_method" value="bank_transfer" class="mt-1" @checked(old('payment_method') === 'bank_transfer')>
                        <span>
                            <span class="block font-semibold text-foreground text-sm">Bank Transfer</span>
                            <span class="block text-xs text-muted-foreground mt-1">Transfer directly to our bank account using a unique reference.</span>
                        </span>
                    </label>
                </div>
            @else
                <input type="hidden" name="payment_method" value="bank_transfer">
                <div class="rounded-xl border border-border bg-muted/50 p-4 text-sm text-muted-foreground">
                    Online card payments are not enabled right now. You can make a direct bank transfer using the details below.
                </div>
            @endif
            @error('payment_method')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        @if (setting('bank_name') || setting('bank_account_number'))
            <div class="rounded-xl border border-border bg-muted/50 p-4 text-sm">
                <p class="font-semibold text-foreground mb-2">Bank Transfer Details</p>
                <div class="grid sm:grid-cols-3 gap-2 text-muted-foreground">
                    <div><span class="block text-xs uppercase tracking-wide text-muted-foreground/80">Bank</span><span class="font-medium text-foreground">{{ setting('bank_name') }}</span></div>
                    <div><span class="block text-xs uppercase tracking-wide text-muted-foreground/80">Account Name</span><span class="font-medium text-foreground">{{ setting('bank_account_name') }}</span></div>
                    <div><span class="block text-xs uppercase tracking-wide text-muted-foreground/80">Account Number</span><span class="font-medium text-foreground">{{ setting('bank_account_number') }}</span></div>
                </div>
                @if (setting('bank_instructions'))
                    <p class="text-xs text-muted-foreground mt-3">{{ setting('bank_instructions') }}</p>
                @endif
            </div>
        @endif

        <div>
            <label for="don-message" class="form-label">Message (optional)</label>
            <textarea id="don-message" name="message" maxlength="2000" class="form-textarea" placeholder="Leave a message or dedication...">{{ old('message') }}</textarea>
            @error('message')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <x-captcha />

        <button type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-semibold ring-offset-background transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-primary text-primary-foreground hover:bg-primary/90 shadow-soft hover:shadow-glow-orange hover:-translate-y-0.5 h-12 rounded-xl px-8 text-base w-full sm:w-auto">Donate Now</button>
    </form>
</div>

{{-- Volunteer --}}
<div data-contact-panel="volunteer" class="contact-form-panel">
    <div class="mb-6">
        <h3 class="text-xl font-bold text-foreground">Volunteer With Us</h3>
        <p class="text-muted-foreground text-sm mt-1">Join our team of dedicated volunteers and share your time, skills, and passion to inspire the next generation.</p>
    </div>

    <form method="POST" action="{{ route('contact.submit') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="form_type" value="volunteer">
        <div style="position:absolute;left:-9999px" aria-hidden="true">
            <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="vol-name" class="form-label">Full Name *</label>
                <input id="vol-name" type="text" name="name" value="{{ old('name') }}" required maxlength="191" class="form-input" placeholder="Your full name">
                @error('name')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="vol-email" class="form-label">Email Address *</label>
                <input id="vol-email" type="email" name="email" value="{{ old('email') }}" required maxlength="191" class="form-input" placeholder="you@example.com">
                @error('email')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="vol-phone" class="form-label">Phone Number</label>
                <input id="vol-phone" type="text" name="phone" value="{{ old('phone') }}" maxlength="60" class="form-input" placeholder="+234 ...">
                @error('phone')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="vol-interest" class="form-label">Area of Interest</label>
                <select id="vol-interest" name="interest" class="form-select">
                    <option value="">Select an area</option>
                    @foreach (['Education & Life Skills', 'Family & Parenting', 'Leadership & Mentorship', 'Safeguarding & Well-Being', 'Events & Logistics', 'Media & Communications', 'Other'] as $interest)
                        <option value="{{ $interest }}" @selected(old('interest') === $interest)>{{ $interest }}</option>
                    @endforeach
                </select>
                @error('interest')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="vol-availability" class="form-label">Availability</label>
            <input id="vol-availability" type="text" name="availability" value="{{ old('availability') }}" maxlength="191" class="form-input" placeholder="e.g. Weekends, 4 hours a week">
            @error('availability')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="vol-message" class="form-label">Tell us about yourself *</label>
            <textarea id="vol-message" name="message" required maxlength="5000" class="form-textarea" placeholder="Share your skills, experience, and why you would like to volunteer...">{{ old('message') }}</textarea>
            @error('message')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <x-captcha />

        <button type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-semibold ring-offset-background transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-primary text-primary-foreground hover:bg-primary/90 shadow-soft hover:shadow-glow-orange hover:-translate-y-0.5 h-12 rounded-xl px-8 text-base w-full sm:w-auto">Submit Application</button>
    </form>
</div>

{{-- Partnership --}}
<div data-contact-panel="partnership" class="contact-form-panel">
    <div class="mb-6">
        <h3 class="text-xl font-bold text-foreground">Partner With Us</h3>
        <p class="text-muted-foreground text-sm mt-1">We partner with organisations and communities to protect children's rights and support their well-being through inclusive programmes.</p>
    </div>

    <form method="POST" action="{{ route('contact.submit') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="form_type" value="partnership">
        <div style="position:absolute;left:-9999px" aria-hidden="true">
            <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="part-name" class="form-label">Contact Person *</label>
                <input id="part-name" type="text" name="name" value="{{ old('name') }}" required maxlength="191" class="form-input" placeholder="Your full name">
                @error('name')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="part-org" class="form-label">Organisation *</label>
                <input id="part-org" type="text" name="organization" value="{{ old('organization') }}" required maxlength="191" class="form-input" placeholder="Organisation name">
                @error('organization')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="part-email" class="form-label">Email Address *</label>
                <input id="part-email" type="email" name="email" value="{{ old('email') }}" required maxlength="191" class="form-input" placeholder="you@organisation.org">
                @error('email')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="part-phone" class="form-label">Phone Number</label>
                <input id="part-phone" type="text" name="phone" value="{{ old('phone') }}" maxlength="60" class="form-input" placeholder="+234 ...">
                @error('phone')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="part-type" class="form-label">Partnership Type</label>
            <select id="part-type" name="partnership_type" class="form-select">
                <option value="">Select a partnership type</option>
                @foreach (['Corporate Partnership', 'NGO / Civil Society', 'Faith Organisation', 'Government Agency', 'Community Partnership', 'Other'] as $type)
                    <option value="{{ $type }}" @selected(old('partnership_type') === $type)>{{ $type }}</option>
                @endforeach
            </select>
            @error('partnership_type')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="part-message" class="form-label">How would you like to partner with us? *</label>
            <textarea id="part-message" name="message" required maxlength="5000" class="form-textarea" placeholder="Tell us about your organisation and how you would like to collaborate...">{{ old('message') }}</textarea>
            @error('message')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <x-captcha />

        <button type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-semibold ring-offset-background transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-primary text-primary-foreground hover:bg-primary/90 shadow-soft hover:shadow-glow-orange hover:-translate-y-0.5 h-12 rounded-xl px-8 text-base w-full sm:w-auto">Send Partnership Enquiry</button>
    </form>
</div>

{{-- Sponsor --}}
<div data-contact-panel="sponsor" class="contact-form-panel">
    <div class="mb-6">
        <h3 class="text-xl font-bold text-foreground">Sponsor a Child</h3>
        <p class="text-muted-foreground text-sm mt-1">Provide ongoing support for a child's education, wellbeing, and growth through our sponsorship programme.</p>
    </div>

    <form method="POST" action="{{ route('contact.submit') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="form_type" value="sponsor">
        <div style="position:absolute;left:-9999px" aria-hidden="true">
            <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="spon-name" class="form-label">Full Name *</label>
                <input id="spon-name" type="text" name="name" value="{{ old('name') }}" required maxlength="191" class="form-input" placeholder="Your full name">
                @error('name')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="spon-email" class="form-label">Email Address *</label>
                <input id="spon-email" type="email" name="email" value="{{ old('email') }}" required maxlength="191" class="form-input" placeholder="you@example.com">
                @error('email')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="spon-phone" class="form-label">Phone Number</label>
                <input id="spon-phone" type="text" name="phone" value="{{ old('phone') }}" maxlength="60" class="form-input" placeholder="+234 ...">
                @error('phone')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="spon-type" class="form-label">Sponsorship Focus</label>
                <select id="spon-type" name="sponsorship_type" class="form-select">
                    <option value="">Select a focus</option>
                    @foreach (['Education Support', 'Wellbeing & Nutrition', 'Full Child Sponsorship', 'Other'] as $type)
                        <option value="{{ $type }}" @selected(old('sponsorship_type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
                @error('sponsorship_type')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="spon-message" class="form-label">Message *</label>
            <textarea id="spon-message" name="message" required maxlength="5000" class="form-textarea" placeholder="Tell us about the kind of sponsorship you would like to provide...">{{ old('message') }}</textarea>
            @error('message')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <x-captcha />

        <button type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-semibold ring-offset-background transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-primary text-primary-foreground hover:bg-primary/90 shadow-soft hover:shadow-glow-orange hover:-translate-y-0.5 h-12 rounded-xl px-8 text-base w-full sm:w-auto">Send Sponsorship Enquiry</button>
    </form>
</div>

{{-- General enquiry --}}
<div data-contact-panel="enquiry" class="contact-form-panel">
    <div class="mb-6">
        <h3 class="text-xl font-bold text-foreground">General Enquiry</h3>
        <p class="text-muted-foreground text-sm mt-1">Have a question or want to learn more about our programmes? Send us a message and we will get back to you.</p>
    </div>

    <form method="POST" action="{{ route('contact.submit') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="form_type" value="enquiry">
        <div style="position:absolute;left:-9999px" aria-hidden="true">
            <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="enq-name" class="form-label">Full Name *</label>
                <input id="enq-name" type="text" name="name" value="{{ old('name') }}" required maxlength="191" class="form-input" placeholder="Your full name">
                @error('name')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="enq-email" class="form-label">Email Address *</label>
                <input id="enq-email" type="email" name="email" value="{{ old('email') }}" required maxlength="191" class="form-input" placeholder="you@example.com">
                @error('email')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="enq-phone" class="form-label">Phone Number</label>
                <input id="enq-phone" type="text" name="phone" value="{{ old('phone') }}" maxlength="60" class="form-input" placeholder="+234 ...">
                @error('phone')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="enq-subject" class="form-label">Subject *</label>
                <input id="enq-subject" type="text" name="subject" value="{{ old('subject') }}" required maxlength="191" class="form-input" placeholder="How can we help?">
                @error('subject')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="enq-message" class="form-label">Message *</label>
            <textarea id="enq-message" name="message" required maxlength="5000" class="form-textarea" placeholder="Type your message here...">{{ old('message') }}</textarea>
            @error('message')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <x-captcha />

        <button type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-semibold ring-offset-background transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-primary text-primary-foreground hover:bg-primary/90 shadow-soft hover:shadow-glow-orange hover:-translate-y-0.5 h-12 rounded-xl px-8 text-base w-full sm:w-auto">Send Message</button>
    </form>
</div>

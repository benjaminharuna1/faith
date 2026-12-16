<footer class="bg-foreground text-primary-foreground">
    <div class="container mx-auto px-4 py-16">
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10">
            <div class="lg:col-span-1">
                <img src="/images/logo.png" alt="Faith &amp; Fun Global Foundation" class="h-16 w-auto mb-4">
                <p class="text-primary-foreground/70 mb-6 leading-relaxed">{{ setting('footer_description', "A faith-based, non-profit organisation dedicated to nurturing children's wellbeing, values, and life skills through joyful community programmes.") }}</p>
                <div class="flex gap-4">
                    @if (setting('instagram_url'))
                        <a href="{{ setting('instagram_url') }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-primary-foreground/10 flex items-center justify-center hover:bg-primary transition-colors" aria-label="Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-instagram w-5 h-5"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>
                        </a>
                    @endif
                    @if (setting('youtube_url'))
                        <a href="{{ setting('youtube_url') }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-primary-foreground/10 flex items-center justify-center hover:bg-primary transition-colors" aria-label="YouTube">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-youtube w-5 h-5"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"></path><path d="m10 15 5-3-5-3z"></path></svg>
                        </a>
                    @endif
                </div>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">Quick Links</h4>
                <ul class="space-y-3">
                    <li><a class="text-primary-foreground/70 hover:text-primary transition-colors" href="/about">About Us</a></li>
                    <li><a class="text-primary-foreground/70 hover:text-primary transition-colors" href="/programmes">Our Programmes</a></li>
                    <li><a class="text-primary-foreground/70 hover:text-primary transition-colors" href="/impact">Our Impact</a></li>
                    <li><a class="text-primary-foreground/70 hover:text-primary transition-colors" href="/programmes#sdgs">SDG Alignment</a></li>
                    <li><a class="text-primary-foreground/70 hover:text-primary transition-colors" href="/safeguarding-policy">Safeguarding</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">Get Involved</h4>
                <ul class="space-y-3">
                    <li><a class="text-primary-foreground/70 hover:text-primary transition-colors" href="/contact?form=donation">Donate</a></li>
                    <li><a class="text-primary-foreground/70 hover:text-primary transition-colors" href="/contact?form=volunteer">Volunteer</a></li>
                    <li><a class="text-primary-foreground/70 hover:text-primary transition-colors" href="/contact?form=partnership">Partner With Us</a></li>
                    <li><a class="text-primary-foreground/70 hover:text-primary transition-colors" href="/contact?form=sponsor">Sponsor a Child</a></li>
                    <li><a class="text-primary-foreground/70 hover:text-primary transition-colors" href="/contact?form=enquiry">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">Contact Us</h4>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin w-5 h-5 text-primary flex-shrink-0 mt-0.5"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span class="text-primary-foreground/70">{!! nl2br(e(setting('contact_address', "Number 1, Koinonia Avenue,\nKatampe Extension, FCT, Nigeria"))) !!}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone w-5 h-5 text-primary flex-shrink-0"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        <a href="tel:{{ setting('contact_phone_raw', '+2348069622668') }}" class="text-primary-foreground/70 hover:text-primary transition-colors">{{ setting('contact_phone', '+234 806 962 2668') }}</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail w-5 h-5 text-primary flex-shrink-0"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                        <a href="mailto:{{ setting('contact_email', 'hello@faithandfunglobalfoundation.org') }}" class="text-primary-foreground/70 hover:text-primary transition-colors break-all">{{ setting('contact_email', 'hello@faithandfunglobalfoundation.org') }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="border-t border-primary-foreground/10">
        <div class="container mx-auto px-4 py-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-primary-foreground/60">
                <p>{{ setting('footer_copyright', '© 2026 Faith and Fun Global Foundation. All rights reserved.') }}</p>
                <div class="flex items-center gap-4">
                    <a class="hover:text-primary transition-colors" href="/privacy-policy">Privacy Policy</a>
                    <span>•</span>
                    <a class="hover:text-primary transition-colors" href="/terms-of-service">Terms of Service</a>
                    <span>•</span>
                    <a class="hover:text-primary transition-colors" href="/safeguarding-policy">Safeguarding</a>
                </div>
                <p class="flex items-center gap-1">Made with <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart w-4 h-4 text-primary fill-primary"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></svg> {{ setting('footer_credit', 'for children everywhere') }}</p>
            </div>
        </div>
    </div>
</footer>

@if ($provider === 'math')
    <div class="captcha-box" data-captcha="math">
        <label for="captcha-answer-{{ $token }}" class="form-label">Security check: what is {{ $question }}?</label>
        <input type="hidden" name="captcha_token" value="{{ $token }}">
        <input id="captcha-answer-{{ $token }}" type="text" name="captcha_answer" inputmode="numeric" autocomplete="off" required class="form-input" placeholder="Enter the answer">
        @error('captcha')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
@elseif ($provider === 'recaptcha')
    <div class="captcha-box" data-captcha="recaptcha">
        <div class="g-recaptcha" data-sitekey="{{ $siteKey }}"></div>
        @error('captcha')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
@elseif ($provider === 'turnstile')
    <div class="captcha-box" data-captcha="turnstile">
        <div class="cf-turnstile" data-sitekey="{{ $siteKey }}"></div>
        @error('captcha')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
@elseif ($provider === 'hcaptcha')
    <div class="captcha-box" data-captcha="hcaptcha">
        <div class="h-captcha" data-sitekey="{{ $siteKey }}"></div>
        @error('captcha')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
@endif

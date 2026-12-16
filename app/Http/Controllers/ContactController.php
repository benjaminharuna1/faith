<?php

namespace App\Http\Controllers;

use App\Models\ContactSubmission;
use App\Services\CaptchaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    public function submit(Request $request): RedirectResponse
    {
        if (! CaptchaService::verify($request)) {
            throw ValidationException::withMessages([
                'captcha' => 'Please complete the security check correctly and try again.',
            ]);
        }

        $type = (string) $request->input('form_type', 'enquiry');
        if (! array_key_exists($type, ContactSubmission::types()) || $type === 'donation') {
            $type = 'enquiry';
        }

        $rules = [
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:60'],
            'message' => ['required', 'string', 'max:5000'],
        ];

        $extraKeys = [];

        switch ($type) {
            case 'volunteer':
                $rules['interest'] = ['nullable', 'string', 'max:191'];
                $rules['availability'] = ['nullable', 'string', 'max:191'];
                $extraKeys = ['interest', 'availability'];
                break;

            case 'partnership':
                $rules['organization'] = ['required', 'string', 'max:191'];
                $rules['partnership_type'] = ['nullable', 'string', 'max:191'];
                $extraKeys = ['partnership_type'];
                break;

            case 'sponsor':
                $rules['sponsorship_type'] = ['nullable', 'string', 'max:191'];
                $extraKeys = ['sponsorship_type'];
                break;

            case 'enquiry':
                $rules['subject'] = ['required', 'string', 'max:191'];
                break;
        }

        $validated = Validator::make($request->all(), $rules)->validate();

        $extra = collect($validated)->only($extraKeys)->filter(fn ($value) => $value !== null && $value !== '')->all();

        ContactSubmission::query()->create([
            'type' => $type,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'organization' => $validated['organization'] ?? null,
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'],
            'extra' => $extra ?: null,
            'status' => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 1000),
        ]);

        $labels = ContactSubmission::types();

        return redirect()
            ->to(route('contact', ['form' => $type]).'#contact-forms')
            ->with('success', 'Thank you — your '.($labels[$type] ?? 'message').' has been received. We will get back to you soon.')
            ->with('form_type', $type);
    }
}

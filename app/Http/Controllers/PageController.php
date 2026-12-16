<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $galleryItems = GalleryItem::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.home', [
            'pageKey' => 'home',
            'galleryItems' => $galleryItems,
        ]);
    }

    public function about(): View
    {
        return view('pages.about', ['pageKey' => 'about']);
    }

    public function programmes(): View
    {
        return view('pages.programmes', ['pageKey' => 'programmes']);
    }

    public function impact(): View
    {
        return view('pages.impact', ['pageKey' => 'impact']);
    }

    public function contact(): View
    {
        $presets = collect(explode(',', (string) setting('donation_preset_amounts', '5000,10000,25000,50000,100000')))
            ->map(fn ($amount) => trim($amount))
            ->filter(fn ($amount) => is_numeric($amount) && (float) $amount > 0)
            ->values()
            ->all();

        $requestedForm = (string) request('form', '');
        $allowedForms = ['donation', 'volunteer', 'partnership', 'sponsor', 'enquiry'];
        $activeForm = in_array($requestedForm, $allowedForms, true) ? $requestedForm : null;

        return view('pages.contact', [
            'pageKey' => 'contact',
            'presetAmounts' => $presets,
            'activeForm' => $activeForm,
            'paystackEnabled' => \App\Services\PaystackService::enabled(),
        ]);
    }
}

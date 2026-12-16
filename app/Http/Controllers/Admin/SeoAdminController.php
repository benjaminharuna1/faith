<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoMeta;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SeoAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.seo.index', [
            'metas' => SeoMeta::query()->orderBy('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.seo.form', ['meta' => new SeoMeta(['robots' => 'index, follow'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMeta($request);
        SeoMeta::query()->create($validated);

        return redirect()->route('admin.seo.index')->with('success', 'SEO entry created.');
    }

    public function edit(SeoMeta $seoMeta): View
    {
        return view('admin.seo.form', ['meta' => $seoMeta]);
    }

    public function update(Request $request, SeoMeta $seoMeta): RedirectResponse
    {
        $validated = $this->validateMeta($request, $seoMeta);
        $seoMeta->update($validated);

        return redirect()->route('admin.seo.index')->with('success', 'SEO entry updated.');
    }

    public function destroy(SeoMeta $seoMeta): RedirectResponse
    {
        $seoMeta->delete();

        return redirect()->route('admin.seo.index')->with('success', 'SEO entry deleted.');
    }

    protected function validateMeta(Request $request, ?SeoMeta $meta = null): array
    {
        return $request->validate([
            'page_key' => ['required', 'alpha_dash', 'max:100', Rule::unique('seo_metas', 'page_key')->ignore($meta?->id)],
            'label' => ['nullable', 'string', 'max:191'],
            'title' => ['nullable', 'string', 'max:191'],
            'description' => ['nullable', 'string', 'max:2000'],
            'keywords' => ['nullable', 'string', 'max:2000'],
            'og_image' => ['nullable', 'string', 'max:191'],
            'canonical_url' => ['nullable', 'string', 'max:191'],
            'robots' => ['nullable', 'string', 'max:191'],
        ]);
    }
}

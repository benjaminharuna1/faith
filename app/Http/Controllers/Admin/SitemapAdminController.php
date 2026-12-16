<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SitemapEntry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SitemapAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.sitemap.index', [
            'entries' => SitemapEntry::query()->orderByDesc('priority')->orderBy('id')->get(),
            'frequencies' => SitemapEntry::changeFrequencies(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEntry($request);
        $validated['path'] = $this->normalizePath($validated['path']);
        $validated['is_enabled'] = $request->boolean('is_enabled');

        SitemapEntry::query()->create($validated);

        return back()->with('success', 'Sitemap entry added.');
    }

    public function update(Request $request, SitemapEntry $entry): RedirectResponse
    {
        $validated = $this->validateEntry($request, $entry);
        $validated['path'] = $this->normalizePath($validated['path']);
        $validated['is_enabled'] = $request->boolean('is_enabled');

        $entry->update($validated);

        return back()->with('success', 'Sitemap entry updated.');
    }

    public function destroy(SitemapEntry $entry): RedirectResponse
    {
        $entry->delete();

        return back()->with('success', 'Sitemap entry removed.');
    }

    protected function validateEntry(Request $request, ?SitemapEntry $entry = null): array
    {
        return $request->validate([
            'path' => ['required', 'string', 'max:191', 'regex:/^\/.*$/', Rule::unique('sitemap_entries', 'path')->ignore($entry?->id)],
            'label' => ['nullable', 'string', 'max:191'],
            'priority' => ['required', 'numeric', 'min:0', 'max:1'],
            'changefreq' => ['required', Rule::in(SitemapEntry::changeFrequencies())],
        ]);
    }

    protected function normalizePath(string $path): string
    {
        $path = '/'.ltrim(trim($path), '/');

        return $path === '/' ? '/' : rtrim($path, '/');
    }
}

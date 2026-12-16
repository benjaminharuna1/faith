<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\SeoMeta;
use App\Models\SitemapEntry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => Page::query()->orderBy('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', ['page' => new Page(['is_published' => true, 'show_in_sitemap' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePage($request);
        $page = Page::query()->create($this->prepareData($request, $validated));
        $this->syncRelated($page, null);

        return redirect()->route('admin.pages.index')->with('success', 'Page created.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', ['page' => $page]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $validated = $this->validatePage($request, $page);
        $oldSlug = $page->slug;
        $page->update($this->prepareData($request, $validated));
        $this->syncRelated($page, $oldSlug);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        SitemapEntry::query()->where('path', '/'.$page->slug)->delete();
        SeoMeta::query()->where('page_key', $page->slug)->delete();
        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Page deleted.');
    }

    protected function validatePage(Request $request, ?Page $page = null): array
    {
        if (! $request->filled('slug') && $request->filled('title')) {
            $request->merge(['slug' => Str::slug((string) $request->input('title'))]);
        }

        return $request->validate([
            'slug' => ['required', 'alpha_dash', 'max:191', Rule::unique('pages', 'slug')->ignore($page?->id)],
            'title' => ['required', 'string', 'max:191'],
            'content' => ['nullable', 'string'],
        ]);
    }

    protected function prepareData(Request $request, array $validated): array
    {
        return [
            'slug' => $validated['slug'],
            'title' => $validated['title'],
            'content' => $validated['content'] ?? '',
            'is_published' => $request->boolean('is_published'),
            'show_in_sitemap' => $request->boolean('show_in_sitemap'),
        ];
    }

    protected function syncRelated(Page $page, ?string $oldSlug): void
    {
        if ($oldSlug && $oldSlug !== $page->slug) {
            SitemapEntry::query()->where('path', '/'.$oldSlug)->delete();
            SeoMeta::query()->where('page_key', $oldSlug)->delete();
        }

        if ($page->show_in_sitemap && $page->is_published) {
            SitemapEntry::query()->updateOrCreate(
                ['path' => '/'.$page->slug],
                ['label' => $page->title, 'priority' => 0.4, 'changefreq' => 'yearly', 'is_enabled' => true]
            );
        } else {
            SitemapEntry::query()->where('path', '/'.$page->slug)->delete();
        }

        SeoMeta::query()->firstOrCreate(
            ['page_key' => $page->slug],
            [
                'label' => $page->title,
                'title' => $page->title.' | '.setting('site_name', 'Faith & Fun Global Foundation'),
                'robots' => 'index, follow',
            ]
        );
    }
}

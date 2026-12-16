<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\SeoMeta;
use App\Models\SitemapEntry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ReportAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.reports.index', [
            'reports' => Report::query()->orderBy('sort_order')->orderByDesc('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.reports.form', ['report' => new Report(['is_published' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateReport($request);
        $report = Report::query()->create($this->prepareData($request, $validated));

        $this->syncRelated($report, null);

        return redirect()->route('admin.reports.index')->with('success', 'Report created.');
    }

    public function edit(Report $report): View
    {
        return view('admin.reports.form', ['report' => $report]);
    }

    public function update(Request $request, Report $report): RedirectResponse
    {
        $validated = $this->validateReport($request, $report);
        $oldSlug = $report->slug;
        $report->update($this->prepareData($request, $validated, $report));

        $this->syncRelated($report, $oldSlug);

        return redirect()->route('admin.reports.index')->with('success', 'Report updated.');
    }

    public function destroy(Report $report): RedirectResponse
    {
        remove_public_upload($report->cover_image);
        remove_public_upload($report->pdf_url);
        SitemapEntry::query()->where('path', '/'.$report->slug)->delete();
        SeoMeta::query()->where('page_key', $report->slug)->delete();
        $report->delete();

        return redirect()->route('admin.reports.index')->with('success', 'Report deleted.');
    }

    protected function validateReport(Request $request, ?Report $report = null): array
    {
        if (! $request->filled('slug') && $request->filled('title')) {
            $request->merge(['slug' => Str::slug((string) $request->input('title'))]);
        }

        return $request->validate([
            'slug' => ['required', 'alpha_dash', 'max:191', Rule::unique('reports', 'slug')->ignore($report?->id)],
            'title' => ['required', 'string', 'max:191'],
            'tag' => ['nullable', 'string', 'max:191'],
            'date_label' => ['nullable', 'string', 'max:100'],
            'published_at' => ['nullable', 'date'],
            'excerpt' => ['nullable', 'string', 'max:2000'],
            'body' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'stats_values' => ['nullable', 'array'],
            'stats_values.*' => ['nullable', 'string', 'max:50'],
            'stats_labels' => ['nullable', 'array'],
            'stats_labels.*' => ['nullable', 'string', 'max:100'],
            'pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'external_url' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
    }

    protected function prepareData(Request $request, array $validated, ?Report $report = null): array
    {
        $stats = [];
        $values = $request->input('stats_values', []);
        $labels = $request->input('stats_labels', []);

        foreach ((array) $values as $index => $value) {
            $label = $labels[$index] ?? null;
            if (trim((string) $value) !== '' && trim((string) $label) !== '') {
                $stats[] = ['value' => trim((string) $value), 'label' => trim((string) $label)];
            }
        }

        $cover = $report?->cover_image;

        if ($request->hasFile('cover_image')) {
            remove_public_upload($cover);
            $cover = store_public_upload($request->file('cover_image'), 'reports');
        } elseif ($request->boolean('remove_cover')) {
            remove_public_upload($cover);
            $cover = null;
        }

        $pdf = $report?->pdf_url;

        if ($request->hasFile('pdf_file')) {
            remove_public_upload($pdf);
            $pdf = store_public_upload($request->file('pdf_file'), 'reports');
        } elseif ($request->boolean('remove_pdf')) {
            remove_public_upload($pdf);
            $pdf = null;
        }

        return [
            'slug' => $validated['slug'],
            'title' => $validated['title'],
            'tag' => $validated['tag'] ?? null,
            'date_label' => $validated['date_label'] ?? null,
            'published_at' => $validated['published_at'] ?? null,
            'excerpt' => $validated['excerpt'] ?? null,
            'body' => $validated['body'] ?? null,
            'cover_image' => $cover,
            'stats' => $stats,
            'pdf_url' => $pdf,
            'external_url' => $validated['external_url'] ?? null,
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }

    protected function syncRelated(Report $report, ?string $oldSlug): void
    {
        if ($oldSlug && $oldSlug !== $report->slug) {
            SitemapEntry::query()->where('path', '/'.$oldSlug)->delete();
            SeoMeta::query()->where('page_key', $oldSlug)->delete();
        }

        SitemapEntry::query()->updateOrCreate(
            ['path' => '/'.$report->slug],
            ['label' => $report->title, 'priority' => 0.7, 'changefreq' => 'monthly', 'is_enabled' => $report->is_published]
        );

        SeoMeta::query()->firstOrCreate(
            ['page_key' => $report->slug],
            [
                'label' => $report->title,
                'title' => $report->title.' | '.setting('site_name', 'Faith & Fun Global Foundation'),
                'description' => $report->excerpt,
                'og_image' => $report->cover_image,
                'robots' => 'index, follow',
            ]
        );
    }
}

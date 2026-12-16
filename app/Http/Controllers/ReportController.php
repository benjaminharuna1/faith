<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Contracts\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $reports = Report::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        return view('reports.index', [
            'pageKey' => 'reports',
            'reports' => $reports,
        ]);
    }

    public function show(Report $report): View
    {
        abort_unless($report->is_published, 404);

        return view('reports.show', [
            'report' => $report,
            'pageKey' => $report->slug,
            'seo' => seo_for($report->slug, [
                'title' => $report->title.' | '.setting('site_name', 'Faith & Fun Global Foundation'),
                'description' => $report->excerpt ?: setting('default_meta_description'),
                'og_image' => $report->cover_url ?: null,
            ]),
        ]);
    }
}

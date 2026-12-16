<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Report;

class SlugController extends Controller
{
    public function __invoke(string $slug)
    {
        $page = Page::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        if ($page) {
            return view('pages.show', [
                'page' => $page,
                'pageKey' => $page->slug,
            ]);
        }

        $report = Report::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        if ($report) {
            return app(ReportController::class)->show($report);
        }

        abort(404);
    }
}

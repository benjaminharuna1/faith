<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use App\Models\Donation;
use App\Models\GalleryItem;
use App\Models\Page;
use App\Models\Report;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $completedDonations = Donation::query()->where('status', 'completed');

        return view('admin.dashboard', [
            'stats' => [
                'donations_total' => (clone $completedDonations)->sum('amount'),
                'donations_completed' => (clone $completedDonations)->count(),
                'donations_pending' => Donation::query()->where('status', 'pending')->count(),
                'submissions_new' => ContactSubmission::query()->where('status', 'new')->count(),
                'submissions_total' => ContactSubmission::query()->count(),
                'gallery_count' => GalleryItem::query()->count(),
                'reports_count' => Report::query()->count(),
                'pages_count' => Page::query()->count(),
            ],
            'recentDonations' => Donation::query()->latest()->limit(6)->get(),
            'recentSubmissions' => ContactSubmission::query()->latest()->limit(6)->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DonationAdminController extends Controller
{
    public function index(Request $request): View
    {
        $query = Donation::query()->latest();

        if ($request->filled('status') && array_key_exists((string) $request->input('status'), Donation::statuses())) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('channel') && array_key_exists((string) $request->input('channel'), Donation::channels())) {
            $query->where('channel', $request->input('channel'));
        }

        if ($request->filled('q')) {
            $search = '%'.$request->input('q').'%';
            $query->where(function ($inner) use ($search) {
                $inner->where('reference', 'like', $search)
                    ->orWhere('name', 'like', $search)
                    ->orWhere('email', 'like', $search);
            });
        }

        $totalCompleted = Donation::query()->where('status', 'completed')->sum('amount');

        return view('admin.donations.index', [
            'donations' => $query->paginate(15)->withQueryString(),
            'statuses' => Donation::statuses(),
            'channels' => Donation::channels(),
            'totalCompleted' => $totalCompleted,
        ]);
    }

    public function show(Donation $donation): View
    {
        return view('admin.donations.show', [
            'donation' => $donation,
            'statuses' => Donation::statuses(),
        ]);
    }

    public function updateStatus(Request $request, Donation $donation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Donation::statuses()))],
        ]);

        $data = ['status' => $validated['status']];

        if ($validated['status'] === 'completed' && ! $donation->paid_at) {
            $data['paid_at'] = now();
        }

        if ($validated['status'] !== 'completed') {
            $data['paid_at'] = null;
        }

        $donation->update($data);

        return back()->with('success', 'Donation status updated.');
    }

    public function destroy(Donation $donation): RedirectResponse
    {
        $donation->delete();

        return redirect()->route('admin.donations.index')->with('success', 'Donation record deleted.');
    }
}

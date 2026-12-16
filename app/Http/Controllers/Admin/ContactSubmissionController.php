<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactSubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $query = ContactSubmission::query()->latest();

        if ($request->filled('type') && array_key_exists((string) $request->input('type'), ContactSubmission::types())) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('status') && array_key_exists((string) $request->input('status'), ContactSubmission::statuses())) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('q')) {
            $search = '%'.$request->input('q').'%';
            $query->where(function ($inner) use ($search) {
                $inner->where('name', 'like', $search)
                    ->orWhere('email', 'like', $search)
                    ->orWhere('subject', 'like', $search)
                    ->orWhere('organization', 'like', $search)
                    ->orWhere('message', 'like', $search);
            });
        }

        return view('admin.submissions.index', [
            'submissions' => $query->paginate(15)->withQueryString(),
            'types' => ContactSubmission::types(),
            'statuses' => ContactSubmission::statuses(),
        ]);
    }

    public function show(ContactSubmission $submission): View
    {
        if ($submission->status === 'new') {
            $submission->update(['status' => 'read']);
        }

        return view('admin.submissions.show', [
            'submission' => $submission,
            'statuses' => ContactSubmission::statuses(),
        ]);
    }

    public function updateStatus(Request $request, ContactSubmission $submission): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(ContactSubmission::statuses()))],
        ]);

        $submission->update(['status' => $validated['status']]);

        return back()->with('success', 'Submission status updated.');
    }

    public function destroy(ContactSubmission $submission): RedirectResponse
    {
        $submission->delete();

        return redirect()->route('admin.submissions.index')->with('success', 'Submission deleted.');
    }
}

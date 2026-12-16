@extends('admin.layout')

@section('title', 'Contact Submissions')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2>All Submissions</h2>
            <span class="text-muted text-small">{{ $submissions->total() }} total</span>
        </div>
        <div class="card-body" style="border-bottom:1px solid var(--a-border);">
            <form method="GET" action="{{ route('admin.submissions.index') }}" class="filter-bar">
                <div class="form-group grow">
                    <label class="form-label" for="q">Search</label>
                    <input id="q" type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Name, email, subject or message">
                </div>
                <div class="form-group">
                    <label class="form-label" for="type">Type</label>
                    <select id="type" name="type" class="form-control">
                        <option value="">All types</option>
                        @foreach ($types as $key => $label)
                            <option value="{{ $key }}" @selected(request('type') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="">All statuses</option>
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.submissions.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject / Message</th>
                        <th>Status</th>
                        <th>Received</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($submissions as $submission)
                        <tr>
                            <td><span class="badge badge-orange">{{ $submission->type_label }}</span></td>
                            <td><strong>{{ $submission->name }}</strong>@if ($submission->organization)<br><span class="text-muted text-small">{{ $submission->organization }}</span>@endif</td>
                            <td class="text-muted">{{ $submission->email }}</td>
                            <td class="truncate">{{ $submission->subject ?: \Illuminate\Support\Str::limit($submission->message, 80) }}</td>
                            <td><span class="badge badge-{{ $submission->status }}">{{ $submission->status_label }}</span></td>
                            <td class="text-small">{{ $submission->created_at->format('M j, Y g:ia') }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.submissions.show', $submission) }}" class="btn btn-secondary btn-sm">View</a>
                                    <form method="POST" action="{{ route('admin.submissions.destroy', $submission) }}" class="inline-form" data-confirm="Delete this submission permanently?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty">No submissions found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('admin.partials.pagination', ['paginator' => $submissions])
    </div>
@endsection

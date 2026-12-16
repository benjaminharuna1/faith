@extends('admin.layout')

@section('title', 'Submission Details')

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $submission->type_label }} from {{ $submission->name }}</h2>
            <p>Received {{ $submission->created_at->format('F j, Y \a\t g:ia') }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.submissions.index') }}" class="btn btn-secondary">&larr; Back to Submissions</a>
            <form method="POST" action="{{ route('admin.submissions.destroy', $submission) }}" data-confirm="Delete this submission permanently?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete Submission</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Status</h2>
            <span class="badge badge-{{ $submission->status }}">{{ $submission->status_label }}</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.submissions.status', $submission) }}" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label class="form-label" for="status">Update status</label>
                    <select id="status" name="status" class="form-control" style="min-width:200px;">
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($submission->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Save Status</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2>Submission Details</h2></div>
        <div class="card-body">
            <div class="detail-list">
                <div class="detail-item">
                    <div class="detail-label">Name</div>
                    <div class="detail-value">{{ $submission->name }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><a href="mailto:{{ $submission->email }}" style="color:var(--a-orange);font-weight:600;">{{ $submission->email }}</a></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Phone</div>
                    <div class="detail-value">{{ $submission->phone ?: '—' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Organisation</div>
                    <div class="detail-value">{{ $submission->organization ?: '—' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Subject</div>
                    <div class="detail-value">{{ $submission->subject ?: '—' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Type</div>
                    <div class="detail-value">{{ $submission->type_label }}</div>
                </div>
                @if (! empty($submission->extra))
                    @foreach ($submission->extra as $key => $value)
                        <div class="detail-item">
                            <div class="detail-label">{{ ucwords(str_replace('_', ' ', $key)) }}</div>
                            <div class="detail-value">{{ is_scalar($value) ? $value : json_encode($value) }}</div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2>Message</h2></div>
        <div class="card-body">
            <p style="white-space:pre-line;line-height:1.8;margin:0;">{{ $submission->message ?: 'No message provided.' }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2>Technical Details</h2></div>
        <div class="card-body">
            <table class="meta-table">
                <tr><td>IP Address</td><td class="mono">{{ $submission->ip_address ?: '—' }}</td></tr>
                <tr><td>User Agent</td><td class="text-small">{{ $submission->user_agent ?: '—' }}</td></tr>
                <tr><td>Submitted</td><td>{{ $submission->created_at->format('F j, Y g:i:sa') }}</td></tr>
                <tr><td>Last Updated</td><td>{{ $submission->updated_at->format('F j, Y g:i:sa') }}</td></tr>
            </table>
        </div>
    </div>
@endsection

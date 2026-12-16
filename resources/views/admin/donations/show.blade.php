@extends('admin.layout')

@section('title', 'Donation Details')

@section('content')
    <div class="page-head">
        <div>
            <h2>Donation {{ $donation->reference }}</h2>
            <p>Created {{ $donation->created_at->format('F j, Y \a\t g:ia') }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary">&larr; Back to Donations</a>
            <a href="{{ route('donations.show', $donation->reference) }}" target="_blank" rel="noopener" class="btn btn-secondary">Public Receipt Page</a>
            <form method="POST" action="{{ route('admin.donations.destroy', $donation) }}" data-confirm="Delete this donation record permanently?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete Record</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Payment Status</h2>
            <span class="badge badge-{{ $donation->status }}">{{ $donation->status_label }}</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.donations.status', $donation) }}" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label class="form-label" for="status">Update status</label>
                    <select id="status" name="status" class="form-control" style="min-width:220px;">
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($donation->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Save Status</button>
            </form>
            <p class="form-hint" style="margin-top:10px;">Use this to confirm bank transfers manually once you have verified the payment. Marking as completed also sets the paid date.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2>Donation Information</h2></div>
        <div class="card-body">
            <div class="detail-list">
                <div class="detail-item">
                    <div class="detail-label">Reference</div>
                    <div class="detail-value mono">{{ $donation->reference }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Amount</div>
                    <div class="detail-value"><strong>{{ $donation->formatted_amount }}</strong></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Donor Name</div>
                    <div class="detail-value">{{ $donation->name }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Donor Email</div>
                    <div class="detail-value"><a href="mailto:{{ $donation->email }}" style="color:var(--a-orange);font-weight:600;">{{ $donation->email }}</a></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Phone</div>
                    <div class="detail-value">{{ $donation->phone ?: '—' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Purpose</div>
                    <div class="detail-value">{{ $donation->purpose ?: 'General Fund' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Channel</div>
                    <div class="detail-value">{{ $donation->channel_label }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">{{ $donation->status_label }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Paystack Reference</div>
                    <div class="detail-value mono">{{ $donation->paystack_reference ?: '—' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Paystack Transaction ID</div>
                    <div class="detail-value mono">{{ $donation->paystack_transaction_id ?: '—' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Paid At</div>
                    <div class="detail-value">{{ $donation->paid_at ? $donation->paid_at->format('F j, Y g:i:sa') : '—' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Last Updated</div>
                    <div class="detail-value">{{ $donation->updated_at->format('F j, Y g:i:sa') }}</div>
                </div>
            </div>
            @if ($donation->message)
                <div class="detail-item" style="margin-top:18px;">
                    <div class="detail-label">Donor Message</div>
                    <div class="detail-value">{{ $donation->message }}</div>
                </div>
            @endif
        </div>
    </div>

    @if (! empty($donation->metadata))
        <div class="card">
            <div class="card-header"><h2>Payment Metadata</h2></div>
            <div class="card-body">
                <pre class="mono" style="white-space:pre-wrap;word-break:break-word;margin:0;background:#f9fafb;border:1px solid var(--a-border);border-radius:10px;padding:14px;">{{ json_encode($donation->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
            </div>
        </div>
    @endif
@endsection

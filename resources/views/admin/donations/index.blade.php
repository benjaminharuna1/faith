@extends('admin.layout')

@section('title', 'Donations')

@section('content')
    <div class="stat-grid" style="grid-template-columns:repeat(2,minmax(0,1fr));">
        <div class="stat-card accent-orange">
            <div class="stat-label">Completed Donations</div>
            <div class="stat-value">{{ setting('paystack_currency', 'NGN') }} {{ number_format((float) $totalCompleted, 2) }}</div>
            <div class="stat-sub">All confirmed donations</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Donation Records</div>
            <div class="stat-value">{{ $donations->total() }}</div>
            <div class="stat-sub">Matching current filters</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>All Donations</h2>
        </div>
        <div class="card-body" style="border-bottom:1px solid var(--a-border);">
            <form method="GET" action="{{ route('admin.donations.index') }}" class="filter-bar">
                <div class="form-group grow">
                    <label class="form-label" for="q">Search</label>
                    <input id="q" type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Reference, donor name or email">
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
                <div class="form-group">
                    <label class="form-label" for="channel">Channel</label>
                    <select id="channel" name="channel" class="form-control">
                        <option value="">All channels</option>
                        @foreach ($channels as $key => $label)
                            <option value="{{ $key }}" @selected(request('channel') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Donor</th>
                        <th>Amount</th>
                        <th>Purpose</th>
                        <th>Channel</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($donations as $donation)
                        <tr>
                            <td class="mono">{{ $donation->reference }}</td>
                            <td>
                                <strong>{{ $donation->name }}</strong><br>
                                <span class="text-muted text-small">{{ $donation->email }}</span>
                            </td>
                            <td><strong>{{ $donation->formatted_amount }}</strong></td>
                            <td>{{ $donation->purpose ?: 'General Fund' }}</td>
                            <td>{{ $donation->channel_label }}</td>
                            <td><span class="badge badge-{{ $donation->status }}">{{ $donation->status_label }}</span></td>
                            <td class="text-small">{{ $donation->created_at->format('M j, Y g:ia') }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.donations.show', $donation) }}" class="btn btn-secondary btn-sm">View</a>
                                    <form method="POST" action="{{ route('admin.donations.destroy', $donation) }}" class="inline-form" data-confirm="Delete this donation record permanently?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="empty">No donations found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('admin.partials.pagination', ['paginator' => $donations])
    </div>
@endsection

@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="stat-grid">
        <div class="stat-card accent-orange">
            <div class="stat-label">Total Donations Received</div>
            <div class="stat-value">{{ setting('paystack_currency', 'NGN') }} {{ number_format((float) $stats['donations_total'], 2) }}</div>
            <div class="stat-sub">{{ $stats['donations_completed'] }} completed donation{{ $stats['donations_completed'] === 1 ? '' : 's' }}</div>
        </div>
        <div class="stat-card accent-green">
            <div class="stat-label">Pending Donations</div>
            <div class="stat-value">{{ $stats['donations_pending'] }}</div>
            <div class="stat-sub">Awaiting bank transfer or payment confirmation</div>
        </div>
        <div class="stat-card accent-teal">
            <div class="stat-label">Contact Submissions</div>
            <div class="stat-value">{{ $stats['submissions_total'] }}</div>
            <div class="stat-sub">{{ $stats['submissions_new'] }} new / unread</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Website Content</div>
            <div class="stat-value">{{ $stats['gallery_count'] + $stats['reports_count'] + $stats['pages_count'] }}</div>
            <div class="stat-sub">{{ $stats['gallery_count'] }} gallery • {{ $stats['reports_count'] }} reports • {{ $stats['pages_count'] }} pages</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Recent Donations</h2>
            <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary btn-sm">View All Donations</a>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Donor</th>
                        <th>Amount</th>
                        <th>Channel</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentDonations as $donation)
                        <tr>
                            <td class="mono">{{ $donation->reference }}</td>
                            <td>
                                <strong>{{ $donation->name }}</strong><br>
                                <span class="text-muted text-small">{{ $donation->email }}</span>
                            </td>
                            <td><strong>{{ $donation->formatted_amount }}</strong></td>
                            <td>{{ $donation->channel_label }}</td>
                            <td><span class="badge badge-{{ $donation->status }}">{{ $donation->status_label }}</span></td>
                            <td>{{ $donation->created_at->format('M j, Y') }}</td>
                            <td><a href="{{ route('admin.donations.show', $donation) }}" class="btn btn-secondary btn-sm">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty">No donations yet. Donations made through the website will appear here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Recent Contact Submissions</h2>
            <a href="{{ route('admin.submissions.index') }}" class="btn btn-secondary btn-sm">View All Submissions</a>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Received</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentSubmissions as $submission)
                        <tr>
                            <td><span class="badge badge-orange">{{ $submission->type_label }}</span></td>
                            <td><strong>{{ $submission->name }}</strong></td>
                            <td class="text-muted">{{ $submission->email }}</td>
                            <td><span class="badge badge-{{ $submission->status }}">{{ $submission->status_label }}</span></td>
                            <td>{{ $submission->created_at->diffForHumans() }}</td>
                            <td><a href="{{ route('admin.submissions.show', $submission) }}" class="btn btn-secondary btn-sm">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">No contact submissions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

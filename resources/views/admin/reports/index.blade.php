@extends('admin.layout')

@section('title', 'Reports')

@section('content')
    <div class="page-head">
        <div>
            <h2>Impact Reports</h2>
            <p>Manage the reports shown on the Reports page and their detail pages.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('reports.index') }}" target="_blank" rel="noopener" class="btn btn-secondary">View Reports Page</a>
            <a href="{{ route('admin.reports.create') }}" class="btn btn-primary">+ New Report</a>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Cover</th>
                        <th>Title</th>
                        <th>Tag</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td>
                                @if ($report->cover_url)
                                    <img src="{{ $report->cover_url }}" alt="{{ $report->title }}" class="table-thumb">
                                @else
                                    <span class="text-muted text-small">No cover</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $report->title }}</strong><br>
                                <span class="text-muted text-small mono">/{{ $report->slug }}</span>
                            </td>
                            <td>{{ $report->tag ?: '—' }}</td>
                            <td class="text-small">{{ $report->date_label ?: optional($report->published_at)->format('M j, Y') ?: '—' }}</td>
                            <td><span class="badge {{ $report->is_published ? 'badge-completed' : 'badge-grey' }}">{{ $report->is_published ? 'Published' : 'Draft' }}</span></td>
                            <td>{{ $report->sort_order }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ $report->url }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">View</a>
                                    <a href="{{ route('admin.reports.edit', $report) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.reports.destroy', $report) }}" class="inline-form" data-confirm="Delete this report and its sitemap/SEO entries?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty">No reports yet. Create your first impact report.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('admin.partials.pagination', ['paginator' => $reports])
    </div>
@endsection

@extends('admin.layout')

@section('title', 'Pages & Policies')

@section('content')
    <div class="page-head">
        <div>
            <h2>Pages &amp; Policies</h2>
            <p>Manage legal and policy pages such as Privacy Policy, Terms of Service, and Safeguarding Policy.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">+ New Page</a>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>URL</th>
                        <th>Status</th>
                        <th>Sitemap</th>
                        <th>Last Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pages as $page)
                        <tr>
                            <td><strong>{{ $page->title }}</strong></td>
                            <td class="mono">/{{ $page->slug }}</td>
                            <td><span class="badge {{ $page->is_published ? 'badge-completed' : 'badge-grey' }}">{{ $page->is_published ? 'Published' : 'Draft' }}</span></td>
                            <td><span class="badge {{ $page->show_in_sitemap ? 'badge-green' : 'badge-grey' }}">{{ $page->show_in_sitemap ? 'Included' : 'Excluded' }}</span></td>
                            <td class="text-small">{{ $page->updated_at->format('M j, Y') }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ $page->url }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">View</a>
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" class="inline-form" data-confirm="Delete this page permanently?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">No pages yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('admin.partials.pagination', ['paginator' => $pages])
    </div>
@endsection

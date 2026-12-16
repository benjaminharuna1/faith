@extends('admin.layout')

@section('title', 'SEO')

@section('content')
    <div class="page-head">
        <div>
            <h2>Search Engine Optimisation</h2>
            <p>Per-page meta titles, descriptions, keywords, Open Graph images, canonical URLs, and robots directives. Global defaults are in <a href="{{ route('admin.settings.index', ['tab' => 'seo']) }}" style="color:var(--a-orange);font-weight:600;">Settings &rarr; SEO</a>.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.seo.create') }}" class="btn btn-primary">+ New SEO Entry</a>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Page Key</th>
                        <th>Label</th>
                        <th>Meta Title</th>
                        <th>Description</th>
                        <th>Robots</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($metas as $meta)
                        <tr>
                            <td class="mono">{{ $meta->page_key }}</td>
                            <td>{{ $meta->label ?: '—' }}</td>
                            <td class="truncate">{{ $meta->title ?: '—' }}</td>
                            <td class="truncate text-small text-muted">{{ $meta->description ?: '—' }}</td>
                            <td><span class="badge {{ str_contains((string) $meta->robots, 'noindex') ? 'badge-grey' : 'badge-completed' }}">{{ $meta->robots ?: 'default' }}</span></td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.seo.edit', $meta) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.seo.destroy', $meta) }}" class="inline-form" data-confirm="Delete this SEO entry?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">No SEO entries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('admin.partials.pagination', ['paginator' => $metas])
    </div>
@endsection

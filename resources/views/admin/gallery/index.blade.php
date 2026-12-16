@extends('admin.layout')

@section('title', 'Gallery')

@section('content')
    <div class="page-head">
        <div>
            <h2>Gallery Items</h2>
            <p>Manage the photos displayed in the "Moments of Joy, Growth &amp; Purpose" gallery on the home page.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('home') }}#gallery" target="_blank" rel="noopener" class="btn btn-secondary">View Gallery</a>
            <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">+ Add Gallery Item</a>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Featured</th>
                        <th>Visible</th>
                        <th>Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td><img src="{{ $item->image_url }}" alt="{{ $item->alt ?: $item->title }}" class="table-thumb"></td>
                            <td><strong>{{ $item->title }}</strong></td>
                            <td><span class="badge badge-orange">{{ $item->category_label }}</span></td>
                            <td><span class="badge {{ $item->featured ? 'badge-green' : 'badge-grey' }}">{{ $item->featured ? 'Yes' : 'No' }}</span></td>
                            <td><span class="badge {{ $item->is_visible ? 'badge-completed' : 'badge-grey' }}">{{ $item->is_visible ? 'Visible' : 'Hidden' }}</span></td>
                            <td>{{ $item->sort_order }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.gallery.edit', $item) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}" class="inline-form" data-confirm="Delete this gallery item and its image?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty">No gallery items yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('admin.partials.pagination', ['paginator' => $items])
    </div>
@endsection

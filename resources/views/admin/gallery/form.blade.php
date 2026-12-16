@extends('admin.layout')

@section('title', $item->exists ? 'Edit Gallery Item' : 'Add Gallery Item')

@section('content')
    @php $isEdit = $item->exists; @endphp

    <div class="page-head">
        <div>
            <h2>{{ $isEdit ? 'Edit Gallery Item' : 'Add Gallery Item' }}</h2>
            <p>{{ $isEdit ? 'Update the photo details and visibility.' : 'Upload a new photo for the home page gallery.' }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary">&larr; Back to Gallery</a>
        </div>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.gallery.update', $item) : route('admin.gallery.store') }}" enctype="multipart/form-data" class="form-grid">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="card">
            <div class="card-header"><h2>Photo Details</h2></div>
            <div class="card-body">
                <div class="form-grid cols-2">
                    <div class="form-group span-full">
                        <label for="title" class="form-label">Title / Caption *</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $item->title) }}" required maxlength="191" class="form-control" placeholder="e.g. Children in classroom learning session">
                        <span class="form-hint">Shown on hover and used as the image alt text by default.</span>
                        @error('title')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="category" class="form-label">Category *</label>
                        <select id="category" name="category" class="form-control">
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}" @selected(old('category', $item->category) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="sort_order" class="form-label">Sort Order</label>
                        <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order) }}" min="0" max="9999" class="form-control">
                        @error('sort_order')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="alt" class="form-label">Alt Text</label>
                        <input id="alt" type="text" name="alt" value="{{ old('alt', $item->alt) }}" maxlength="191" class="form-control" placeholder="Describe the image for accessibility">
                        @error('alt')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <span class="form-label">Options</span>
                        <div style="display:flex;flex-direction:column;gap:8px;padding-top:4px;">
                            <label class="form-check">
                                <input type="hidden" name="featured" value="0">
                                <input type="checkbox" name="featured" value="1" @checked(old('featured', $item->featured))>
                                Featured (large tile in the gallery grid)
                            </label>
                            <label class="form-check">
                                <input type="hidden" name="is_visible" value="0">
                                <input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $item->is_visible ?? true))>
                                Visible on the website
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="image" class="form-label">Photo {{ $isEdit ? '(leave blank to keep current)' : '*' }}</label>
                        <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control" data-preview="#gallery-preview" @required(! $isEdit)>
                        <span class="form-hint">JPG, PNG or WebP, max 5 MB. Square crops look best.</span>
                        @error('image')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <span class="form-label">Preview</span>
                        <img id="gallery-preview" src="{{ $item->exists ? $item->image_url : '' }}" alt="Gallery preview" class="preview-img" style="{{ $item->exists ? '' : 'display:none;' }}">
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;">
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Save Changes' : 'Add to Gallery' }}</button>
        </div>
    </form>
@endsection

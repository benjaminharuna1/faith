@extends('admin.layout')

@section('title', $meta->exists ? 'Edit SEO Entry' : 'New SEO Entry')

@section('content')
    @php $isEdit = $meta->exists; @endphp

    <div class="page-head">
        <div>
            <h2>{{ $isEdit ? 'Edit SEO Entry' : 'New SEO Entry' }}</h2>
            <p>Page keys used by the website: home, about, programmes, impact, reports, contact, safeguarding-policy, privacy-policy, terms-of-service, and report slugs.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.seo.index') }}" class="btn btn-secondary">&larr; Back to SEO</a>
        </div>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.seo.update', $meta) : route('admin.seo.store') }}" class="form-grid">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="card">
            <div class="card-header"><h2>Meta Information</h2></div>
            <div class="card-body">
                <div class="form-grid cols-2">
                    <div class="form-group">
                        <label for="page_key" class="form-label">Page Key *</label>
                        <input id="page_key" type="text" name="page_key" value="{{ old('page_key', $meta->page_key) }}" required maxlength="100" class="form-control" placeholder="e.g. home or about">
                        @error('page_key')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="label" class="form-label">Label (for admin reference)</label>
                        <input id="label" type="text" name="label" value="{{ old('label', $meta->label) }}" maxlength="191" class="form-control" placeholder="e.g. Home">
                        @error('label')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group span-full">
                        <label for="title" class="form-label">Meta Title</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $meta->title) }}" maxlength="191" class="form-control" placeholder="Page title shown in search results and browser tab">
                        <span class="form-hint">Recommended: 50–60 characters.</span>
                        @error('title')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group span-full">
                        <label for="description" class="form-label">Meta Description</label>
                        <textarea id="description" name="description" maxlength="2000" class="form-control" placeholder="A short summary shown in search engine results...">{{ old('description', $meta->description) }}</textarea>
                        <span class="form-hint">Recommended: 150–160 characters.</span>
                        @error('description')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group span-full">
                        <label for="keywords" class="form-label">Meta Keywords</label>
                        <textarea id="keywords" name="keywords" maxlength="2000" class="form-control" style="min-height:80px;" placeholder="comma, separated, keywords">{{ old('keywords', $meta->keywords) }}</textarea>
                        @error('keywords')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="og_image" class="form-label">Open Graph / Twitter Image</label>
                        <input id="og_image" type="text" name="og_image" value="{{ old('og_image', $meta->og_image) }}" maxlength="191" class="form-control" placeholder="/images/og-image.jpg or https://...">
                        @error('og_image')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="canonical_url" class="form-label">Canonical URL (optional)</label>
                        <input id="canonical_url" type="text" name="canonical_url" value="{{ old('canonical_url', $meta->canonical_url) }}" maxlength="191" class="form-control" placeholder="Leave blank to use the current page URL">
                        @error('canonical_url')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group span-full">
                        <label for="robots" class="form-label">Robots Directive</label>
                        <input id="robots" type="text" name="robots" value="{{ old('robots', $meta->robots) }}" maxlength="191" class="form-control" placeholder="index, follow">
                        <span class="form-hint">Use "noindex, nofollow" to hide a page from search engines.</span>
                        @error('robots')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;">
            <a href="{{ route('admin.seo.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Save Changes' : 'Create SEO Entry' }}</button>
        </div>
    </form>
@endsection

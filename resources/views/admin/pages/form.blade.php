@extends('admin.layout')

@section('title', $page->exists ? 'Edit Page' : 'New Page')

@section('content')
    @php $isEdit = $page->exists; @endphp

    <div class="page-head">
        <div>
            <h2>{{ $isEdit ? 'Edit Page' : 'New Page' }}</h2>
            <p>{{ $isEdit ? 'Update the page title, content and visibility.' : 'Create a new page accessible at /your-slug.' }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">&larr; Back to Pages</a>
        </div>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.pages.update', $page) : route('admin.pages.store') }}" class="form-grid">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="card">
            <div class="card-header"><h2>Page Content</h2></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="form-grid cols-2">
                        <div class="form-group">
                            <label for="title" class="form-label">Title *</label>
                            <input id="title" type="text" name="title" value="{{ old('title', $page->title) }}" required maxlength="191" class="form-control" placeholder="e.g. Privacy Policy">
                            @error('title')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="slug" class="form-label">URL Slug</label>
                            <input id="slug" type="text" name="slug" value="{{ old('slug', $page->slug) }}" maxlength="191" class="form-control" placeholder="privacy-policy">
                            <span class="form-hint">Accessible at /your-slug. Leave blank to generate from the title.</span>
                            @error('slug')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="content" class="form-label">Content (HTML allowed)</label>
                        <textarea id="content" name="content" class="form-control code" style="min-height:420px;">{{ old('content', $page->content) }}</textarea>
                        <span class="form-hint">HTML tags are rendered as entered. You can use &lt;h2&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;li&gt;, &lt;strong&gt;, &lt;a href="..."&gt;, &lt;blockquote&gt; and the class "report-lead" on a paragraph for a larger intro.</span>
                        @error('content')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <div style="display:flex;flex-direction:column;gap:8px;">
                            <label class="form-check">
                                <input type="hidden" name="is_published" value="0">
                                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published ?? true))>
                                Published (visible on the website)
                            </label>
                            <label class="form-check">
                                <input type="hidden" name="show_in_sitemap" value="0">
                                <input type="checkbox" name="show_in_sitemap" value="1" @checked(old('show_in_sitemap', $page->show_in_sitemap ?? true))>
                                Include in sitemap.xml
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;">
            <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Save Changes' : 'Create Page' }}</button>
        </div>
    </form>
@endsection

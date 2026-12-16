@extends('admin.layout')

@section('title', $report->exists ? 'Edit Report' : 'New Report')

@section('content')
    @php
        $isEdit = $report->exists;
        $existingStats = $report->stats ?? [];
        $statRows = [];
        for ($i = 0; $i < 4; $i++) {
            $statRows[$i] = $existingStats[$i] ?? ['value' => '', 'label' => ''];
        }
    @endphp

    <div class="page-head">
        <div>
            <h2>{{ $isEdit ? 'Edit Report' : 'New Report' }}</h2>
            <p>{{ $isEdit ? 'Update the report details, content and cover image.' : 'Add a new impact report or programme documentation.' }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">&larr; Back to Reports</a>
        </div>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.reports.update', $report) : route('admin.reports.store') }}" enctype="multipart/form-data" class="form-grid">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="card">
            <div class="card-header"><h2>Basic Information</h2></div>
            <div class="card-body">
                <div class="form-grid cols-2">
                    <div class="form-group">
                        <label for="title" class="form-label">Title *</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $report->title) }}" required maxlength="191" class="form-control" placeholder="e.g. Positive Paternity 2026 — Impact Report">
                        @error('title')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="slug" class="form-label">URL Slug</label>
                        <input id="slug" type="text" name="slug" value="{{ old('slug', $report->slug) }}" maxlength="191" class="form-control" placeholder="positive-paternity-2026-impact">
                        <span class="form-hint">Leave blank to generate from the title. The report will be available at /your-slug.</span>
                        @error('slug')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="tag" class="form-label">Tag / Programme Label</label>
                        <input id="tag" type="text" name="tag" value="{{ old('tag', $report->tag) }}" maxlength="191" class="form-control" placeholder="e.g. Father's Day Programme">
                        @error('tag')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="date_label" class="form-label">Date Display Text</label>
                        <input id="date_label" type="text" name="date_label" value="{{ old('date_label', $report->date_label) }}" maxlength="100" class="form-control" placeholder="e.g. 13 June 2026">
                        @error('date_label')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="published_at" class="form-label">Published Date</label>
                        <input id="published_at" type="date" name="published_at" value="{{ old('published_at', optional($report->published_at)->format('Y-m-d')) }}" class="form-control">
                        @error('published_at')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="sort_order" class="form-label">Sort Order</label>
                        <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $report->sort_order ?? 0) }}" min="0" max="9999" class="form-control">
                        <span class="form-hint">Lower numbers appear first.</span>
                        @error('sort_order')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group span-full">
                        <label class="form-check">
                            <input type="hidden" name="is_published" value="0">
                            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $report->is_published ?? true))>
                            Published (visible on the website)
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2>Report Content</h2></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="excerpt" class="form-label">Short Summary / Excerpt</label>
                        <textarea id="excerpt" name="excerpt" maxlength="2000" class="form-control" placeholder="A short summary shown on the reports card and at the top of the report page...">{{ old('excerpt', $report->excerpt) }}</textarea>
                        @error('excerpt')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="body" class="form-label">Full Report Content (HTML allowed)</label>
                        <textarea id="body" name="body" class="form-control code" style="min-height:320px;" placeholder="<p>Introduction...</p>&#10;<h2>Programme Overview</h2>&#10;<p>...</p>">{{ old('body', $report->body) }}</textarea>
                        <span class="form-hint">You can use HTML tags such as &lt;h2&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;li&gt;, &lt;strong&gt;, &lt;blockquote&gt; and &lt;a href="..."&gt;.</span>
                        @error('body')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="external_url" class="form-label">External Report URL (optional)</label>
                        <input id="external_url" type="url" name="external_url" value="{{ old('external_url', $report->external_url) }}" maxlength="500" class="form-control" placeholder="https://...">
                        <span class="form-hint">If set, clicking the report card opens this URL instead of the report detail page.</span>
                        @error('external_url')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2>Key Statistics</h2></div>
            <div class="card-body">
                <p class="form-hint" style="margin-top:0;margin-bottom:12px;">Up to 4 statistics shown on the report card and report page. Leave rows blank to hide them.</p>
                @foreach ($statRows as $i => $stat)
                    <div class="stat-row">
                        <div class="form-group">
                            <label class="form-label" for="stat-value-{{ $i }}">Value {{ $i + 1 }}</label>
                            <input id="stat-value-{{ $i }}" type="text" name="stats_values[]" value="{{ old('stats_values.'.$i, $stat['value'] ?? '') }}" maxlength="50" class="form-control" placeholder="e.g. 293">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="stat-label-{{ $i }}">Label {{ $i + 1 }}</label>
                            <input id="stat-label-{{ $i }}" type="text" name="stats_labels[]" value="{{ old('stats_labels.'.$i, $stat['label'] ?? '') }}" maxlength="100" class="form-control" placeholder="e.g. Men Reached">
                        </div>
                        <div></div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2>Cover Image &amp; PDF</h2></div>
            <div class="card-body">
                <div class="form-grid cols-2">
                    <div class="form-group">
                        <label for="cover_image" class="form-label">Cover Image {{ $isEdit ? '(leave blank to keep current)' : '' }}</label>
                        <input id="cover_image" type="file" name="cover_image" accept="image/jpeg,image/png,image/webp" class="form-control" data-preview="#cover-preview">
                        <span class="form-hint">JPG, PNG or WebP, max 5 MB. Recommended ratio 16:10.</span>
                        @error('cover_image')<span class="form-error">{{ $message }}</span>@enderror
                        @if ($isEdit && $report->cover_url)
                            <label class="form-check" style="margin-top:8px;">
                                <input type="checkbox" name="remove_cover" value="1"> Remove current cover image
                            </label>
                        @endif
                    </div>
                    <div class="form-group">
                        <span class="form-label">Preview</span>
                        <img id="cover-preview" src="{{ $report->cover_url }}" alt="Cover preview" class="preview-img" style="{{ $report->cover_url ? '' : 'display:none;' }}">
                    </div>
                    <div class="form-group">
                        <label for="pdf_file" class="form-label">Report PDF (optional)</label>
                        <input id="pdf_file" type="file" name="pdf_file" accept="application/pdf" class="form-control">
                        <span class="form-hint">PDF, max 20 MB.</span>
                        @error('pdf_file')<span class="form-error">{{ $message }}</span>@enderror
                        @if ($isEdit && $report->pdf_url)
                            <label class="form-check" style="margin-top:8px;">
                                <input type="checkbox" name="remove_pdf" value="1"> Remove current PDF
                            </label>
                        @endif
                    </div>
                    @if ($isEdit && $report->pdf_url)
                        <div class="form-group">
                            <span class="form-label">Current PDF</span>
                            <a href="{{ $report->pdf_url_resolved }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm" style="align-self:flex-start;">Open Current PDF</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;">
            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Save Changes' : 'Create Report' }}</button>
        </div>
    </form>
@endsection

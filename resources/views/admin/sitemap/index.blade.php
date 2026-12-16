@extends('admin.layout')

@section('title', 'Sitemap')

@section('content')
    <div class="page-head">
        <div>
            <h2>XML Sitemap</h2>
            <p>The sitemap is generated dynamically from the entries below at <span class="mono">/sitemap.xml</span>.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('sitemap') }}" target="_blank" rel="noopener" class="btn btn-secondary">View sitemap.xml</a>
            <a href="{{ route('robots') }}" target="_blank" rel="noopener" class="btn btn-secondary">View robots.txt</a>
            <a href="{{ route('admin.settings.index', ['tab' => 'sitemap']) }}" class="btn btn-secondary">Sitemap Settings</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2>Add Sitemap Entry</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.sitemap.store') }}" class="filter-bar">
                @csrf
                <div class="form-group grow">
                    <label class="form-label" for="new_path">Path *</label>
                    <input id="new_path" type="text" name="path" value="{{ old('path') }}" required maxlength="191" class="form-control" placeholder="/new-page">
                </div>
                <div class="form-group grow">
                    <label class="form-label" for="new_label">Label</label>
                    <input id="new_label" type="text" name="label" value="{{ old('label') }}" maxlength="191" class="form-control" placeholder="New Page">
                </div>
                <div class="form-group">
                    <label class="form-label" for="new_priority">Priority</label>
                    <input id="new_priority" type="number" name="priority" value="{{ old('priority', '0.5') }}" step="0.1" min="0" max="1" required class="form-control" style="width:110px;">
                </div>
                <div class="form-group">
                    <label class="form-label" for="new_changefreq">Change Frequency</label>
                    <select id="new_changefreq" name="changefreq" class="form-control">
                        @foreach ($frequencies as $freq)
                            <option value="{{ $freq }}" @selected(old('changefreq', 'monthly') === $freq)>{{ ucfirst($freq) }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex;gap:10px;align-items:center;">
                    <label class="form-check">
                        <input type="hidden" name="is_enabled" value="0">
                        <input type="checkbox" name="is_enabled" value="1" checked> Enabled
                    </label>
                    <button type="submit" class="btn btn-primary">Add Entry</button>
                </div>
            </form>
            <p class="form-hint" style="margin-top:10px;">Reports and Pages created in their sections are added to the sitemap automatically.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Sitemap Entries</h2>
            <span class="text-muted text-small">{{ $entries->count() }} entries</span>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Path</th>
                        <th>Label</th>
                        <th>Priority</th>
                        <th>Change Frequency</th>
                        <th>Enabled</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entries as $entry)
                        @php $formId = 'sitemap-form-'.$entry->id; @endphp
                        <tr>
                            <td><input type="text" name="path" value="{{ $entry->path }}" required maxlength="191" class="form-control mono" form="{{ $formId }}"></td>
                            <td><input type="text" name="label" value="{{ $entry->label }}" maxlength="191" class="form-control" form="{{ $formId }}"></td>
                            <td><input type="number" name="priority" value="{{ $entry->priority }}" step="0.1" min="0" max="1" required class="form-control" style="width:90px;" form="{{ $formId }}"></td>
                            <td>
                                <select name="changefreq" class="form-control" style="min-width:120px;" form="{{ $formId }}">
                                    @foreach ($frequencies as $freq)
                                        <option value="{{ $freq }}" @selected($entry->changefreq === $freq)>{{ ucfirst($freq) }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select name="is_enabled" class="form-control" style="min-width:90px;" form="{{ $formId }}">
                                    <option value="1" @selected($entry->is_enabled)>Yes</option>
                                    <option value="0" @selected(! $entry->is_enabled)>No</option>
                                </select>
                            </td>
                            <td>
                                <div class="actions">
                                    <button type="submit" form="{{ $formId }}" class="btn btn-primary btn-sm">Save</button>
                                    <form method="POST" action="{{ route('admin.sitemap.destroy', $entry) }}" class="inline-form" data-confirm="Remove this entry from the sitemap?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">No sitemap entries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($entries as $entry)
        <form id="sitemap-form-{{ $entry->id }}" method="POST" action="{{ route('admin.sitemap.update', $entry) }}">
            @csrf
            @method('PUT')
        </form>
    @endforeach
@endsection

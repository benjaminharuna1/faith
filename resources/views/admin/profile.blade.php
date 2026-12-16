@extends('admin.layout')

@section('title', 'My Profile')

@section('content')
    <div class="page-head">
        <div>
            <h2>My Profile</h2>
            <p>Update your administrator account details and password.</p>
        </div>
    </div>

    <div class="card" style="max-width:720px;">
        <div class="card-header"><h2>Account Details</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.profile.update') }}" class="form-grid">
                @csrf
                @method('PUT')

                <div class="form-grid cols-2">
                    <div class="form-group">
                        <label for="name" class="form-label">Name *</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="191" class="form-control">
                        @error('name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address *</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="191" class="form-control">
                        @error('email')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="help-box">
                    Leave the password fields blank if you do not want to change your password. New passwords must be at least 8 characters.
                </div>

                <div class="form-grid cols-2">
                    <div class="form-group">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input id="current_password" type="password" name="current_password" autocomplete="current-password" class="form-control">
                        @error('current_password')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div></div>
                    <div class="form-group">
                        <label for="password" class="form-label">New Password</label>
                        <input id="password" type="password" name="password" autocomplete="new-password" class="form-control">
                        @error('password')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="form-control">
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection

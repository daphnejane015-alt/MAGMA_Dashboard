@extends('layouts.admin')

@section('title', 'My Profile - Edit Profile')
@section('header_title', 'Edit Profile')

@section('breadcrumbs')
    <div class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </div>
    <div class="breadcrumb-item">
        <a href="#">System</a>
    </div>
    <div class="breadcrumb-item">
        <a href="{{ route('profile') }}">My Profile</a>
    </div>
    <div class="breadcrumb-item active">Edit Profile</div>
@endsection

@section('content')
<div class="content-container">
    <div class="profile-section">
        @if (session('success'))
            <div id="actionToast" class="toast-notification" role="alert">
                <div class="toast-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 11-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                </div>
                <div class="toast-content">
                    <div class="toast-title">Update Successful</div>
                    <div class="toast-msg">{{ session('success') }}</div>
                </div>
                <button type="button" class="toast-close" onclick="dismissToast()">&times;</button>
                <div class="toast-progress"></div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
                <strong>Please fix the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="profile-details">
            <div class="detail-section">
                <h3>Edit Profile Information</h3>
                <p class="description" style="color: var(--potting-soil); margin-bottom: 1.5rem;">Update your personal information and account settings below.</p>

                <form action="{{ route('profile.update') }}" method="POST" class="registration-form">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Full Name <span class="req">*</span></label>
                            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required>
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address <span class="req">*</span></label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required>
                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="phone_number">Phone Number</label>
                            <input type="tel" id="phone_number" name="phone_number" class="form-control" value="{{ old('phone_number', auth()->user()->phone_number) }}">
                            @error('phone_number')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="detail-section" style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid var(--cerulean-blue);">
                        <h3>Change Password (Optional)</h3>
                        <p class="description" style="color: var(--potting-soil); margin-bottom: 1.5rem;">Leave password fields empty to keep your current password.</p>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="password">New Password</label>
                                <div style="position: relative; display: flex; align-items: center;">
                                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter new password" style="padding-right: 2.75rem;">
                                    <button type="button" class="password-toggle" data-target="password" aria-label="Show password" aria-pressed="false">
                                        <svg class="icon-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        <svg class="icon-eye-closed" style="display: none;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/>
                                            <line x1="1" y1="1" x2="23" y2="23"/>
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation">Confirm New Password</label>
                                <div style="position: relative; display: flex; align-items: center;">
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm new password" style="padding-right: 2.75rem;">
                                    <button type="button" class="password-toggle" data-target="password_confirmation" aria-label="Show password" aria-pressed="false">
                                        <svg class="icon-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        <svg class="icon-eye-closed" style="display: none;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/>
                                            <line x1="1" y1="1" x2="23" y2="23"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions" style="margin-top: 2rem;">
                        <button type="submit" class="btn-primary">Save Changes</button>
                        <a href="{{ route('profile') }}" class="btn-secondary" style="text-decoration: none;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function dismissToast() {
        var toast = document.getElementById('actionToast');
        if (toast) {
            toast.classList.remove('toast-visible');
            setTimeout(function() { toast.remove(); }, 350);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var toast = document.getElementById('actionToast');
        if (toast) {
            setTimeout(function() {
                toast.classList.add('toast-visible');
            }, 50);
            setTimeout(function() {
                dismissToast();
            }, 5000);
        }
    });
</script>
@endpush

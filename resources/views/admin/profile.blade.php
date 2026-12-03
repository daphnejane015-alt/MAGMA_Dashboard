@extends('layouts.admin')

@section('title', 'My Profile')
@section('header_title', 'My Profile')

@section('breadcrumbs')
    <div class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </div>
    <div class="breadcrumb-item">
        <a href="#">System Setting</a>
    </div>
    <div class="breadcrumb-item active">My Profile</div>
@endsection

@section('content')
<div class="content-container">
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

    <div class="profile-section">
        <div class="profile-header">
            <div class="profile-avatar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <div class="profile-info">
                <h2>{{ auth()->check() ? auth()->user()->name : 'Admin TVET' }}</h2>
                <p class="profile-role">{{ auth()->check() ? ucfirst(auth()->user()->role) : 'Admin' }}</p>
                <p class="profile-email">{{ auth()->check() ? auth()->user()->email : 'admin@magma.com' }}</p>
            </div>
        </div>

        <div class="profile-details">
            <div class="detail-section">
                <h3>Personal Information</h3>
                <div class="detail-grid">
                    <div class="detail-item">
                        <label>Full Name</label>
                        <p>{{ auth()->check() ? auth()->user()->name : 'Admin TVET' }}</p>
                    </div>
                    <div class="detail-item">
                        <label>Email</label>
                        <p>{{ auth()->check() ? auth()->user()->email : 'admin@magma.com' }}</p>
                    </div>
                    <div class="detail-item">
                        <label>Phone Number</label>
                        <p>{{ auth()->check() ? (auth()->user()->phone_number ?? 'Not provided') : 'Not provided' }}</p>
                    </div>
                    <div class="detail-item">
                        <label>Role</label>
                        <p>{{ auth()->check() ? ucfirst(auth()->user()->role) : 'Admin' }}</p>
                    </div>
                </div>
            </div>

            <div class="detail-section">
                <h3>Account Settings</h3>
                <div class="detail-grid">
                    <div class="detail-item">
                        <label>Account Status</label>
                        <p class="status-active">Active</p>
                    </div>
                    <div class="detail-item">
                        <label>Registration Date</label>
                        <p>{{ auth()->check() ? auth()->user()->created_at->format('d M Y') : 'Not available' }}</p>
                    </div>
                </div>
            </div>

            <div class="profile-actions">
                <a href="{{ route('profile.edit') }}" class="btn-primary" style="text-decoration: none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    Edit Profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-secondary logout-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h3a2 2 0 012 2v7a2 2 0 01-2 2H9a2 2 0 01-2-2V5a2 2 0 012-2h3a2 2 0 012 2v7a2 2 0 01-2 2z"/>
                            <path d="M16 17l-4-4m0 0l4-4m-4 4l4-4"/>
                        </svg>
                        Logout
                    </button>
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

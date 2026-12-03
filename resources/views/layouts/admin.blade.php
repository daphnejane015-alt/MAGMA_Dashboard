<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MAGMA Dashboard - Digital Workspace')</title>
    <script>
        (function () {
            document.documentElement.removeAttribute('data-theme');
            localStorage.removeItem('magma_theme');
        })();
    </script>
    @vite(['resources/css/dashboard.css', 'resources/js/dashboard.js'])
    @stack('styles')
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <img src="{{ asset('images/magma-logo.jpg') }}" alt="MAGMA Logo" class="logo-img">
                    <div class="logo-text">
                        <h1>MAGMA</h1>
                        <span class="tagline">Digital Workspace</span>
                    </div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <ul class="nav-list">
                    <!-- Main Menu Section -->
                    <li class="nav-section">
                        <div class="nav-section-title">Main Menu</div>
                    </li>
                    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="7" height="7"/>
                                <rect x="14" y="3" width="7" height="7"/>
                                <rect x="14" y="14" width="7" height="7"/>
                                <rect x="3" y="14" width="7" height="7"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('admin.form') ? 'active' : '' }}">
                        <a href="{{ route('admin.form') }}" class="nav-link">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Registration Form</span>
                        </a>
                    </li>

                    <!-- Management Section -->
                    <li class="nav-section">
                        <div class="nav-section-title">Management</div>
                    </li>
                    <li class="nav-item has-hover-dropdown {{ request()->routeIs('admin.registrations.*') || request()->routeIs('admin.billing.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.registrations.index') }}" class="nav-link">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M23 21v-2a4 4 0 00-3-3.87"/>
                                <path d="M16 3.13a4 4 0 010 7.75"/>
                            </svg>
                            <span>Trainee Management</span>
                        </a>
                        <ul class="hover-sub-nav">
                            <li class="hover-sub-nav-item {{ request()->routeIs('admin.billing.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.billing.index') }}" class="hover-sub-nav-link">
                                    <svg class="hover-sub-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                                        <line x1="2" y1="10" x2="22" y2="10"/>
                                    </svg>
                                    <span>Bill Management</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @if(auth()->check() && auth()->user()->role === 'admin')
                    <li class="nav-item {{ request()->routeIs('admin.staff') ? 'active' : '' }}">
                        <a href="{{ route('admin.staff') }}" class="nav-link">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                                <circle cx="8.5" cy="7" r="4"/>
                                <line x1="20" y1="8" x2="20" y2="14"/>
                                <line x1="23" y1="11" x2="17" y2="11"/>
                            </svg>
                            <span>Staff Management</span>
                        </a>
                    </li>
                    @endif
                    <li class="nav-item {{ request()->routeIs('admin.analytics') ? 'active' : '' }}">
                        <a href="{{ route('admin.analytics') }}" class="nav-link">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <span>Reports</span>
                        </a>
                    </li>

                    <!-- System Setting Section -->
                    <li class="nav-section">
                        <div class="nav-section-title">System Setting</div>
                    </li>
                    <li class="nav-item {{ request()->routeIs('profile') ? 'active' : '' }}">
                        <a href="{{ route('profile') }}" class="nav-link">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>My Profile</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation Bar -->
            <header class="top-navbar">
                <div class="navbar-left">
                    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle Sidebar">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="page-title">@yield('header_title', 'Dashboard')</h1>
                </div>
                <div class="navbar-right">
                    <div class="profile-dropdown">
                        <button class="profile-btn" id="profileBtn">
                            <svg class="profile-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <span class="profile-name">{{ auth()->check() ? auth()->user()->name : 'Admin TVET' }}</span>
                            <svg class="dropdown-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="dropdown-menu" id="profileDropdown">
                            <a href="{{ route('profile') }}" class="dropdown-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Profile
                            </a>
                            @auth
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item logout">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h3a2 2 0 012 2v7a2 2 0 01-2 2H9a2 2 0 01-2-2V5a2 2 0 012-2h3a2 2 0 012 2v7a2 2 0 01-2 2z"/>
                                            <path d="M16 17l-4-4m0 0l4-4m-4 4l4-4"/>
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="dropdown-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4m-4 0l-3 3m0 0l3 3m0 0l-3-3m3 3V12m3-3h3"/>
                                    </svg>
                                    Login
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </header>

            <!-- Breadcrumbs -->
            <div class="breadcrumbs">
                @yield('breadcrumbs')
            </div>

            <div class="content-container">
                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>


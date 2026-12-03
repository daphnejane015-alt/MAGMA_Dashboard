<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Restricted - MAGMA Digital Workspace</title>
    <script>
        (function () {
            document.documentElement.removeAttribute('data-theme');
            localStorage.removeItem('magma_theme');
        })();
    </script>
    @vite(['resources/css/dashboard.css', 'resources/js/dashboard.js'])
</head>
<body>
    <div class="login-container">
        <div class="login-card" style="max-width: 440px; text-align: center;">
            <div class="login-header">
                <div class="login-logo">
                    <img src="{{ asset('images/magma-logo.jpg') }}" alt="MAGMA Logo" class="logo-img">
                    <h1>MAGMA</h1>
                    <span class="tagline">Digital Workspace</span>
                </div>
            </div>
            <div class="login-body">
                <div style="width: 56px; height: 56px; border-radius: 50%; background: rgba(220, 38, 38, 0.12); color: #dc2626; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0110 0v4"/>
                    </svg>
                </div>
                <h2 style="margin-bottom: 0.5rem;">Access Restricted</h2>
                <p class="login-subtitle" style="margin-bottom: 1.75rem;">
                    {{ isset($exception) && $exception->getMessage() ? $exception->getMessage() : 'Your role does not have access to this page.' }}
                </p>
                <a href="{{ auth()->check() && in_array(auth()->user()->role, ['admin', 'leader']) ? route('admin.dashboard') : (auth()->check() ? route('home') : route('login')) }}"
                   class="btn-login" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</body>
</html>

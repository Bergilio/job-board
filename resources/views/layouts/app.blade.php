<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta property="og:title" content="UniCareers" />
        <meta property="og:type" content="Job Search" />

        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
        <link rel="stylesheet" href="{{ asset('css/custom-components.css') }}">

        @stack('styles')

        <script src="{{ asset('js/app.js') }}" defer></script>
         @stack('scripts')
    </head>

    <body class="d-flex flex-column min-vh-100 bg-light">
        <header class="p-3 bg-light border-bottom">
            <div class="d-flex justify-content-between align-items-center container">

                <a href="{{ route('home') }}" class="text-primary text-decoration-none fs-3 fw-bold">
                    UniCareers
                </a>
                <nav class="d-flex gap-3">
                    <a href="{{ route('features') }}" class="text-decoration-none text-secondary fw-5">Features</a>
                    <a href="{{ route('about') }}" class="text-decoration-none text-secondary fw-5">About</a>
                    <a href="{{ route('faq') }}" class="text-decoration-none text-secondary fw-5">FAQ</a>
                    <a href="{{ route('contact') }}" class="text-decoration-none text-secondary fw-5">Contact</a>
                </nav>

                @auth
                    <div class="d-flex align-items-center">

                        {{-- 1. Admin Panel Link (If Admin) --}}
                        @if (Auth::user()->role === 'Administrator')
                            <a href="{{ route('admin.users.index') }}" class="me-3 text-secondary text-decoration-none" title="Admin Panel" style="cursor: pointer;">
                                <i class="bi bi-people-fill"></i>
                            </a>
                        @endif

                        {{-- 2. Saved Jobs Link --}}
                        @if(auth()->user()->role === 'JobSeeker')
                            <a href="{{ route('saved-jobs.index') }}" class="text-secondary text-decoration-none me-3" title="Saved Jobs">
                                <i class="bi bi-bookmark"></i> Saved Jobs
                            </a>
                        @endif

                        {{-- 3. Notification Bell --}}
                        <a class="position-relative me-3 text-secondary" href="{{ route('notifications.index') }}" title="Notifications">
                            <i class="bi bi-bell fs-5"></i>
                            {{-- Red Badge --}}
                            <span id="notification-badge"
                                  class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                  style="display: none; font-size: 0.6rem;">
                                0
                            </span>
                        </a>

                        {{-- 4. Profile Link --}}
                        <a href="{{ route('profile.show', Auth::id()) }}" class="me-3 text-secondary text-decoration-none fw-bold">
                            {{ Auth::user()->name }}
                        </a>

                        {{-- 5. Logout --}}
                        <a class="btn-outline-danger btn-sm" href="{{ url('/logout') }}">Logout</a>
                    </div>
                @endauth

                @guest
                    <div class="d-flex align-items-center">
                        <a class="btn-outline-primary btn-sm me-2" href="{{ route('login') }}">Login</a>
                    </div>
                @endguest
            </div>
        </header>

        <main class="flex-grow-1">
            {{-- Optional: Global Flash Messages --}}
            <div class="container mt-3">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>

            <div class="container">
                @yield('content')
            </div>
        </main>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

        @stack('scripts')

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const badge = document.getElementById('notification-badge');

                if (badge) {
                    fetch('{{ route("notifications.count") }}')
                        .then(response => {
                            if (!response.ok) throw new Error("Network response was not ok");
                            return response.json();
                        })
                        .then(data => {
                            if (data.count > 0) {
                                badge.innerText = data.count > 99 ? '99+' : data.count;
                                badge.style.display = 'inline-block';
                            } else {
                                badge.style.display = 'none';
                            }
                        })
                        .catch(error => console.error('Error fetching notifications:', error));
                }
            });
        </script>
    </body>
</html>
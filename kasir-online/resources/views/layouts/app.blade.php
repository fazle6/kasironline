<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kasir Online - @yield('title')</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light shadow-sm" style="background: linear-gradient(135deg, #6f4e37 0%, #8b6f47 100%); border-bottom: 2px solid #f0e6dc;">
        <style>
            .navbar, .navbar a, .navbar span, .navbar-brand, .navbar-text, .nav-link {
                color: white !important;
            }
            .navbar-brand {
                color: white !important;
                font-weight: 700;
                font-size: 1.4rem;
                letter-spacing: 1px;
            }
            .nav-link {
                color: white !important;
                font-weight: 500;
                transition: all 0.3s ease;
            }
            .nav-link:hover {
                color: #fff5e8 !important;
                opacity: 0.9;
            }
            .navbar-toggler {
                border-color: rgba(255,255,255,0.5) !important;
            }
            .navbar-toggler-icon {
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%23ffffff' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
            }
            .navbar-brand::before {
                content: "☕ ";
                margin-right: 0.5rem;
            }
        </style>
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ auth()->check() ? route('dashboard') : '/' }}">FazzCoffee</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto d-flex align-items-center gap-2">
                    @auth
                        <div class="nav-item d-flex align-items-center px-3 py-2 rounded-3" style="background: rgba(255,255,255,0.15); backdrop-filter: blur(10px);">
                            <i class="fas fa-user-circle me-2" style="font-size: 1.3rem; color: white;"></i>
                            <span class="navbar-text fw-600" style="color: white;">
                                {{ auth()->user()->name }}
                            </span>
                        </div>
                        <div class="nav-item">
                            <a class="nav-link fw-600 btn btn-sm rounded-3 px-4 py-2" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                               style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); color: white; transition: all 0.3s ease;">
                                <i class="fas fa-sign-out-alt me-1"></i>Logout
                            </a>
                        </div>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    @else
                        @if(!Route::is('login') && !Route::is('register'))
                        <div class="d-flex align-items-center gap-2">
                            <a class="nav-link fw-600 btn btn-sm rounded-3 px-4 py-2" href="{{ route('login') }}" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); color: white;">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                            <a class="nav-link fw-600 btn btn-sm rounded-3 px-4 py-2" href="{{ route('register') }}" style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25); color: white;">
                                <i class="fas fa-user-plus me-1"></i>Register
                            </a>
                        </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Blog App')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            /* Refined soft color palette */
            --primary-soft: #A3CEF1;
            /* Sky Blue - primary accents */
            --secondary-soft: #E6DAF8;
            /* Lavender - secondary elements */
            --accent-soft: #FDE2E2;
            /* Peach - highlights */
            --background-soft: #F5F5F5;
            /* Soft Gray - backgrounds (using the color from your original specification) */
            --text-dark: #2C3E50;
            /* Dark Blue - headings */
            --text-muted: #7B8A8B;
            /* Muted text */
        }

        body {
            background-color: var(--background-soft);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
        }

        .navbar {
            background: linear-gradient(135deg, #3B4CCA 0%, #2C3E50 100%);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
        }

        .bg-primary-soft {
            background-color: var(--primary-soft) !important;
        }

        .bg-secondary-soft {
            background-color: var(--secondary-soft) !important;
        }

        .bg-accent-soft {
            background-color: var(--accent-soft) !important;
        }

        .text-dark-soft {
            color: var(--text-dark) !important;
        }

        .btn-custom {
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn-custom::after {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .btn-custom:hover::after {
            left: 100%;
        }

        .btn-primary-soft {
            background: linear-gradient(135deg, #3B4CCA 0%, #2C3E50 100%);
            color: white;
        }

        .btn-primary-soft:hover {
            background: linear-gradient(135deg, #2C3E50 0%, #3B4CCA 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-outline-primary-soft {
            border-color: var(--primary-soft);
            color: var(--text-dark);
        }

        .btn-outline-primary-soft:hover {
            background: linear-gradient(135deg, var(--primary-soft) 0%, #A3CEF1 100%);
            color: var(--text-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .card {
            border-radius: 16px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: none;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            background-color: white;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .sidebar {
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .footer-soft {
            background: linear-gradient(135deg, #3B4CCA 0%, #2C3E50 100%);
        }

        .category-btn {
            margin-bottom: 0.75rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .category-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .post-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .post-card:hover {
            transform: translateY(-5px);
        }

        .main-content {
            min-height: calc(100vh - 150px);
        }

        .badge-primary-soft {
            background-color: var(--primary-soft);
            color: var(--text-dark);
        }

        .pagination .page-link {
            border-radius: 50px !important;
            margin: 0 3px;
            border: none;
            color: var(--text-dark);
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #3B4CCA 0%, #2C3E50 100%);
            border-color: #3B4CCA;
        }

        .form-control {
            border-radius: 12px;
            padding: 10px 15px;
        }

        .form-control:focus {
            border-color: var(--primary-soft);
            box-shadow: 0 0 0 0.25rem rgba(163, 206, 241, 0.25);
        }

        /* Ensure consistent background across all pages */
        .container {
            background-color: transparent;
        }

        /* Main content area with consistent background */
        .main-wrapper {
            background-color: var(--background-soft);
            min-height: calc(100vh - 150px);
            padding: 20px 0;
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-blog me-2"></i>{{ __('app.blog_title') }}
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">{{ __('nav.home') }}</a>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    <!-- Language Switcher -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-globe me-1"></i>{{ __('nav.language') }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('language.switch', 'en') }}">English</a></li>
                            <li><a class="dropdown-item" href="{{ route('language.switch', 'ar') }}">العربية</a></li>
                        </ul>
                    </li>

                    @auth
                    @if(auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-1"></i>{{ __('nav.admin') }}
                        </a>
                    </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i>{{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-1"></i>{{ __('nav.logout') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">{{ __('nav.login') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">{{ __('nav.register') }}</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-wrapper">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-soft text-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>{{ __('app.blog_title') }}</h5>
                    <p>{{ __('app.blog_description') }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; {{ date('Y') }} {{ __('app.blog_title') }}. {{ __('app.all_rights_reserved') }}</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>

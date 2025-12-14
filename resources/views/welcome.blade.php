<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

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
            --background-soft: #F8F9FA;
            /* Soft Gray - backgrounds */
            --text-dark: #2C3E50;
            /* Dark Blue - headings */
            --text-muted: #7B8A8B;
            /* Muted text */
            --success-soft: #D4EDDA;
            /* Soft green */
            --warning-soft: #FFF3CD;
            /* Soft yellow */
            --border-soft: #E9ECEF;
            /* Soft borders */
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

        .hero-section {
            background: linear-gradient(135deg, var(--primary-soft) 0%, var(--secondary-soft) 100%);
            min-height: 70vh;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0) 70%);
            transform: rotate(30deg);
        }

        .feature-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border-radius: 16px;
            overflow: hidden;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            height: 100%;
            background: white;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .btn-custom {
            border-radius: 50px;
            padding: 10px 25px;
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

        .btn-secondary-soft {
            background: linear-gradient(135deg, var(--primary-soft) 0%, var(--secondary-soft) 100%);
            color: var(--text-dark);
        }

        .btn-secondary-soft:hover {
            background: linear-gradient(135deg, var(--secondary-soft) 0%, var(--primary-soft) 100%);
            color: var(--text-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-accent-soft {
            background: linear-gradient(135deg, var(--accent-soft) 0%, #FADBD8 100%);
            color: var(--text-dark);
        }

        .btn-accent-soft:hover {
            background: linear-gradient(135deg, #FADBD8 0%, var(--accent-soft) 100%);
            color: var(--text-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .text-dark-soft {
            color: var(--text-dark) !important;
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

        .text-gradient {
            background: linear-gradient(135deg, #3B4CCA 0%, #2C3E50 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .card-step {
            border-radius: 16px;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        .card-step:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .step-number {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 700;
            font-size: 1.5rem;
            margin: 0 auto 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .footer-soft {
            background: linear-gradient(135deg, #3B4CCA 0%, #2C3E50 100%);
        }

        .list-group-item {
            border: none;
            padding: 2rem 0;
            transition: all 0.3s ease;
        }

        .list-group-item:hover {
            background-color: rgba(163, 206, 241, 0.1);
            border-radius: 10px;
        }

        .icon-circle {
            width: 90px;
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .feature-card:hover .icon-circle {
            transform: scale(1.1);
        }

        .navbar-brand,
        .nav-link {
            font-weight: 600;
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
            font-weight: 700;
        }

        .display-4,
        .display-5 {
            font-weight: 800;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-blog me-2"></i>{{ config('app.name', 'Laravel') }}
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                @if (Route::has('login'))
                <ul class="navbar-nav ms-auto">
                    @auth
                    <li class="nav-item">
                        <a href="{{ url('/dashboard') }}" class="nav-link">
                            {{ __('Dashboard') }}
                        </a>
                    </li>
                    @else
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="nav-link">
                            {{ __('Log in') }}
                        </a>
                    </li>

                    @if (Route::has('register'))
                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="nav-link">
                            {{ __('Register') }}
                        </a>
                    </li>
                    @endif
                    @endauth
                </ul>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section d-flex align-items-center position-relative">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h1 class="display-4 fw-bold text-dark-soft mb-4">Welcome to {{ config('app.name', 'Laravel') }}</h1>
                    <p class="lead mb-4">A modern blogging platform built with Laravel. Share your thoughts, connect with readers, and build your online presence with an elegant and intuitive interface.</p>
                    <div class="d-grid d-md-flex gap-3">
                        @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-custom btn-primary-soft btn-lg px-4 py-3">
                            <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                        </a>
                        @else
                        <a href="{{ route('login') }}" class="btn btn-custom btn-primary-soft btn-lg px-4 py-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Log in
                        </a>
                        @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-custom btn-accent-soft btn-lg px-4 py-3">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </a>
                        @endif
                        @endauth
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="card-body p-5 text-center">
                            <i class="fas fa-blog text-dark-soft mb-4" style="font-size: 5rem;"></i>
                            <h3 class="text-dark-soft mb-3">Start Your Blogging Journey</h3>
                            <p class="text-muted">Create, share, and engage with a community of like-minded individuals through our elegant platform.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold text-dark-soft mb-3">Powerful Features</h2>
                <p class="lead text-muted">Everything you need to create and manage your blog effectively with an elegant interface</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card feature-card h-100 border-0">
                    <div class="card-body p-4 text-center">
                        <div class="icon-circle bg-primary-soft">
                            <i class="fas fa-edit text-dark-soft" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="text-dark-soft mb-3">Easy Content Creation</h4>
                        <p class="text-muted">Create beautiful blog posts with our intuitive editor and rich formatting options.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card feature-card h-100 border-0">
                    <div class="card-body p-4 text-center">
                        <div class="icon-circle bg-secondary-soft">
                            <i class="fas fa-users text-dark-soft" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="text-dark-soft mb-3">Community Engagement</h4>
                        <p class="text-muted">Connect with readers through comments and build a loyal audience.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card feature-card h-100 border-0">
                    <div class="card-body p-4 text-center">
                        <div class="icon-circle bg-accent-soft">
                            <i class="fas fa-mobile-alt text-dark-soft" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="text-dark-soft mb-3">Fully Responsive</h4>
                        <p class="text-muted">Your blog looks great on any device, from desktops to smartphones.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Getting Started Section -->
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold text-dark-soft mb-3">Let's Get Started</h2>
                <p class="lead text-muted">Laravel has an incredibly rich ecosystem. We suggest starting with the following.</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-5">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item border-0 px-0 py-4">
                                <div class="d-flex flex-column flex-md-row align-items-center text-center text-md-start">
                                    <div class="me-4 mb-4 mb-md-0">
                                        <div class="step-number bg-primary-soft text-dark-soft">1</div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="text-dark-soft mb-2">Read the Documentation</h5>
                                        <p class="text-muted mb-3">Learn about Laravel's features and capabilities through comprehensive documentation.</p>
                                        <a href="https://laravel.com/docs" target="_blank" class="btn btn-custom btn-primary-soft">
                                            <i class="fas fa-book me-2"></i>Documentation
                                        </a>
                                    </div>
                                </div>
                            </li>

                            <li class="list-group-item border-0 px-0 py-4">
                                <div class="d-flex flex-column flex-md-row align-items-center text-center text-md-start">
                                    <div class="me-4 mb-4 mb-md-0">
                                        <div class="step-number bg-secondary-soft text-dark-soft">2</div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="text-dark-soft mb-2">Watch Video Tutorials</h5>
                                        <p class="text-muted mb-3">Enhance your skills with video tutorials from Laracasts.</p>
                                        <a href="https://laracasts.com" target="_blank" class="btn btn-custom btn-secondary-soft">
                                            <i class="fas fa-play-circle me-2"></i>Laracasts
                                        </a>
                                    </div>
                                </div>
                            </li>

                            <li class="list-group-item border-0 px-0 py-4">
                                <div class="d-flex flex-column flex-md-row align-items-center text-center text-md-start">
                                    <div class="me-4 mb-4 mb-md-0">
                                        <div class="step-number bg-accent-soft text-dark-soft">3</div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="text-dark-soft mb-2">Deploy Your Application</h5>
                                        <p class="text-muted mb-3">Launch your application with Laravel Forge or other deployment services.</p>
                                        <a href="https://forge.laravel.com" target="_blank" class="btn btn-custom btn-accent-soft">
                                            <i class="fas fa-rocket me-2"></i>Deploy Now
                                        </a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-soft text-light py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>{{ config('app.name', 'Laravel') }}</h5>
                    <p>A modern blogging platform built with Laravel.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

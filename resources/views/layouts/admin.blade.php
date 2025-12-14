<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel') - Blog App</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            /* Green color palette for admin panel */
            --primary-green: #4CAF50;
            /* Main green */
            --dark-green: #388E3C;
            /* Darker green */
            --light-green: #C8E6C9;
            /* Light green */
            --accent-green: #81C784;
            /* Accent green */
            --background-green: #F1F8E9;
            /* Soft green background */
            --text-dark: #2E7D32;
            /* Dark green text */
            --text-muted: #689F38;
            /* Muted green text */
        }

        body {
            background-color: var(--background-green);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
            padding-top: 56px;
            /* Height of navbar */
            margin-left: 80px;
            /* Width of sidebar */
        }

        .navbar {
            background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            height: 56px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.2rem;
        }

        .sidebar {
            background-color: white;
            border-right: 1px solid rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 56px;
            left: 0;
            bottom: 0;
            width: 80px;
            overflow-y: auto;
            padding: 1rem 0;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05);
            z-index: 900;
        }

        .sidebar .nav-link {
            color: var(--text-dark);
            margin: 0.25rem 0.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            padding: 0.75rem 0.5rem;
            text-align: center;
            font-size: 0.8rem;
        }

        .sidebar .nav-link:hover {
            background-color: var(--light-green);
            color: var(--dark-green);
            transform: translateX(3px);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .sidebar .nav-link i {
            display: block;
            font-size: 1.3rem;
            margin-bottom: 0.3rem;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            border: none;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-custom {
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary-green {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
        }

        .btn-primary-green:hover {
            background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
        }

        .btn-outline-green {
            border-color: var(--primary-green);
            color: var(--text-dark);
        }

        .btn-outline-green:hover {
            background: linear-gradient(135deg, var(--light-green) 0%, var(--accent-green) 100%);
            color: var(--dark-green);
            transform: translateY(-1px);
        }

        .text-dark-green {
            color: var(--text-dark) !important;
        }

        .bg-primary-green {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%) !important;
            color: white !important;
        }

        .table th {
            background-color: var(--light-green);
            font-weight: 600;
        }

        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #ddd;
        }

        .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.25rem rgba(76, 175, 80, 0.25);
        }

        /* Main content area */
        .main-wrapper {
            background-color: var(--background-green);
            min-height: calc(100vh - 100px);
            padding: 20px;
            width: calc(100% - 80px);
        }

        /* Content area */
        .content-area {
            padding: 20px;
        }

        /* Page title */
        .page-title {
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light-green);
        }

        /* Adjustments for smaller screens */
        @media (max-width: 768px) {
            body {
                margin-left: 0;
                padding-top: 112px;
            }

            .sidebar {
                width: 100%;
                height: 56px;
                top: 56px;
                bottom: auto;
                border-right: none;
                border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            }

            .sidebar .nav {
                flex-direction: row;
                justify-content: space-around;
            }

            .sidebar .nav-link {
                margin: 0;
                padding: 0.7rem;
                border-radius: 0;
            }

            .main-wrapper {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-tachometer-alt me-2"></i>{{ __('admin.admin_panel') }}
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}" target="_blank">
                            <i class="fas fa-external-link-alt me-1"></i>{{ __('admin.view_site') }}
                        </a>
                    </li>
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
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col sidebar d-md-block">
                <div class="p-0">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-home"></i>
                                <span>{{ __('admin.dashboard') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}"
                                href="{{ route('admin.posts.index') }}">
                                <i class="fas fa-file-alt"></i>
                                <span>{{ __('admin.posts') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                                href="{{ route('admin.categories.index') }}">
                                <i class="fas fa-tags"></i>
                                <span>{{ __('admin.categories') }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="main-wrapper">
                <div class="content-area">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2 text-dark-green page-title">@yield('page-title', 'Dashboard')</h1>
                        @yield('page-actions')
                    </div>

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>

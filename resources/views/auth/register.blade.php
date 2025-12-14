@extends('layouts.app')

@section('title', __('auth.register'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary-soft text-dark-soft text-center">
                <h4 class="mb-0">{{ __('auth.register') }}</h4>
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">{{ __('auth.name') }}</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                            id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('auth.email') }}</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                            id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('auth.password') }}</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            id="password" name="password" required>
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">{{ __('auth.confirm_password') }}</label>
                        <input type="password" class="form-control"
                            id="password_confirmation" name="password_confirmation" required>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-custom btn-primary-soft btn-lg">
                            {{ __('auth.register') }}
                        </button>
                    </div>
                </form>

                <hr>

                <!-- Social Register Buttons -->
                <div class="text-center mb-3">
                    <p>{{ __('auth.or_register_with') }}</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('auth.redirect', 'google') }}" class="btn btn-danger rounded-pill">
                            <i class="fab fa-google me-2"></i>{{ __('auth.register_with_google') }}
                        </a>
                        <a href="{{ route('auth.redirect', 'github') }}" class="btn btn-dark rounded-pill">
                            <i class="fab fa-github me-2"></i>{{ __('auth.register_with_github') }}
                        </a>
                    </div>
                </div>

                <hr>

                <div class="text-center">
                    <p>{{ __('auth.already_have_account') }}
                        <a href="{{ route('login') }}" class="text-decoration-none text-primary fw-bold">{{ __('auth.login_here') }}</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<style>
    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
        background: #ffffff !important;
    }
    
    body {
        background-attachment: fixed;
    }
    
    .login-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
    }
</style>

<div class="login-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-6 col-sm-8">
                <!-- Logo & Title -->
                <div class="text-center mb-5">
                    <div class="mb-4">
                        <i class="fas fa-mug-hot" style="font-size: 4rem; color: #6f4e37;"></i>
                    </div>
                    <h1 class="fw-bold mb-2" style="font-size: 2.5rem; color: #6f4e37;">FazzCoffee</h1>
                    <p class="mb-0" style="font-size: 1rem; letter-spacing: 1px; color: #8b6f47;">Sistem Kasir Kedai Kopi Terpercaya</p>
                </div>

                <!-- Login Card -->
                <div class="card border-0 shadow-lg rounded-4" style="background: #ffffff; border: 1px solid #e9ecef;">
                    <div class="card-body p-5">
                        <h4 class="card-title fw-bold mb-4 text-center" style="color: #6f4e37;">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </h4>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Email Input -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold" style="color: #6f4e37;">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </label>
                                <input 
                                    id="email" 
                                    type="email" 
                                    class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                    name="email" 
                                    value="{{ old('email') }}" 
                                    required 
                                    autocomplete="email" 
                                    autofocus
                                    placeholder="Masukkan email anda"
                                    style="border: 2px solid #e8d5c4; border-radius: 0.75rem;">

                                @error('email')
                                    <div class="invalid-feedback d-block mt-2">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Password Input -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold" style="color: #6f4e37;">
                                    <i class="fas fa-lock me-2"></i>Password
                                </label>
                                <input 
                                    id="password" 
                                    type="password" 
                                    class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                    name="password" 
                                    required 
                                    autocomplete="current-password"
                                    placeholder="Masukkan password anda"
                                    style="border: 2px solid #e8d5c4; border-radius: 0.75rem;">

                                @error('password')
                                    <div class="invalid-feedback d-block mt-2">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Remember Me -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input 
                                        class="form-check-input" 
                                        type="checkbox" 
                                        name="remember" 
                                        id="remember" 
                                        {{ old('remember') ? 'checked' : '' }}
                                        style="width: 1.25rem; height: 1.25rem; accent-color: #8b6f47;">

                                    <label class="form-check-label ms-2" for="remember" style="color: #6f4e37;">
                                        Ingat saya
                                    </label>
                                </div>
                            </div>

                            <!-- Login Button -->
                            <button 
                                type="submit" 
                                class="btn btn-lg w-100 fw-bold rounded-3 mb-3 shadow-sm"
                                style="background: linear-gradient(135deg, #8b6f47 0%, #6f4e37 100%); color: #ffffff; border: none; transition: all 0.2s ease;">
                                <i class="fas fa-coffee me-2"></i>LOGIN
                            </button>

                            <!-- Link Register -->
                            <div class="text-center mb-4">
                                <p class="mb-0" style="color: #6f4e37; font-size: 0.95rem;">
                                    Belum punya akun? 
                                    <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color: #8b6f47;">
                                        Register Disini
                                    </a>
                                </p>
                            </div>

                            <!-- Forgot Password -->
                            @if (Route::has('password.request'))
                                <div class="text-center">
                                    <a href="{{ route('password.request') }}" class="text-decoration-none fw-bold" style="color: #8b6f47;">
                                        <i class="fas fa-question-circle me-1"></i>Lupa Password?
                                    </a>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>

                <!-- Footer Info -->
                <div class="text-center mt-5">
                    <p class="text-muted">
                        <i class="fas fa-shield-alt me-1"></i>Login aman dengan enkripsi
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    * {
        margin: 0;
        padding: 0;
    }
    
    html, body {
        height: 100%;
        width: 100%;
        margin: 0;
        padding: 0;
        background: #ffffff !important;
        overflow-x: hidden;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .login-wrapper {
        min-height: 100vh;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
    }
    
    .form-control:focus {
        border-color: #8b6f47 !important;
        box-shadow: 0 0 0 0.2rem rgba(139, 111, 71, 0.18) !important;
    }
    
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(139, 111, 71, 0.25) !important;
    }
</style>
@endpush
@endsection

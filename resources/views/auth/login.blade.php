@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6 card shadow-sm p-5">
        <h3 class="text-center mb-4">Login</h3>
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input 
                    id="email" 
                    name="email" 
                    type="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus 
                >
                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input 
                    id="password" 
                    name="password" 
                    type="password" 
                    class="form-control @error('password') is-invalid @enderror" 
                    required 
                >
            </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>

                        <div class="text-center">
                            <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot your password?</a>
                        </div>
                    </form>

        <hr>

        <p class="text-center mb-0">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-decoration-none fw-bold">Register here</a>
        </p>
    </div>
</div>
@endsection

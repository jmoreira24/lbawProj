@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <h2>Forgot Password</h2>
    <p>Enter your email address and we'll send you a password reset link.</p>

    <label for="email">E-mail</label>
    <input
        id="email"
        name="email"
        type="email"
        value="{{ old('email') }}"
        required
        autofocus
        inputmode="email"
        autocomplete="email"
    >
    @error('email')
        <span id="email-error" class="error" role="alert">
            {{ $message }}
        </span>
    @enderror

    <button type="submit">Send Password Reset Link</button>
    <a class="button button-outline" href="{{ route('login') }}">Back to Login</a>

    @if (session('status'))
        <p class="success" role="status">{{ session('status') }}</p>
    @endif
</form>
@endsection

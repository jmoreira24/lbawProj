@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<form method="POST" action="{{ route('password.update') }}">
    @csrf

    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email }}">

    <h2>Reset Password</h2>

    <label for="email">E-mail</label>
    <input
        id="email"
        type="email"
        value="{{ $email }}"
        disabled
        readonly
    >

    <label for="password">New Password</label>
    <input
        id="password"
        name="password"
        type="password"
        required
        autocomplete="new-password"
    >
    @error('password')
        <span id="password-error" class="error" role="alert">
            {{ $message }}
        </span>
    @enderror

    <label for="password_confirmation">Confirm New Password</label>
    <input
        id="password_confirmation"
        name="password_confirmation"
        type="password"
        required
        autocomplete="new-password"
    >

    <button type="submit">Reset Password</button>

    @if (session('status'))
        <p class="success" role="status">{{ session('status') }}</p>
    @endif
</form>
@endsection

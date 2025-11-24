@extends('layouts.admin')

@section('title', 'Create Customer')

@section('content')
<div class="container">
    <div class="row">
        <div class="column">
            <h2>Create New Customer</h2>
        </div>
        <div class="column" style="text-align: right;">
            <a href="{{ route('admin.customers.index') }}" class="button button-outline">Back to List</a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.customers.store') }}">
        @csrf

        <div class="row">
            <div class="column">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="column">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="column">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                @error('password')
                    <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="column">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>
        </div>

        <div class="row">
            <div class="column">
                <label for="image_url">Profile Image URL (optional)</label>
                <input type="url" id="image_url" name="image_url" value="{{ old('image_url') }}">
                @error('image_url')
                    <span style="color: red;">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="column">
                <button type="submit" class="button">Create Customer</button>
            </div>
        </div>
    </form>
</div>
@endsection

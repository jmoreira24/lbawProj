@extends('layouts.admin')

@section('title', 'Edit Customer')

@section('content')
<div class="container w-75">
    <h2 class="fw-bold mb-3">Edit Customer</h2>
    <div class="card card-body">
        <form method="POST" action="{{ route('admin.customers.update', $customer->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input 
                    type="text" 
                    class="form-control @error('name') is-invalid @enderror" 
                    id="name" 
                    name="name" 
                    value="{{ old('name', $customer->name) }}" 
                    required
                >
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input 
                    type="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    id="email" 
                    name="email" 
                    value="{{ old('email', $customer->email) }}" 
                    required
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input 
                    type="password" 
                    class="form-control @error('password') is-invalid @enderror" 
                    id="password" 
                    name="password" 
                    required
                >
                @error('password')
                    <div class="invalid-feedback" style="display: block;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input 
                    type="password" 
                    class="form-control @error('password_confirmation') is-invalid @enderror" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    required
                >
                @error('password_confirmation')
                    <div class="invalid-feedback" style="display: block;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="image_url" class="form-label">Profile Image URL (optional)</label>
                <input 
                    type="url" 
                    class="form-control @error('image_url') is-invalid @enderror" 
                    id="image_url" 
                    name="image_url" 
                    value="{{ old('image_url', $customer->image_url) }}"
                >
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">
                Update Customer
            </button>
        </form>
    </div>
</div>
@endsection

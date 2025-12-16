@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container my-4 centered-container">
    <h4 class="fw-bold mb-4 text-center">My Profile</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4 flex-card">
        <div class="card-body d-flex flex-column flex-card-body">
            <div class="row align-items-start flex-grow-1">
                @if($customer->image_url)
                    <div class="col-md-3 text-center">
                        <img src="{{ $customer->image_url }}" alt="Profile" class="img-fluid rounded-circle profile-picture">
                    </div>
                    <div class="col-md-9">
                        <div class="mb-3">
                            <strong class="profile-name">{{ $customer->name }}</strong>
                        </div>
                        <div class="mb-2">
                            <strong>Email:</strong> {{ $customer->email }}
                        </div>
                        <div class="mb-2">
                            <strong>Member Since:</strong> {{ $customer->registration_date->format('d M Y') }}
                        </div>
                    </div>
                @else
                    <div class="col-12">
                        <div class="mb-3">
                            <strong>Name:</strong> {{ $customer->name }}
                        </div>
                        <div class="mb-3">
                            <strong>Email:</strong> {{ $customer->email }}
                        </div>
                        <div class="mb-2">
                            <strong>Member Since:</strong> {{ $customer->registration_date->format('d M Y') }}
                        </div>
                    </div>
                @endif
            </div>
            <div class="d-flex gap-2 justify-content-end mt-4 pt-3 border-top">
                <a href="{{ route('customer.edit', $customer->id) }}" class="btn btn-primary btn-sm">Edit Profile</a>
            </div>
        </div>
    </div>

    <h5 class="fw-bold mb-3 text-center">Account Actions</h5>
    <div class="list-group">
        <a href="{{ route('orders.index') }}" class="list-group-item list-group-item-action">
            <div class="d-flex w-100 justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1">Purchase History</h6>
                    <p class="mb-0 small text-muted">View your orders and order status</p>
                </div>
            </div>
        </a>
        <a href="{{ route('logout') }}" class="list-group-item list-group-item-action">
            <div class="d-flex w-100 justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1">Logout</h6>
                    <p class="mb-0 small text-muted">Sign out from your account</p>
                </div>
            </div>
        </a>
        <form method="POST"
            action="{{ route('customer.delete') }}"
            onsubmit="return confirm('Are you sure you want to permanently delete your account?');"
            class="list-group-item p-0 border-0">
            @csrf
            @method('DELETE')

            <button type="submit"
                    class="list-group-item list-group-item-action text-danger">
                <div class="d-flex w-100 justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Delete Account</h6>
                        <p class="mb-0 small text-muted">
                            Permanently delete your account
                        </p>
                    </div>
                </div>
            </button>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container my-4">
    <div class="row">
        <div class="col-md-8">
            <h4 class="fw-bold mb-4">My Profile</h4>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <strong>Name:</strong>
                        </div>
                        <div class="col-md-9">
                            {{ $customer->name }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <strong>Email:</strong>
                        </div>
                        <div class="col-md-9">
                            {{ $customer->email }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <strong>Member Since:</strong>
                        </div>
                        <div class="col-md-9">
                            {{ $customer->registration_date->format('d M Y') }}
                        </div>
                    </div>

                    @if($customer->image_url)
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <strong>Profile Picture:</strong>
                            </div>
                            <div class="col-md-9">
                                <img src="{{ $customer->image_url }}" alt="Profile" class="img-fluid rounded" style="max-width: 150px;">
                            </div>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-9">
                            <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>

            <h5 class="fw-bold mt-5 mb-3">Account Actions</h5>
            <div class="list-group">
                <a href="{{ route('purchases.index') }}" class="list-group-item list-group-item-action">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1">Purchase History</h6>
                    </div>
                    <p class="mb-1">View your orders and order status</p>
                </a>
                <a href="{{ route('logout') }}" class="list-group-item list-group-item-action">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1">Logout</h6>
                    </div>
                    <p class="mb-1">Sign out from your account</p>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

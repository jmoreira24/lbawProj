@extends('layouts.app')

@section('title', 'About Us - TechFlow')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="display-4 mb-4">About TechFlow</h1>
            <div class="text-center mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-arrow-left me-2"></i>Back to Shop
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

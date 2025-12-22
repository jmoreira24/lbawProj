@extends('layouts.app')

@section('title', 'Contact - TechFlow')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <h1 class="display-4 mb-4 text-center">Contact Us</h1>

            <p class="lead text-center mb-4">
                If you need support or have any questions, feel free to contact the TechFlow team.
            </p>

            <div class="text-center mb-5">
                <p class="mb-2">
                    <strong>Email:</strong>
                    <a href="mailto:support@techflow.com">support@techflow.com</a>
                </p>

                <p class="mb-0">
                    <strong>Phone:</strong> +351 900 000 000
                </p>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-arrow-left me-2"></i>Back to Shop
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

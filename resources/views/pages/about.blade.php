@extends('layouts.app')

@section('title', 'About Us - TechFlow')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <h1 class="display-4 mb-4 text-center">About TechFlow</h1>

            <p class="lead text-center mb-4">
                TechFlow is a project currently being developed by a small team of developers
                with the goal of providing users interested in purchasing electronic devices
                with a secure and intuitive platform.
            </p>

            <p class="text-center mb-5">
                Our objective is to enable users to browse, compare, and purchase products safely,
                ensuring a reliable and transparent online shopping experience. We are committed
                to building a platform that prioritizes usability, security, and trust, allowing
                users to make informed purchasing decisions with confidence.
            </p>

            <div class="text-center mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-arrow-left me-2"></i>Back to Shop
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

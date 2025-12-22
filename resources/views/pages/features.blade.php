@extends('layouts.app')

@section('title', 'Main Features - TechFlow')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <h1 class="display-4 mb-4 text-center">Main Features</h1>

            <p class="lead text-center mb-4">
                TechFlow is a platform designed to provide a secure and intuitive shopping experience
                for users interested in purchasing electronic devices.
            </p>

            <p>
                The system supports product browsing and online transactions through a web-based
                interface accessible to all users. Users can easily explore the available products,
                perform searches using keywords and filters, and navigate the platform efficiently.
            </p>

            <p>
                Basic authentication features such as registration, login, and logout are provided.
                Unauthenticated users can browse and search for products, while authenticated users
                are able to make purchases, submit reviews, receive notifications, and track their orders.
            </p>

            <p>
                All users have access to a shopping cart and a wishlist, allowing them to manage products
                they intend to purchase or save for later. These features enhance the overall shopping
                experience and usability of the platform.
            </p>

            <p>
                The platform is managed by administrators with independent accounts and specific privileges.
                Administrators are responsible for moderating the system, managing products and users,
                and ensuring proper conduct across the platform. Due to their role, administrators
                cannot perform purchases or submit reviews.
            </p>

            <p>
                All functionalities are integrated into a user-friendly interface that prioritizes
                usability, security, and ease of navigation.
            </p>

            <div class="text-center mt-5">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    Back to Shop
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

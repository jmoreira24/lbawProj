<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Admin - ' . config('app.name', 'Laravel'))</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('css/header.css') }}">
        <link rel="stylesheet" href="{{ asset('css/inline-styles.css') }}">
        @stack('styles')

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
        <script src="{{ asset('js/app.js') }}" defer></script>
        @stack('scripts')
    </head>
    <body>
        <main>
            <!-- Same Header as Main App -->
            <header class="d-flex align-items-center justify-content-between p-3 border-bottom">
                <h1><a href="{{ route('admin.customers.index') }}">TechFlow</a></h1>

                <nav class="d-flex align-items-center gap-3">
                    @php
                        $isCustomersPage = request()->routeIs('admin.customers.*') || str_contains(request()->path(), 'admin/customers');
                        $isProductsPage = request()->routeIs('admin.products.*') || str_contains(request()->path(), 'admin/products');
                        $isOrdersPage = request()->routeIs('admin.orders.*') || str_contains(request()->path(), 'admin/orders');
                    @endphp
                    <a href="{{ route('admin.customers.index') }}" 
                       class="btn btn-sm {{ $isCustomersPage ? 'btn-outline-light' : 'btn-link text-white text-decoration-none' }}">
                        Customers
                    </a>
                    <a href="{{ route('admin.products.index') }}" 
                       class="btn btn-sm {{ $isProductsPage ? 'btn-outline-light' : 'btn-link text-white text-decoration-none' }}">
                        Products
                    </a>
                    <a href="{{ route('admin.orders.index') }}" 
                       class="btn btn-sm {{ $isOrdersPage ? 'btn-outline-light' : 'btn-link text-white text-decoration-none' }}">
                        Orders
                    </a>
                </nav>

                <div class="d-flex align-items-center header-actions">
                    @auth('admin')
                        <span class="text-white" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">
                            {{ Auth::guard('admin')->user()->name }}
                        </span>
                        <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-light">Logout</a>
                    @endauth
                </div>
            </header>

            <!-- Admin Navigation Menu -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                <div class="container-fluid">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="adminNavbar">
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('admin.customers.index') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">Customers</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('admin.reviews.index') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">Review Moderation</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <section id="content" class="container py-4">
                @yield('content')
            </section>

            <!-- Review Modal -->
            <div id="reviewModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 8px; width: 90%; max-width: 500px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h5 style="margin: 0;">Review Details</h5>
                        <button onclick="closeReviewModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #666;">×</button>
                    </div>
                    <div id="reviewModalContent" style="max-height: 400px; overflow-y: auto;">
                    </div>
                </div>
            </div>
        </main>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alert = document.querySelector('.alert.alert-success');
            if (!alert) {
                return;
            }

            setTimeout(() => {
                alert.remove();
            }, 2000);
        });
        </script>
    </body>
</html>

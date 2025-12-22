<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Admin - ' . config('app.name', 'Laravel'))</title>

        <!-- Styles: Bootstrap + app CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('css/header.css') }}">
        <link rel="stylesheet" href="{{ asset('css/inline-styles.css') }}">
        @stack('styles')

        <!-- Scripts -->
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

            <!-- Alerts and Content -->
            <section id="content" class="container-fluid py-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </section>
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

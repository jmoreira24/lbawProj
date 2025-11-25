<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <!-- Styles: Bootstrap + app CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('css/header.css') }}">
        <link rel="stylesheet" href="{{ asset('css/inline-styles.css') }}">
        @stack('styles')

        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
        <script src="{{ asset('js/app.js') }}" defer></script>
        <script src="{{ asset('js/cart-badge.js') }}" defer></script>
        @stack('scripts')
    </head>
    <body>
        <main>
            <header class="d-flex align-items-center justify-content-center p-3 border-bottom position-relative">
                <h1 class="m-0 text-center"><a href="{{ route('products.index') }}" class="text-decoration-none text-white">TechFlow</a></h1>

                <div class="d-flex align-items-center gap-3 position-absolute end-0 pe-3">
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.show') }}">My Profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('purchases.index') }}">Purchase History</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('logout') }}">Logout</a></li>
                            </ul>
                        </div>
                    @else
                        <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Login</a>
                        <a class="btn btn-sm btn-outline-light" href="{{ route('register') }}">Register</a>
                    @endauth

                    @php
                        $cartCount = 0;
                        if (\Illuminate\Support\Facades\Auth::check()) {
                            $customerId = \Illuminate\Support\Facades\Auth::id();
                            $cartRow = \Illuminate\Support\Facades\DB::table('shopping_cart')->where('customer_id', $customerId)->first();
                            if ($cartRow) {
                                $cartCount = (int) \Illuminate\Support\Facades\DB::table('shopping_cart_item')->where('shopping_cart_id', $cartRow->id)->sum('quantity');
                            }
                        } else {
                            $sess = session('cart', []);
                            if (is_array($sess)) $cartCount = array_sum($sess);
                        }
                    @endphp

                    <a class="btn btn-outline-light btn-sm" href="{{ route('cart.index') }}">Cart <span id="cart-count-badge" class="badge bg-light text-dark">{{ $cartCount }}</span></a>
                </div>
            </header>

            <section id="content">
                @yield('content')
            </section>
        </main>

        <!-- Global message container for fixed positioning at bottom-right -->
        <div id="global-message-container"></div>
    </body>
</html>
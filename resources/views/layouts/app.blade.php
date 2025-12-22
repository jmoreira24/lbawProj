<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('css/inline-styles.css') }}">
        @stack('styles')

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
        <script src="{{ asset('js/app.js') }}" defer></script>
    </head>
    <body>
        <main>
            <header class="d-flex align-items-center justify-content-between p-3">
                <h1>
                    <a class="text-white text-decoration-none" href="{{ route('products.index') }}">TechFlow</a>
                </h1>

                @if(Route::is('products.index') || Route::is('products.search') || Route::is('products.exact') || Route::is('products.fulltext'))
                    <div class="w-50">
                        <input type="text" id="headerSearchInput" class="form-control rounded-pill" placeholder="Search products..." value="{{ $search ?? '' }}">
                    </div>
                @endif

                <div class="d-flex gap-3">
                    @auth
                        <div class="dropdown«">
                            <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('customer.show', Auth::user()->id) }}">My Profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('wishlist.index') }}">Wishlist</a></li>
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}">Purchase History</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('logout') }}">Logout</a></li>
                            </ul>
                        </div>
                    @else
                        <a class="btn btn-outline-light" href="{{ route('login') }}">Login</a>
                        <a class="btn btn-outline-light" href="{{ route('register') }}">Register</a>
                    @endauth

                    @php
                        $cartCount = 0;
                        if (\Illuminate\Support\Facades\Auth::check()) {
                            $customerId = \Illuminate\Support\Facades\Auth::id();
                            $shoppingCart = \Illuminate\Support\Facades\DB::table('shopping_cart')->where('customer_id', $customerId)->first();
                            if ($shoppingCart) {
                                $cartCount = (int) \Illuminate\Support\Facades\DB::table('shopping_cart_item')->where('shopping_cart_id', $shoppingCart->id)->sum('quantity');
                            }
                        } else {
                            $sessionCart = session('cart', []);
                            $cartCount = array_sum($sessionCart);
                        }
                    @endphp

                    <a class="btn btn-outline-light" href="{{ route('cart.index') }}">
                        Cart <span id="cart-count-badge" class="badge bg-light text-dark">{{ $cartCount }}</span>
                    </a>
                </div>
            </header>

            <section id="content">
                @yield('content')
            </section>
            
            @include('partials.footer')
        </main>

        <div id="global-message-container"></div>
    </body>
</html>

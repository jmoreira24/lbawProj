<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <!-- Styles: Bootstrap + app CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
            <header class="d-flex align-items-center justify-content-between p-3 border-bottom">
                <h1><a href="{{ route('products.index') }}">TechFlow</a></h1>

                <!-- Search Bar -->
                @if(Route::is('products.index') || Route::is('products.search') || Route::is('products.exact') || Route::is('products.fulltext'))
                <div class="header-search-container">
                    <input 
                        type="text" 
                        id="headerSearchInput"
                        class="form-control header-search-input" 
                        placeholder="Search products..."
                        value="{{ $search ?? '' }}"
                        autocomplete="off"
                    >
                </div>
                @endif

                <div class="d-flex align-items-center header-actions">
                    @auth
                        <!-- Notifications Link -->
                        @php
                            $unreadCount = \App\Models\Notification::where('customer_id', Auth::id())
                                ->where('is_read', false)
                                ->count();
                        @endphp
                        <a class="btn btn-outline-light btn-sm position-relative me-2" href="{{ route('notifications.index') }}">
                            <i class="bi bi-bell"></i> Notifications
                            @if($unreadCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </a>

                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('customer.show', Auth::user()->id) }}">My Profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}">Purchase History</a></li>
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
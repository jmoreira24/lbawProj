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
        
        {{-- Pusher for real-time notifications --}}
        @auth
        <script src="https://js.pusher.com/8.2.0/pusher.min.js" defer></script>
        <script src="{{ asset('js/notifications.js') }}" defer></script>
        @endauth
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

                <div class="d-flex gap-3 align-items-center">
                    @auth
                        {{-- Notification Bell --}}
                        @php
                            $unreadCount = \App\Models\Notification::where('customer_id', Auth::id())
                                ->where('is_read', false)
                                ->count();
                        @endphp
                        <div class="dropdown">
                            <button class="btn p-0 border-0 bg-transparent text-white position-relative" type="button" data-bs-toggle="dropdown" id="notificationDropdown" style="font-size: 1.3rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" viewBox="0 0 16 16">
                                    <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2m.995-14.901a1 1 0 1 0-1.99 0A5 5 0 0 0 3 6c0 1.098-.5 6-2 7h14c-1.5-1-2-5.902-2-7 0-2.42-1.72-4.44-4.005-4.901"/>
                                </svg>
                                <span id="notification-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger {{ $unreadCount == 0 ? 'd-none' : '' }}" style="font-size: 0.7rem;">
                                    {{ $unreadCount }}
                                </span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" style="min-width: 300px;" id="notificationList">
                                <li class="dropdown-header d-flex justify-content-between align-items-center">
                                    <span style="font-size: 1.1rem; font-weight: 700;">Notifications</span>
                                    <button class="btn btn-link btn-sm p-0 text-decoration-none" id="markAllReadBtn" title="Mark all as read">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M12.354 4.354a.5.5 0 0 0-.708-.708L5 10.293 1.854 7.146a.5.5 0 1 0-.708.708l3.5 3.5a.5.5 0 0 0 .708 0zm-4.208 7-.896-.897.707-.707.543.543 6.646-6.647a.5.5 0 0 1 .708.708l-7 7a.5.5 0 0 1-.708 0"/>
                                            <path d="m5.354 7.146.896.897-.707.707-.897-.896a.5.5 0 1 1 .708-.708"/>
                                        </svg>
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li class="px-3 py-2 text-muted small text-center" id="notificationEmpty">
                                    Loading...
                                </li>
                                <li><hr class="dropdown-divider notification-footer-divider d-none"></li>
                                <li class="notification-footer d-none">
                                    <a class="dropdown-item text-center small text-primary" href="{{ route('notifications.index') }}">View all notifications</a>
                                </li>
                            </ul>
                        </div>

                        <div class="dropdown">
                            <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('customer.show', Auth::user()->id) }}">Profile</a></li>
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
        @stack('scripts')
    </body>
</html>

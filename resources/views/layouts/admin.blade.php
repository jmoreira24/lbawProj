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
            <header class="d-flex justify-content-between p-3">
                <h1><a class="text-white text-decoration-none" href="{{ route('admin.customers.index') }}">TechFlow</a></h1>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-white">
                        {{ Auth::guard('admin')->user()->name }}
                    </span>
                    <a class="btn btn-outline-light" href="{{ route('logout') }}">Logout</a>
                </div>
            </header>
            <section id="content" class="container py-4">
                @yield('content')
            </section>
        </main>
    </body>
</html>

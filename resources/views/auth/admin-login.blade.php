<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Admin Login - {{ config('app.name', 'Laravel') }}</title>

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/milligram.css') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <body>
        <main>
            <header>
                <h1>Admin Login</h1>
            </header>

            <section id="content">
                <form method="POST" action="{{ route('admin.login') }}">
                    @csrf

                    <label for="email">E-mail</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        inputmode="email"
                        autocomplete="email"
                    >
                    @error('email')
                        <span id="email-error" class="error" role="alert">
                            {{ $message }}
                        </span>
                    @enderror

                    <label for="password">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                    >
                    @error('password')
                        <span id="password-error" class="error" role="alert">
                            {{ $message }}
                        </span>
                    @enderror

                    <label>
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        Remember me
                    </label>

                    <button type="submit">Login as Admin</button>

                    @if (session('status'))
                        <p class="success" role="status">{{ session('status') }}</p>
                    @endif
                </form>
            </section>
        </main>
    </body>
</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Selera Rasa</title>
    <link href="{{ asset('assets-guest/css/bootstrap.min.css') }}" rel="stylesheet">
</head>

<body>
    @include('layouts.partials.guest-navbar')

    <div class="container py-5" style="max-width: 500px;">
        <h2>Login</h2>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ url('/auth') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Email</label>
                <input type="text" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
            <a href="{{ route('google.redirect') }}" class="btn btn-outline-dark w-100 mt-3">
                <img src="https://www.google.com/favicon.ico" width="18" class="me-2" alt="Google">
                Login dengan Google
            </a>
            <p class="mt-3">
                Belum punya akun?
                <a href="{{ route('register') }}">Register di sini</a>
            </p>
            <p>
                <a href="{{ route('password.request') }}">Lupa Password?</a>
            </p>
        </form>
    </div>

    @include('layouts.partials.guest-footer')
</body>

</html>

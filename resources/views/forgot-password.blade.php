<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password - Selera Rasa</title>
    <link href="{{ asset('assets-guest/css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body>
    @include('layouts.partials.guest-navbar')

    <div class="container py-5" style="max-width: 500px;">
        <h2>Forgot Password</h2>

        <p>Masukkan email akun kamu untuk reset password.</p>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">
                Kirim Link Reset Password
            </button>
        </form>

        <p class="mt-3">
            <a href="{{ route('login') }}">Kembali ke Login</a>
        </p>
    </div>

    @include('layouts.partials.guest-footer')
</body>
</html>

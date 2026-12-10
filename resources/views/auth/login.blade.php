<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Snatch Studio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f6f7f9;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 465px;
            padding: 40px 35px;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.07);
        }

        .brand {
            color: #c94f78;
            font-size: 26px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control {
            padding: 12px;
            border-radius: 7px;
        }

        .btn-login {
            background: #c94f78;
            color: white;
            border: none;
            width: 100%;
            padding: 13px;
            border-radius: 7px;
            font-weight: bold;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #b83e68;
            color: white;
        }

        .register-link {
            color: #c94f78;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="login-card">

    <h2 class="brand">Snatch Studio</h2>
    <p class="subtitle">Selamat datang kembali! Silakan login.</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit" class="btn-login">
            Login
        </button>
    </form>

    <p class="text-center mt-4 mb-0">
        Belum punya akun?
        <a href="{{ route('register') }}" class="register-link">
            Daftar
        </a>
    </p>

</div>

</body>
</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - Trayaksa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet"
          href="{{ asset('css/admin-login.css') }}">
</head>

<body>

<div class="login-wrapper">

    <div class="login-card">

        <div class="login-header">

            <div class="login-icon">
                <img src="{{ asset('images/logo web.png') }}" alt="Logo Trayaksa">
            </div>

            <h3>Selamat Datang</h3>

            <p>
                Masuk ke panel administrator Trayaksa
                untuk pengelolaan data dan informasi terkait.
            </p>

        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.authenticate') }}"
              method="POST">

            @csrf

            <div class="mb-3">

                <label for="email" class="form-label">
                    Email Administrator
                </label>

                <input type="email"
                       name="email"
                       id="email"
                       class="form-control"
                       placeholder="Masukkan email admin"
                       value="{{ old('email') }}"
                       autocomplete="username"
                       required>

            </div>

            <div class="mb-4">

                <label for="password" class="form-label">
                    Password
                </label>

                <input type="password"
                       name="password"
                       id="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       autocomplete="current-password"
                       required>

            </div>

            <button type="submit" class="btn btn-login w-100">
                Masuk
            </button>

        </form>

        <div class="login-footer">
            &copy; {{ date('Y') }} Trayaksa - Trans Banyumas
        </div>

    </div>

</div>

</body>
</html>

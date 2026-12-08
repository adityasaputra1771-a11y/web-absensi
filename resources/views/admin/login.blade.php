<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login Admin / Guru Piket | SMPN 3 Kragilan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f7fd; }
        .box { max-width: 420px; margin: 12vh auto; background: white; border-radius: 22px; padding: 34px; box-shadow: 0 15px 45px #102a5612; color: #102a56; }
        .password-toggle { color: #526581; }
        .password-toggle:hover { color: #0d6efd; }
    </style>
</head>
<body>
    <div class="box">
        <div class="text-primary fw-bold small mb-2">SMPN 3 KRAGILAN</div>
        <h1 class="h3 fw-bold mb-1">Login Admin / Guru Piket</h1>
        <p class="text-secondary mb-4">Masuk dengan akun sekolah.</p>

        @if(session('status'))
            <div class="alert alert-info" role="status">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="post" action="{{ route('admin.login.submit') }}">
            @csrf
            <label class="form-label" for="email">Email</label>
            <input id="email" name="email" type="email" class="form-control mb-3" value="{{ old('email') }}" required autofocus>

            <label class="form-label" for="password">Kata sandi</label>
            <div class="input-group mb-4">
                <input id="password" name="password" type="password" class="form-control" autocomplete="current-password" required>
                <button id="togglePassword" class="btn btn-outline-secondary password-toggle" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false">
                    <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6.75 9.75-6.75S21.75 12 21.75 12 18.25 18.75 12 18.75 2.25 12 2.25 12Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <svg id="eyeOffIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true" hidden>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.58 10.59a2 2 0 0 0 2.83 2.83M9.88 5.24A10.7 10.7 0 0 1 12 5.03c6.25 0 9.75 6.97 9.75 6.97a17.8 17.8 0 0 1-3.08 3.92M6.23 6.24C3.65 8 2.25 12 2.25 12s3.5 6.97 9.75 6.97a10.5 10.5 0 0 0 4.07-.82" />
                    </svg>
                </button>
            </div>

            <button class="btn btn-primary w-100 py-2">Masuk</button>
        </form>
        <a href="/" class="d-block text-center mt-3 small text-decoration-none">Kembali ke scanner</a>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeOffIcon = document.getElementById('eyeOffIcon');

        togglePassword.addEventListener('click', () => {
            const showingPassword = passwordInput.type === 'password';
            passwordInput.type = showingPassword ? 'text' : 'password';
            togglePassword.setAttribute('aria-pressed', String(showingPassword));
            togglePassword.setAttribute('aria-label', showingPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            eyeIcon.hidden = showingPassword;
            eyeOffIcon.hidden = !showingPassword;
        });
    </script>
</body>
</html>

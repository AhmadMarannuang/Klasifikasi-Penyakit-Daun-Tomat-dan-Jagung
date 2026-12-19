<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlantAI - Daftar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="auth-shell register-shell">
        <main class="auth-card">
            <a class="brand auth-brand" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="PlantAI"><span>Plant<span>AI</span></span></a>
            <a class="auth-back-link" href="{{ route('upload', ['new' => 1]) }}" aria-label="Kembali ke Deteksi" title="Kembali ke Deteksi">
                <svg aria-hidden="true" viewBox="0 0 24 24" focusable="false">
                    <path d="M19 12H5m7 7-7-7 7-7" />
                </svg>
            </a>
            <h1>Buat Akun PlantAI</h1>
            <p class="auth-subtitle">Daftar agar riwayat deteksi tersimpan di akun kamu.</p>
            <form class="account-form" method="POST" action="{{ route('register') }}">
                @csrf
                <label for="name">Nama Lengkap</label>
                <input id="name" name="name" value="{{ old('name') }}" required>
                @error('name') <small class="account-form-error">{{ $message }}</small> @enderror
                <label for="username">Username</label>
                <input id="username" name="username" value="{{ old('username') }}" required>
                @error('username') <small class="account-form-error">{{ $message }}</small> @enderror
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required>
                @error('email') <small class="account-form-error">{{ $message }}</small> @enderror
                <label for="password">Password (minimal 8 karakter)</label>
                <div class="password-field">
                    <input id="password" name="password" type="password" required>
                    <button class="password-toggle" type="button" data-password-toggle="password" aria-label="Tampilkan password" title="Tampilkan password">
                        <svg aria-hidden="true" viewBox="0 0 24 24" focusable="false">
                            <path d="M2.5 12s3.5-5.5 9.5-5.5 9.5 5.5 9.5 5.5-3.5 5.5-9.5 5.5S2.5 12 2.5 12Z" />
                            <circle cx="12" cy="12" r="2.5" />
                        </svg>
                    </button>
                </div>
                <label for="password_confirmation">Konfirmasi Password</label>
                <div class="password-field">
                    <input id="password_confirmation" name="password_confirmation" type="password" required>
                    <button class="password-toggle" type="button" data-password-toggle="password_confirmation" aria-label="Tampilkan konfirmasi password" title="Tampilkan konfirmasi password">
                        <svg aria-hidden="true" viewBox="0 0 24 24" focusable="false">
                            <path d="M2.5 12s3.5-5.5 9.5-5.5 9.5 5.5 9.5 5.5-3.5 5.5-9.5 5.5S2.5 12 2.5 12Z" />
                            <circle cx="12" cy="12" r="2.5" />
                        </svg>
                    </button>
                </div>
                @error('password') <small class="account-form-error">{{ $message }}</small> @enderror
                <button type="submit">Daftar</button>
            </form>
            <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </main>
        <div class="bottom-decoration" aria-hidden="true"><img src="{{ asset('images/latar-belakang-bawah.png') }}" alt=""></div>
    </div>
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
            toggle.addEventListener('click', () => {
                const input = document.getElementById(toggle.dataset.passwordToggle);
                const isVisible = input.type === 'text';
                input.type = isVisible ? 'password' : 'text';
                toggle.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
                toggle.setAttribute('title', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
                toggle.classList.toggle('is-visible', !isVisible);
            });
        });
    </script>
</body>
</html>

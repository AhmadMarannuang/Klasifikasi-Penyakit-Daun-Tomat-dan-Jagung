<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlantAI - Edit Profil</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="account-shell">
        <header class="site-header">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="PlantAI">
                <span>Plant<span>AI</span></span>
            </a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('upload', ['new' => 1]) }}">Deteksi</a>
                <a href="{{ route('history') }}">Riwayat</a>
                <a href="{{ route('disease.info') }}">Informasi Penyakit</a>
                <a class="active" href="{{ route('account') }}">Account</a>
            </nav>
        </header>

        <main class="account-edit-content">
            <a class="account-back-link" href="{{ route('account') }}">← Kembali ke Account</a>
            <h1>Edit Profil</h1>
            <p class="account-edit-intro">Perbarui informasi profil kamu di bawah ini.</p>

            <form class="account-form" method="POST" action="{{ route('account.update') }}">
                @csrf
                <label for="name">Nama Lengkap</label>
                <input id="name" name="name" value="{{ old('name', $account['name']) }}" required>
                @error('name') <small class="account-form-error">{{ $message }}</small> @enderror

                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $account['email']) }}" required>
                @error('email') <small class="account-form-error">{{ $message }}</small> @enderror

                <label for="username">Username</label>
                <input id="username" name="username" value="{{ old('username', $account['username']) }}" required>
                @error('username') <small class="account-form-error">{{ $message }}</small> @enderror

                <div class="account-form-actions">
                    <a href="{{ route('account') }}">Batal</a>
                    <button type="submit">Simpan Perubahan</button>
                </div>
            </form>
        </main>
        <div class="bottom-decoration" aria-hidden="true"><img src="{{ asset('images/latar-belakang-bawah.png') }}" alt=""></div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlantAI - Account</title>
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

        <main class="account-content">
            @if(session('success'))
                <div class="account-alert">{{ session('success') }}</div>
            @endif

            @auth
                @php($account = auth()->user())
                @php($historyCount = $account->detectionHistories()->count())
                @php($healthyCount = $account->detectionHistories()->where('status', 'Aman')->count())
                <section class="account-profile">
                    <div class="account-avatar-wrap">
                        <img class="account-avatar" src="{{ asset('images/account.png') }}" alt="Profil akun">
                        <span class="account-avatar-dot"></span>
                    </div>
                    <div class="account-profile-info">
                        <span class="account-greeting">Selamat datang kembali,</span>
                        <strong>{{ $account->name }}</strong>
                        <span>{{ $account->email }}</span>
                        <span class="account-status"><i></i> Akun Aktif</span>
                    </div>
                    <div class="account-profile-actions">
                        <a class="account-edit-button" href="{{ route('account.edit') }}">Edit Profil</a>
                        <form class="account-logout-form" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Keluar</button>
                        </form>
                    </div>
                </section>

                <div class="account-stat-grid">
                    <a class="account-stat-card" href="{{ route('history') }}">
                        <span class="account-stat-icon">⌁</span>
                        <span class="account-stat-label">Total Deteksi</span>
                        <strong>{{ $historyCount }}</strong>
                        <small>Lihat riwayat <span aria-hidden="true">→</span></small>
                    </a>
                    <div class="account-stat-card account-stat-card-green">
                        <span class="account-stat-icon">✓</span>
                        <span class="account-stat-label">Tanaman Aman</span>
                        <strong>{{ $healthyCount }}</strong>
                        <small>Hasil berstatus aman</small>
                    </div>
                </div>

                <div class="account-panels">
                    <section class="account-panel">
                        <h2>Informasi Akun</h2>
                        <div class="account-details">
                            <p><span>Nama</span><strong>{{ $account->name }}</strong></p>
                            <p><span>Email</span><strong>{{ $account->email }}</strong></p>
                            <p><span>Username</span><strong>{{ $account->username }}</strong></p>
                            <p><span>Bergabung</span><strong>{{ $account->created_at->translatedFormat('F Y') }}</strong></p>
                        </div>
                    </section>

                    <section class="account-panel account-danger-panel">
                        <h2><span aria-hidden="true">!</span> Zona Berbahaya</h2>
                        <p>Hapus akun dan seluruh riwayat deteksi secara permanen.</p>
                        <form method="POST" action="{{ route('account.delete') }}" onsubmit="return confirm('Apakah kamu yakin ingin menghapus akun dan seluruh riwayat deteksi?')">
                            @csrf
                            <button class="account-delete-button" type="submit">HAPUS AKUN</button>
                        </form>
                    </section>
                </div>
            @else
                <section class="account-guest-card">
                    <img class="account-guest-avatar" src="{{ asset('images/account.png') }}" alt="Akun PlantAI">
                    <h1>Selamat Datang di PlantAI</h1>
                    <p>Masuk untuk menyimpan hasil deteksi dan melihat riwayat tanaman kamu.</p>
                    <div class="account-guest-actions">
                        <a class="account-primary-button" href="{{ route('login') }}">Masuk</a>
                        <a class="account-secondary-button" href="{{ route('register') }}">Daftar</a>
                    </div>
                </section>
            @endauth
        </main>
        <div class="bottom-decoration" aria-hidden="true"><img src="{{ asset('images/latar-belakang-bawah.png') }}" alt=""></div>
    </div>
</body>
</html>

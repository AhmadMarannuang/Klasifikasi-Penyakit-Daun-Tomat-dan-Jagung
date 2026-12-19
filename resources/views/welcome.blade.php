<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlantAI - Beranda</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="home-shell">
        <header class="home-header">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="PlantAI">
                <span>Plant<span>AI</span></span>
            </a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a class="active" href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('upload', ['new' => 1]) }}">Deteksi</a>
                <a href="{{ route('history') }}">Riwayat</a>
                <a href="{{ route('disease.info') }}">Informasi Penyakit</a>
                <a href="{{ route('account') }}">Account</a>
            </nav>
        </header>

        <main>
            <section class="hero-section">
                <div class="hero-copy">
                    <h1>Deteksi Penyakit<br>Tanaman</h1>
                    <p>Unggah gambar daun tanaman Anda dan dapatkan<br class="desktop-only"> diagnosis penyakit secara cepat dan akurat.</p>
                    <a class="hero-button" href="{{ route('upload', ['new' => 1]) }}">Mulai Deteksi</a>
                </div>
                <div class="hero-visual">
                    <div class="hero-glow"></div>
                    <img src="{{ asset('images/Deteksi_Penyakit_Tanaman.png') }}" alt="Daun tanaman dengan bercak penyakit">
                </div>
            </section>

            <section class="how-section" id="informasi">
                <h2>Cara Menggunakan</h2>
                <div class="steps">
                    <article class="step">
                        <span class="step-number">1</span>
                        <div class="step-icon"><img src="{{ asset('images/uanggah-gambar.png') }}" alt=""></div>
                        <div><h3>Unggah Gambar</h3><p>Pilih gambar daun tanaman<br>untuk dideteksi</p></div>
                    </article>
                    <span class="step-arrow" aria-hidden="true">→</span>
                    <article class="step">
                        <span class="step-number">2</span>
                        <div class="step-icon"><img src="{{ asset('images/proses-analisis.png') }}" alt=""></div>
                        <div><h3>Proses Analisis</h3><p>Sistem akan memproses<br>gambar menggunakan model AI.</p></div>
                    </article>
                    <span class="step-arrow" aria-hidden="true">→</span>
                    <article class="step">
                        <span class="step-number">3</span>
                        <div class="step-icon"><img src="{{ asset('images/lihat-hasil.png') }}" alt=""></div>
                        <div><h3>Lihat Hasil</h3><p>Dapatkan informasi penyakit<br>dan penanganannya.</p></div>
                    </article>
                </div>
            </section>
        </main>
        <div class="bottom-decoration" aria-hidden="true"><img src="{{ asset('images/latar-belakang-bawah.png') }}" alt=""></div>
    </div>
</body>
</html>

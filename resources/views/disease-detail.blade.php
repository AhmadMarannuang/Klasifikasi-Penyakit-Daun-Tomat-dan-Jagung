<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlantAI - {{ $disease['name'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="disease-shell disease-detail-shell">
        <header class="site-header">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="PlantAI">
                <span>Plant<span>AI</span></span>
            </a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('upload', ['new' => 1]) }}">Deteksi</a>
                <a href="{{ route('history') }}">Riwayat</a>
                <a class="active" href="{{ route('disease.info') }}">Informasi Penyakit</a>
                <a href="{{ route('account') }}">Account</a>
            </nav>
        </header>

        <main class="disease-detail-content">
            <img class="disease-detail-image" src="{{ asset('images/' . $disease['image']) }}" alt="{{ $disease['name'] }}">
            <section class="disease-detail-body">
                <h1 class="disease-detail-title disease-detail-title-{{ $disease['color'] }}">{{ $disease['name'] }}</h1>
                <div class="disease-detail-section"><strong>Penyebab:</strong> {{ $disease['cause'] }}</div>
                <div class="disease-detail-section"><strong>Gejala:</strong><ol>@foreach($disease['symptoms'] as $item)<li>{{ $item }}</li>@endforeach</ol></div>
                <div class="disease-detail-section"><strong>Dampak:</strong><ol>@foreach($disease['impact'] as $item)<li>{{ $item }}</li>@endforeach</ol></div>
                <div class="disease-detail-section"><strong>Penanganan:</strong><ol>@foreach($disease['treatment'] as $item)<li>{{ $item }}</li>@endforeach</ol></div>
            </section>
            <a class="back-to-diseases" href="{{ route('disease.info') }}">Kembali ke Informasi Penyakit</a>
        </main>
        <div class="bottom-decoration" aria-hidden="true"><img src="{{ asset('images/latar-belakang-bawah.png') }}" alt=""></div>
    </div>
</body>
</html>

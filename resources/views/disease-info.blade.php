<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlantAI - Informasi Penyakit</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="disease-shell">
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

        <main class="disease-content">
            <div class="disease-intro">
                <h1>Informasi Penyakit Tanaman</h1>
                <p>Lihat informasi {{ count($diseases) }} kategori tanaman, termasuk kondisi daun sehat, dan temukan cara penanganannya.</p>
            </div>

            @foreach($diseaseGroups as $plant => $plantDiseases)
                <section class="disease-group" aria-label="Kategori {{ strtolower($plant) }}">
                    <h2 class="disease-group-title">{{ $plant }}</h2>
                    <div class="disease-grid">
                        @foreach($plantDiseases as $disease)
                            <article class="disease-card">
                                <img class="disease-image" src="{{ asset('images/' . $disease['image']) }}" alt="{{ $disease['name'] }}">
                                <div class="disease-card-body">
                                    <span class="disease-tag disease-tag-{{ $disease['color'] }}">{{ $disease['tag'] }}</span>
                                    <p>{{ $disease['description'] }}</p>
                                    <a class="detail-button detail-button-{{ $disease['color'] }}" href="{{ url('/informasi-penyakit/' . $disease['slug']) }}">Lihat Detail</a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </main>
        <div class="bottom-decoration" aria-hidden="true"><img src="{{ asset('images/latar-belakang-bawah.png') }}" alt=""></div>
    </div>

</body>
</html>

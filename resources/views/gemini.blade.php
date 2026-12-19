<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlantAI - Interpretasi Gemini</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="plantai-shell">
        <header class="site-header">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="PlantAI">
                <span>Plant<span>AI</span></span>
            </a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}">Beranda</a>
                <a class="active" href="{{ route('upload') }}">Deteksi</a>
                <a href="{{ route('history') }}">Riwayat</a>
                <a href="{{ route('disease.info') }}">Informasi Penyakit</a>
                <a href="{{ route('account') }}">Account</a>
            </nav>
        </header>

        <main class="detector-card gemini-card">
            <a class="gemini-back-link" href="{{ route('upload') }}">← Kembali ke hasil deteksi</a>
            <header class="gemini-hero">
                <div class="gemini-hero-icon" aria-hidden="true">✦</div>
                <div class="gemini-hero-content">
                    <span class="gemini-eyebrow">Analisis cerdas PlantAI</span>
                    <h1>{{ ($analysisType ?? 'image') === 'model' ? 'Interpretasi pada Model' : 'Interpretasi Gemini' }}</h1>
                    <p class="gemini-summary">
                        {{ ($analysisType ?? 'image') === 'model'
                            ? 'Penjelasan berdasarkan hasil EfficientNetB0 dan MobileNetV3.'
                            : 'Penjelasan berdasarkan analisis gambar daun tanaman Anda.' }}
                    </p>
                </div>
                <div class="gemini-confidence">
                    <span>Confidence</span>
                    <strong>{{ $confidence }}%</strong>
                </div>
            </header>
            <div class="gemini-result-chip">
                <span class="gemini-result-chip-label">{{ ($analysisType ?? 'image') === 'model' ? 'Hasil model' : 'Hasil analisis' }}</span>
                <strong>{{ $label }}</strong>
            </div>
            @php
                $cleanInterpretation = preg_replace('/^\s*#+\s*/m', '', $interpretation);
                $cleanInterpretation = preg_replace('/\*\*(.*?)\*\*/s', '$1', $cleanInterpretation);
            @endphp
            <section class="gemini-interpretation" aria-labelledby="gemini-explanation-title" aria-live="polite">
                <div class="gemini-interpretation-heading">
                    <span class="gemini-interpretation-mark" aria-hidden="true"></span>
                    <div>
                        <span class="gemini-eyebrow">Panduan untuk Anda</span>
                        <h2 id="gemini-explanation-title">Penjelasan kondisi tanaman</h2>
                    </div>
                </div>
                {!! nl2br(e($cleanInterpretation)) !!}
            </section>
        </main>
    </div>
</body>
</html>

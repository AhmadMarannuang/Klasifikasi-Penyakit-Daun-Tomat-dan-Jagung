<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Prediksi</title>
    <style>
        @page { margin: 24px 38px 36px; }
        body { margin: 0; font-family: DejaVu Sans, sans-serif; color: #26352b; }
        .pdf-header { position: relative; height: 28px; color: #3b3f3c; font-size: 10px; }
        .pdf-date { position: absolute; left: 0; top: 0; }
        .pdf-brand { position: absolute; top: 0; left: 50%; transform: translateX(-50%); white-space: nowrap; }
        h1 { margin: 36px 0 8px; color: #185f3d; font-size: 25px; }
        .subtitle { margin: 0 0 22px; color: #65756a; font-size: 11px; }
        .content-grid { display: table; width: 100%; margin-bottom: 24px; }
        .models { display: table-cell; width: 48%; vertical-align: top; }
        .image-panel { display: table-cell; width: 52%; padding-left: 18px; vertical-align: top; }
        .uploaded-image { width: 230px; height: 190px; border: 1px solid #d5e8d9; object-fit: cover; }
        .image-placeholder { width: 230px; height: 190px; padding-top: 85px; border: 1px solid #d5e8d9; color: #7a867d; text-align: center; }
        .section-label { display: block; margin-bottom: 10px; color: #185f3d; font-size: 13px; font-weight: bold; }
        .model { margin: 0 0 30px 20px; }
        .model:last-child { margin-bottom: 0; }
        .model-name, .model-caption, .confidence-label {
            display: block;
            color: #333a35;
            font-size: 12px;
            font-weight: bold;
        }
        .disease-name { display: block; margin: 12px 0 8px; color: #cf4935; font-size: 20px; font-weight: bold; }
        .secondary .disease-name { color: #2d834d; }
        .model-caption { font-size: 12px; }
        .confidence { margin-top: 24px; }
        .confidence-label { color: #707771; }
        .confidence-value { display: block; margin-top: 5px; color: #cf4935; font-size: 30px; font-weight: bold; }
        .secondary .confidence-value { color: #2d834d; }
        .status { margin: 27px 0 0 23px; color: #a3aaa5; font-size: 13px; font-weight: bold; }
        .interpretation-card { padding: 18px 0 20px; }
        .interpretation-heading { margin: 0 0 14px; padding-bottom: 10px; border-bottom: 1px solid #dcebe0; color: #185f3d; font-size: 15px; font-weight: bold; }
        .interpretation { color: #435248; font-size: 12px; line-height: 1.75; }
    </style>
</head>
<body>
    <header class="pdf-header">
        <span class="pdf-date">{{ $history->created_at->format('d/m/y, H.i') }}</span>
        <span class="pdf-brand">PlantAI - Deteksi Penyakit Daun</span>
    </header>

    <h1>Hasil Prediksi</h1>
    <p class="subtitle">Analisis visual dan interpretasi lengkap berdasarkan hasil deteksi tanaman.</p>

    <div class="content-grid">
        <div class="models">
            <section class="model">
                <span class="model-name">EfficientNetB0</span>
                <span class="disease-name">{{ $history->disease_name }}</span>
                <span class="model-caption">Model utama</span>
                <div class="confidence">
                    <span class="confidence-label">Confidence Score</span>
                    <span class="confidence-value">{{ (int) $history->confidence }}%</span>
                </div>
                <div class="status">{{ $history->status }}</div>
            </section>

            @if($history->secondary_disease_name)
                <section class="model secondary">
                    <span class="model-name">MobileNetV3</span>
                    <span class="disease-name">{{ $history->secondary_disease_name }}</span>
                    <span class="model-caption">Model pembanding</span>
                    <div class="confidence">
                        <span class="confidence-label">Confidence Score</span>
                        <span class="confidence-value">{{ (int) $history->secondary_confidence }}%</span>
                    </div>
                    <div class="status">{{ $history->status }}</div>
                </section>
            @endif
        </div>
        <div class="image-panel">
            <span class="section-label">Gambar yang diunggah</span>
            @if($imageData)
                <img class="uploaded-image" src="{{ $imageData }}" alt="Gambar daun yang diunggah">
            @else
                <div class="image-placeholder">Gambar tidak tersedia</div>
            @endif
        </div>
    </div>

    <section>
        @foreach([
            ['title' => 'Interpretasi Gemini', 'text' => $history->gemini_detailed_interpretation ?: $history->gemini_interpretation],
            ['title' => 'Interpretasi pada Model', 'text' => $history->gemini_model_interpretation],
        ] as $implementation)
            <div class="interpretation-card">
                <div class="interpretation-heading">{{ $implementation['title'] }}</div>
                <div class="interpretation">
                @php
                    $pdfInterpretation = preg_replace(['/^\s*#+\s*/m', '/\*\*(.*?)\*\*/s'], ['', '$1'], (string) $implementation['text']);
                @endphp
                @if($pdfInterpretation)
                    {!! nl2br(e($pdfInterpretation)) !!}
                @else
                    Penjelasan belum tersedia untuk implementasi ini.
                @endif
                </div>
            </div>
        @endforeach
    </section>
</body>
</html>

 <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlantAI - Deteksi Penyakit Daun</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $result = session('result');
        $models = $result['models'] ?? [];
        $efficientNet = $models['efficientnetb0'] ?? $result ?? [];
        $mobileNet = $models['mobilenetv3'] ?? null;
        $displayResult = $efficientNet;
        $displayConfidence = $displayResult['confidence'] ?? 0;
        $displayLabel = $displayResult['label'] ?? 'Belum ada hasil';
        $displayLabel = str_replace(['___', '_'], [' - ', ' '], $displayLabel);
        $modelsAgree = $result['models_agree'] ?? (
            ! is_array($mobileNet)
            || ! isset($efficientNet['label'], $mobileNet['label'])
            || strcasecmp(trim($efficientNet['label']), trim($mobileNet['label'])) === 0
        );
        $displayStatus = ! $modelsAgree
            ? 'Belum konsisten'
            : (preg_match('/healthy|sehat/i', $displayLabel) ? 'Aman' : 'Terdeteksi');
        $displayStatusClass = $modelsAgree ? strtolower($displayStatus) : 'uncertain';
        $imagePreview = $result['image_preview'] ?? null;
    @endphp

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

        <main class="detector-card">
            <form action="{{ route('predict') }}" method="POST" enctype="multipart/form-data" id="prediction-form">
                @csrf
                <div class="upload-grid">
                    <section class="upload-panel">
                        <h1>Unggah Gambar Daun</h1>
                        <label class="drop-zone" for="image">
                            <span class="drop-title">Tarik &amp; lepas gambar daun di sini</span>
                            <span class="drop-or">atau</span>
                            <span class="choose-button">Pilih File</span>
                            <span class="drop-help">Format: JPG, PNG • Maks. 10 MB</span>
                        </label>
                        <input type="file" name="image" id="image" accept="image/jpeg,image/png" required>
                    </section>

                    <section class="preview-panel">
                        <h2>Pratinjau Gambar</h2>
                        <div class="preview-box">
                            <img id="image-preview" @if($imagePreview) src="{{ $imagePreview }}" @endif class="{{ $imagePreview ? 'visible' : '' }}" alt="Pratinjau gambar daun">
                            <span id="preview-placeholder" class="{{ $imagePreview ? 'hidden' : '' }}">Belum ada gambar dipilih</span>
                        </div>
                    </section>
                </div>

                <button class="analyze-button" type="submit">Analisis Gambar dengan AI</button>
            </form>

            @if($result)
                <section class="results-section" aria-live="polite">
                    <h2>Hasil Deteksi</h2>
                    @unless($modelsAgree)
                        <div class="result-warning" role="alert">
                            Kedua model memberikan hasil berbeda. Hasil ini belum dapat dipastikan; gunakan foto yang hanya menampilkan daun dengan jelas, lalu lakukan deteksi ulang.
                        </div>
                    @endunless
                    <div class="result-grid">
                        <article class="result-card">
                            <div>
                                <span class="model-name">EfficientNetB0</span>
                                <strong>{{ $displayLabel }}</strong>
                                <small>Model utama</small>
                            </div>
                            <div class="confidence">
                                <small>Confidence Score</small>
                                <strong>{{ $displayConfidence }}%</strong>
                            </div>
                            <span class="status-badge status-{{ $displayStatusClass }}">{{ $displayStatus }}</span>
                        </article>

                        @if($mobileNet)
                            @php
                                $mobileLabel = str_replace(['___', '_'], [' - ', ' '], $mobileNet['label'] ?? 'Belum ada hasil');
                                $mobileStatus = ! $modelsAgree
                                    ? 'Belum konsisten'
                                    : (preg_match('/healthy|sehat/i', $mobileLabel) ? 'Aman' : 'Terdeteksi');
                                $mobileStatusClass = $modelsAgree ? strtolower($mobileStatus) : 'uncertain';
                            @endphp
                            <article class="result-card result-card-secondary">
                                <div>
                                    <span class="model-name">MobileNetV3</span>
                                    <strong>{{ $mobileLabel }}</strong>
                                    <small>Model pembanding</small>
                                </div>
                                <div class="confidence">
                                    <small>Confidence Score</small>
                                    <strong>{{ $mobileNet['confidence'] ?? 0 }}%</strong>
                                </div>
                                <span class="status-badge status-{{ $mobileStatusClass }}">{{ $mobileStatus }}</span>
                            </article>
                        @endif
                    </div>
                </section>

                <div class="gemini-summary-grid">
                    @foreach([
                        ['title' => 'Interpretasi Gemini', 'badge' => 'Dari gambar', 'summary' => $result['gemini_summary'] ?? null, 'error' => $result['gemini_error'] ?? 'Interpretasi Gemini belum tersedia.', 'detail_type' => 'image', 'detail_label' => 'Baca selengkapnya interpretasi Gemini'],
                        ['title' => 'Interpretasi pada Model', 'badge' => 'Berdasarkan hasil model', 'summary' => $modelsAgree ? ($result['gemini_model_summary'] ?? null) : null, 'error' => $modelsAgree ? ($result['gemini_model_error'] ?? 'Interpretasi pada model belum tersedia.') : 'Interpretasi model disembunyikan karena kedua model belum sepakat.', 'detail_type' => 'model', 'detail_label' => 'Baca selengkapnya interpretasi pada model'],
                    ] as $geminiResult)
                        <section class="gemini-summary-card" aria-live="polite">
                            <div class="gemini-summary-heading">
                                <h2>{{ $geminiResult['title'] }}</h2>
                                <span class="gemini-source-badge">{{ $geminiResult['badge'] }}</span>
                            </div>
                            @if(!empty($geminiResult['summary']))
                                @php
                                    $summaryText = preg_replace('/^\s*#+\s*/m', '', $geminiResult['summary']);
                                    $summaryText = preg_replace('/\*\*(.*?)\*\*/s', '$1', $summaryText);
                                @endphp
                                <div class="gemini-summary-text">
                                    {!! nl2br(e($summaryText)) !!}
                                </div>
                            @else
                                <p class="gemini-summary-unavailable">{{ $geminiResult['error'] }}</p>
                            @endif
                            @if(!empty($geminiResult['summary']))
                                <form action="{{ route('gemini.interpret') }}" method="POST" class="gemini-detail-form">
                                    @csrf
                                    <input type="hidden" name="analysis_type" value="{{ $geminiResult['detail_type'] }}">
                                    <button class="text-link-button" type="submit">{{ $geminiResult['detail_label'] }} &rarr;</button>
                                </form>
                            @endif
                        </section>
                    @endforeach
                </div>

                <div class="result-actions">
                    <button class="secondary-button" type="button" id="reset-button">Deteksi Ulang</button>
                    @auth
                        @if($modelsAgree)
                            <form action="{{ route('result.save') }}" method="POST">
                                @csrf
                                <button class="primary-button" type="submit">Simpan Hasil</button>
                            </form>
                        @else
                            <button class="primary-button" type="button" disabled title="Hasil belum konsisten">Hasil belum konsisten</button>
                        @endif
                    @else
                        @if($modelsAgree)
                            <button class="primary-button" type="button" id="guest-save-button">Simpan Hasil</button>
                        @else
                            <button class="primary-button" type="button" disabled title="Hasil belum konsisten">Hasil belum konsisten</button>
                        @endif
                    @endauth
                </div>
            @endif

            @if(session('success'))
                <div class="success-box" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="error-box">
                    {{ session('error') ?? $errors->first() }}
                </div>
            @endif
        </main>
        @guest
            <div class="save-warning-modal" id="save-warning-modal" hidden>
                <div class="save-warning-card" role="dialog" aria-modal="true" aria-labelledby="save-warning-title">
                    <button class="save-warning-close" type="button" id="save-warning-close" aria-label="Tutup">&times;</button>
                    <div class="save-warning-icon" aria-hidden="true">!</div>
                    <h2 id="save-warning-title">Belum punya akun</h2>
                    <p>Anda belum memiliki akun. Untuk menyimpan hasil deteksi, silakan buat akun terlebih dahulu atau masuk ke akun yang sudah ada.</p>
                    <div class="save-warning-actions">
                        <a class="save-warning-register" href="{{ route('register') }}">Daftar</a>
                        <a class="save-warning-login" href="{{ route('login') }}">Masuk</a>
                    </div>
                </div>
            </div>
        @endguest
        <div class="bottom-decoration" aria-hidden="true"><img src="{{ asset('images/latar-belakang-bawah.png') }}" alt=""></div>
    </div>

    <script>
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('image-preview');
        const previewPlaceholder = document.getElementById('preview-placeholder');
        const dropZone = document.querySelector('.drop-zone');
        const predictionForm = document.getElementById('prediction-form');
        const analyzeButton = predictionForm?.querySelector('.analyze-button');
        const resetButton = document.getElementById('reset-button');
        const guestSaveButton = document.getElementById('guest-save-button');
        const saveWarningModal = document.getElementById('save-warning-modal');
        const saveWarningClose = document.getElementById('save-warning-close');

        imageInput?.addEventListener('change', (event) => {
            const [file] = event.target.files;
            if (!file) return;

            imagePreview.src = URL.createObjectURL(file);
            imagePreview.classList.add('visible');
            previewPlaceholder.classList.add('hidden');
        });

        dropZone?.addEventListener('dragover', (event) => {
            event.preventDefault();
            dropZone.classList.add('drag-active');
        });

        dropZone?.addEventListener('dragleave', () => {
            dropZone.classList.remove('drag-active');
        });

        dropZone?.addEventListener('drop', (event) => {
            event.preventDefault();
            dropZone.classList.remove('drag-active');

            const [file] = event.dataTransfer.files;
            if (!file) return;

            const transfer = new DataTransfer();
            transfer.items.add(file);
            imageInput.files = transfer.files;
            imageInput.dispatchEvent(new Event('change', { bubbles: true }));
        });

        predictionForm?.addEventListener('submit', () => {
            if (!imageInput.files.length) return;

            analyzeButton.disabled = true;
            analyzeButton.textContent = 'Sedang menganalisis...';
        });

        resetButton?.addEventListener('click', () => {
            window.location.href = @json(route('upload', ['new' => 1]));
        });

        guestSaveButton?.addEventListener('click', () => {
            saveWarningModal.hidden = false;
        });

        saveWarningClose?.addEventListener('click', () => {
            saveWarningModal.hidden = true;
        });

        saveWarningModal?.addEventListener('click', (event) => {
            if (event.target === saveWarningModal) {
                saveWarningModal.hidden = true;
            }
        });

    </script>
</body>
</html>

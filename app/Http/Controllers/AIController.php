<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\DetectionHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AIController extends Controller
{
    public function predict(Request $request)
    {
        $request->session()->forget('result');

        // 1. Validasi gambar
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        $image = $request->file('image');

        try {
            // 2. Kirim gambar ke FastAPI dengan timeout 120 detik (2 menit)
            $response = Http::timeout(120)->attach(
                'file',
                file_get_contents($image->getRealPath()),
                $image->getClientOriginalName()
            )->post(rtrim(config('services.ai.url'), '/') . '/predict');

            // 3. Jika FastAPI merespon sukses
            if ($response->successful()) {
                $result = $response->json();
                $models = $result['models'] ?? [];
                $primaryResult = $models['efficientnetb0'] ?? $result;
                $result['image_preview'] = 'data:' . $image->getMimeType() . ';base64,' .
                    base64_encode(file_get_contents($image->getRealPath()));
                $result['models_agree'] = $this->modelsAgree($result);

                $result['gemini_summary'] = null;
                $result['gemini_model_summary'] = null;
                $result['gemini_pure_summary'] = null;
                $result['gemini_error'] = null;
                $result['gemini_model_error'] = null;
                $result['gemini_pure_error'] = null;
                if ($this->hasGeminiApiKey()) {
                    try {
                        $result['gemini_summary'] = $this->requestGeminiInterpretation(
                            $result,
                            'Analisis gambar daun ini dari nol tanpa menggunakan hasil model atau prediksi lain. Gunakan hanya ciri visual seperti warna, bercak, pola kerusakan, dan kondisi permukaan daun. '
                            . 'Buat ringkasan singkat dalam bahasa Indonesia. Mulai langsung dengan 1 sampai 2 kalimat tentang kondisi yang terlihat, tanpa judul "Apa itu". '
                            . 'Lanjutkan dengan bagian Penyebab dan Penanganan. Gunakan 1 sampai 2 kalimat untuk Penyebab, '
                            . 'serta 3 langkah praktis bernomor untuk Penanganan. Jangan gunakan format Markdown dan jangan mengklaim diagnosis pasti.',
                            false,
                            true
                        );
                        $result['gemini_pure_summary'] = $result['gemini_summary'];
                    } catch (\Throwable $e) {
                        report($e);
                        $result['gemini_pure_error'] = 'Analisis Gemini murni belum tersedia.';
                        $result['gemini_error'] = 'Interpretasi singkat dari Gemini belum tersedia. Anda dapat mencoba halaman detail.';
                    }

                    if ($result['models_agree']) {
                        try {
                            $result['gemini_model_summary'] = $this->requestGeminiInterpretation(
                                $result,
                                'Jelaskan hasil deteksi berdasarkan label dan confidence score EfficientNetB0 serta MobileNetV3 yang diberikan. '
                                . 'Gunakan hasil model sebagai dasar utama, bukan analisis gambar mandiri. '
                                . 'Buat penjelasan singkat dalam bahasa Indonesia yang mencakup arti hasil deteksi, kemungkinan kondisi atau penyakitnya, '
                                . 'penyebab, dan 3 langkah penanganan praktis. Jangan gunakan format Markdown dan jangan mengklaim diagnosis pasti.',
                                true,
                                false
                            );
                        } catch (\Throwable $e) {
                            report($e);
                            $result['gemini_model_error'] = 'Penjelasan hasil model dari Gemini belum tersedia.';
                        }
                    } else {
                        $result['gemini_model_error'] = 'Kedua model memberikan hasil berbeda. Unggah foto daun yang lebih jelas dan coba lagi.';
                    }
                } else {
                    $result['gemini_error'] = 'Tambahkan GEMINI_API_KEY di file .env untuk menampilkan interpretasi otomatis.';
                    $result['gemini_model_error'] = $result['models_agree']
                        ? 'Tambahkan GEMINI_API_KEY di file .env untuk menampilkan penjelasan hasil model.'
                        : 'Kedua model memberikan hasil berbeda. Unggah foto daun yang lebih jelas dan coba lagi.';
                }

                session()->put('result', $result);

                return redirect()->route('upload');
            }

            return redirect()->route('upload')->with(
                'error',
                'Server AI mengembalikan error (' . $response->status() . '): ' .
                ($response->json('detail') ?? $response->body())
            );
        } catch (\Exception $e) {
            return redirect()->route('upload')->with('error', 'Koneksi ke Server AI Waktu Habis (Timeout) atau Server Off: ' . $e->getMessage());
        }
    }

    public function saveResult(Request $request)
    {
        $result = $request->session()->get('result');
        $primaryResult = is_array($result)
            ? ($result['models']['efficientnetb0'] ?? $result)
            : null;

        if (! is_array($primaryResult) || ! isset($primaryResult['label'], $primaryResult['confidence'])) {
            return redirect()->route('upload')->with('error', 'Hasil deteksi tidak tersedia. Silakan lakukan deteksi ulang.');
        }

        if (! $this->modelsAgree($result)) {
            return redirect()->route('upload')->with('error', 'Kedua model memberikan hasil berbeda. Hasil ini tidak dapat disimpan sebagai diagnosis. Unggah foto daun yang lebih jelas dan coba lagi.');
        }

        $diseaseName = str_replace(
            ['___', '_'],
            [' - ', ' '],
            $primaryResult['label']
        );
        $status = $this->isHealthyLabel($primaryResult['label']) ? 'Aman' : 'Terdeteksi';
        $secondaryResult = $result['models']['mobilenetv3'] ?? null;
        $secondaryDiseaseName = is_array($secondaryResult) && isset($secondaryResult['label'])
            ? str_replace(['___', '_'], [' - ', ' '], $secondaryResult['label'])
            : null;
        $imagePath = null;
        $imagePreview = $result['image_preview'] ?? null;

        if (is_string($imagePreview) && preg_match('/^data:image\/([a-z0-9.+-]+);base64,(.+)$/s', $imagePreview, $matches)) {
            $extension = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
            $imageContents = base64_decode($matches[2], true);

            if ($imageContents !== false) {
                $imagePath = 'detection-images/' . Str::uuid() . '.' . $extension;
                Storage::disk('public')->put($imagePath, $imageContents);
            }
        }

        DetectionHistory::create([
            'user_id' => Auth::id(),
            'image_path' => $imagePath,
            'disease_name' => $diseaseName,
            'confidence' => (float) $primaryResult['confidence'],
            'status' => $status,
            'gemini_interpretation' => $result['gemini_summary'] ?? null,
            'gemini_model_interpretation' => $result['gemini_model_summary'] ?? null,
            'secondary_disease_name' => $secondaryDiseaseName,
            'secondary_confidence' => is_array($secondaryResult) && isset($secondaryResult['confidence'])
                ? (float) $secondaryResult['confidence']
                : null,
        ]);

        return redirect()->route('upload')->with('success', 'Hasil deteksi berhasil disimpan ke riwayat.');
    }

    public function interpret(Request $request)
    {
        $analysisType = $request->string('analysis_type')->toString() ?: 'image';
        $result = $request->session()->get('result');
        $primaryResult = is_array($result)
            ? ($result['models']['efficientnetb0'] ?? $result)
            : null;

        if (! is_array($primaryResult) || ! isset($primaryResult['label'], $primaryResult['confidence'])) {
            return redirect()->route('upload')->with('error', 'Hasil deteksi tidak tersedia. Silakan lakukan deteksi ulang.');
        }

        $isModelAnalysis = $analysisType === 'model';
        if ($isModelAnalysis && ! $this->modelsAgree($result)) {
            return redirect()->route('upload')->with('error', 'Kedua model memberikan hasil berbeda. Unggah foto daun yang lebih jelas sebelum meminta interpretasi model.');
        }

        if (! $this->hasGeminiApiKey()) {
            return redirect()->route('upload')->with('error', 'API Gemini belum dikonfigurasi. Isi GEMINI_API_KEY di file .env.');
        }

        $label = str_replace(['___', '_'], [' - ', ' '], (string) $primaryResult['label']);
        try {
            $interpretation = $this->requestGeminiInterpretation(
                $result,
                $isModelAnalysis
                    ? 'Kamu adalah ahli penyakit tanaman. Jelaskan hasil deteksi berdasarkan label dan confidence score EfficientNetB0 serta MobileNetV3 yang diberikan. '
                    . 'Gunakan hasil model sebagai dasar utama dan jangan menganalisis gambar secara mandiri. '
                    . 'Berikan penjelasan lengkap dalam bahasa Indonesia yang mudah dipahami. '
                    . 'Jelaskan kemungkinan kondisi atau penyakit, arti confidence score, gejala, penyebab, pencegahan, '
                    . 'dan 3 sampai 5 langkah penanganan yang aman. Jangan mengklaim diagnosis pasti.'
                    : 'Kamu adalah ahli penyakit tanaman. Analisis gambar daun yang dilampirkan secara langsung berdasarkan warna, bercak, pola kerusakan, dan kondisi permukaan daun. '
                    . 'Jangan gunakan hasil prediksi model sebagai dasar analisis. '
                    . 'Berikan penjelasan lengkap dalam bahasa Indonesia yang mudah dipahami. '
                    . 'Jelaskan kondisi atau penyakit, gejala, penyebab, pencegahan, '
                    . 'dan 3 sampai 5 langkah penanganan yang aman. Jangan mengklaim diagnosis pasti dan sarankan konsultasi ahli jika gejalanya parah.',
                $isModelAnalysis,
                ! $isModelAnalysis
            );
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('upload')->with('error', 'Interpretasi Gemini gagal. Periksa API key dan koneksi internet, lalu coba lagi.');
        }

        if (Auth::check()) {
            $history = DetectionHistory::query()
                ->where('user_id', Auth::id())
                ->where('disease_name', $label)
                ->where('confidence', (float) $primaryResult['confidence'])
                ->latest('id')
                ->first();

            if ($history) {
                $interpretationColumn = $isModelAnalysis
                    ? 'gemini_model_interpretation'
                    : 'gemini_detailed_interpretation';
                $history->update([
                    $interpretationColumn => $interpretation,
                ]);
            }
        }

        return view('gemini', [
            'interpretation' => $interpretation,
            'label' => $label,
            'confidence' => $primaryResult['confidence'],
            'analysisType' => $analysisType,
        ]);
    }

    private function hasGeminiApiKey(): bool
    {
        $apiKey = config('services.gemini.api_key');

        return is_string($apiKey) && trim($apiKey) !== '';
    }

    private function requestGeminiInterpretation(
        array $result,
        string $instruction,
        bool $includeModelResults = false,
        bool $includeImage = true
    ): string
    {
        $primaryResult = $result['models']['efficientnetb0'] ?? $result;
        $label = str_replace(['___', '_'], [' - ', ' '], (string) $primaryResult['label']);
        $prompt = $instruction;
        $secondaryResult = $result['models']['mobilenetv3'] ?? null;

        if ($includeModelResults) {
            $prompt .= "\n\nModel utama EfficientNetB0: {$label} ({$primaryResult['confidence']}%).";

            if (is_array($secondaryResult) && isset($secondaryResult['label'], $secondaryResult['confidence'])) {
                $secondaryLabel = str_replace(['___', '_'], [' - ', ' '], (string) $secondaryResult['label']);
                $prompt .= "\nModel pembanding MobileNetV3: {$secondaryLabel} ({$secondaryResult['confidence']}%).";
            }
        }

        $parts = [['text' => $prompt]];
        $imagePreview = $includeImage ? ($result['image_preview'] ?? null) : null;

        if (is_string($imagePreview) && preg_match('/^data:(image\/[a-z0-9.+-]+);base64,(.+)$/s', $imagePreview, $matches)) {
            $parts[] = [
                'inline_data' => [
                    'mime_type' => $matches[1],
                    'data' => $matches[2],
                ],
            ];
        }

        $response = Http::retry(2, 1000, function ($exception) {
            return $exception instanceof \Illuminate\Http\Client\RequestException
                && in_array($exception->response->status(), [429, 503], true);
        })
            ->timeout(60)
            ->acceptJson()
            ->withHeaders(['x-goog-api-key' => config('services.gemini.api_key')])
            ->post('https://generativelanguage.googleapis.com/v1beta/models/' . config('services.gemini.model') . ':generateContent', [
                'contents' => [
                    ['parts' => $parts],
                ],
            ]);

        if (! $response->successful()) {
            throw new \RuntimeException('Gemini returned HTTP ' . $response->status() . ': ' . $response->body());
        }

        $interpretation = $response->json('candidates.0.content.parts.0.text');
        if (! is_string($interpretation) || trim($interpretation) === '') {
            throw new \RuntimeException('Gemini returned an empty interpretation.');
        }

        return trim($interpretation);
    }

    private function isHealthyLabel(string $label): bool
    {
        $normalizedLabel = strtolower(str_replace(['_', '-'], ' ', $label));

        return str_contains($normalizedLabel, 'healthy')
            || str_contains($normalizedLabel, 'sehat');
    }

    private function modelsAgree(array $result): bool
    {
        $models = $result['models'] ?? [];
        $primaryLabel = $models['efficientnetb0']['label'] ?? $result['label'] ?? null;
        $secondaryLabel = $models['mobilenetv3']['label'] ?? null;

        return ! is_string($secondaryLabel)
            || (is_string($primaryLabel) && strcasecmp(trim($primaryLabel), trim($secondaryLabel)) === 0);
    }

    public function downloadHistoryPdf(DetectionHistory $history)
    {
        abort_unless($history->user_id === Auth::id(), 403);

        $history->created_at = $history->created_at->timezone('Asia/Jakarta');
        $imageData = null;

        if ($history->image_path && Storage::disk('public')->exists($history->image_path)) {
            $imageContents = Storage::disk('public')->get($history->image_path);
            $mimeType = Storage::disk('public')->mimeType($history->image_path);
            $imageData = 'data:' . $mimeType . ';base64,' . base64_encode($imageContents);
        }

        return Pdf::loadView('history-pdf', compact('history', 'imageData'))
            ->download('riwayat-deteksi-' . $history->id . '.pdf');
    }

    public function deleteHistory(DetectionHistory $history)
    {
        abort_unless($history->user_id === Auth::id(), 403);

        $history->delete();

        return redirect()->back()->with('success', 'Riwayat deteksi berhasil dihapus.');
    }
}
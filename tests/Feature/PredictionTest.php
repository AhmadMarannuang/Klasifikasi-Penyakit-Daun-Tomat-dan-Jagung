<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PredictionTest extends TestCase
{
    public function test_disagreeing_models_are_flagged_and_the_model_interpretation_is_hidden(): void
    {
        config(['services.gemini.api_key' => null]);
        $this->fakePrediction('Tomato___Early_blight');

        $this->post(route('predict'), ['image' => $this->leafImage()])
            ->assertRedirect(route('upload'));

        $this->get(route('upload'))
            ->assertOk()
            ->assertSee('Kedua model memberikan hasil berbeda')
            ->assertSee('Belum konsisten')
            ->assertSee('Interpretasi model disembunyikan karena kedua model belum sepakat.');
    }

    public function test_agreeing_models_show_a_result_without_a_disagreement_warning(): void
    {
        config(['services.gemini.api_key' => null]);
        $this->fakePrediction('Tomato___Late_blight');

        $this->post(route('predict'), ['image' => $this->leafImage()])
            ->assertRedirect(route('upload'));

        $this->get(route('upload'))
            ->assertOk()
            ->assertSee('Terdeteksi')
            ->assertDontSee('Kedua model memberikan hasil berbeda');
    }

    private function fakePrediction(string $mobileNetLabel): void
    {
        $aiUrl = rtrim(config('services.ai.url'), '/') . '/predict';

        Http::fake([
            $aiUrl => Http::response([
                'status' => 'success',
                'label' => 'Tomato___Late_blight',
                'confidence' => 74.8,
                'models' => [
                    'efficientnetb0' => [
                        'label' => 'Tomato___Late_blight',
                        'confidence' => 74.8,
                    ],
                    'mobilenetv3' => [
                        'label' => $mobileNetLabel,
                        'confidence' => 63.05,
                    ],
                ],
            ]),
        ]);
    }

    private function leafImage(): UploadedFile
    {
        return new UploadedFile(
            public_path('images/Corn_healthy.jpg'),
            'leaf.jpg',
            'image/jpeg',
            null,
            true
        );
    }
}

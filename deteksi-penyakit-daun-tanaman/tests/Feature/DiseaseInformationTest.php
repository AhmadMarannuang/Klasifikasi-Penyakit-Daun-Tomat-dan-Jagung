<?php

namespace Tests\Feature;

use Tests\TestCase;

class DiseaseInformationTest extends TestCase
{
    public function test_disease_information_lists_all_fourteen_sample_categories(): void
    {
        $response = $this->get(route('disease.info'));

        $response->assertOk()
            ->assertSee('Tomato Sehat')
            ->assertSee('Spider Mites (Tungau)')
            ->assertSee('Target Spot')
            ->assertSee('Tomato Mosaic Virus')
            ->assertSee('Tomato Yellow Leaf Curl Virus')
            ->assertSee('<section class="disease-group" aria-label="Kategori jagung">', false)
            ->assertSee('<section class="disease-group" aria-label="Kategori tomat">', false);

        $this->assertSame(14, substr_count($response->getContent(), '<article class="disease-card">'));
    }

    public function test_new_disease_categories_have_working_detail_pages_and_sample_images(): void
    {
        $samples = [
            'tomato-healthy' => 'Tomato_healthy.JPG',
            'spider-mites' => 'Tomato_Spider mites.JPG',
            'target-spot' => 'Tomato_Target spot.JPG',
            'tomato-mosaic-virus' => 'Tomato_mosaic virus.JPG',
            'tomato-yellow-leaf-curl-virus' => 'Tomato_Yellow Leaf Curl Virus.JPG',
        ];

        foreach ($samples as $slug => $image) {
            $response = $this->get(route('disease.detail', $slug));

            $response->assertOk()
                ->assertSee($image);
            $this->assertFileExists(public_path('images/' . $image));
        }
    }
}

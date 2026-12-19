<?php

namespace Tests\Feature;

use App\Models\DetectionHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_account_and_detection_but_cannot_save_or_view_history(): void
    {
        $this->get('/account')->assertOk()->assertSee('Daftar');
        $this->get('/upload-gambar')->assertOk();
        $this->post('/save-result')->assertRedirect('/masuk');
        $this->get('/riwayat')->assertOk()->assertSee('Belum masuk ke akun?');
    }

    public function test_user_can_register_and_login_with_name_and_password(): void
    {
        $this->post('/daftar', [
            'name' => 'Siti Tanaman',
            'email' => 'siti@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/account');

        $this->assertDatabaseHas('users', [
            'name' => 'Siti Tanaman',
            'email' => 'siti@example.com',
        ]);

        $this->post('/keluar')->assertRedirect('/');

        $this->post('/masuk', [
            'login' => 'Siti Tanaman',
            'password' => 'password123',
        ])->assertRedirect('/account');

        $this->assertAuthenticated();
    }

    public function test_saved_results_are_owned_by_the_authenticated_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession([
                'result' => [
                    'label' => 'Corn___Healthy',
                    'confidence' => 98.5,
                ],
            ])
            ->post('/save-result')
            ->assertRedirect('/upload-gambar');

        $this->assertDatabaseHas('detection_histories', [
            'user_id' => $user->id,
            'disease_name' => 'Corn - Healthy',
        ]);

        $otherUser = User::factory()->create();
        DetectionHistory::create([
            'user_id' => $otherUser->id,
            'disease_name' => 'Other disease',
            'confidence' => 70,
            'status' => 'Terdeteksi',
        ]);

        $this->get('/riwayat')->assertSee('Corn - Healthy')->assertDontSee('Other disease');
    }
}

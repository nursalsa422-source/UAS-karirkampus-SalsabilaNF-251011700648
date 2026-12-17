<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Lowongan;
use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KarirKampusTest extends TestCase
{
    use RefreshDatabase;

    // 1. Test Login & Redirect
    public function test_user_dapat_login_dan_diarahkan_ke_dashboard_sesuai_role(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect('/dashboard');
    }

    // 2. Test Otorisasi Role (403 Forbidden)
    public function test_pelamar_tidak_bisa_mengakses_halaman_admin(): void
    {
        $pelamar = User::factory()->create(['role' => 'pelamar']);

        $response = $this->actingAs($pelamar)->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    // 3. Test CRUD Admin (Tambah Bidang)
    public function test_admin_dapat_menambahkan_bidang_pekerjaan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post('/admin/bidang', [
            'nama_bidang' => 'Keamanan Siber',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('bidang', [
            'nama_bidang' => 'Keamanan Siber',
        ]);
    }

    // 4. Test Endpoint RESTful API v1
    public function test_api_v1_lowongan_mengembalikan_json_yang_valid(): void
    {
        $user = User::factory()->create(['role' => 'perusahaan']);
        $perusahaan = Perusahaan::create([
            'user_id' => $user->id,
            'nama_perusahaan' => 'PT Uji Coba',
            'alamat' => 'Jakarta',
        ]);
        $bidang = Bidang::create([
            'nama_bidang' => 'Teknologi Informasi',
            'slug' => 'teknologi-informasi',
        ]);

        Lowongan::create([
            'perusahaan_id' => $perusahaan->id,
            'bidang_id' => $bidang->id,
            'judul' => 'Backend Developer Intern',
            'tipe' => 'magang',
            'lokasi' => 'Remote',
            'deskripsi' => 'Menguasai Laravel dan MySQL.',
            'batas_waktu' => now()->addDays(10)->toDateString(),
            'status' => 'buka',
        ]);

        $response = $this->getJson('/api/v1/lowongan');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'judul' => 'Backend Developer Intern',
            ]);
    }

    // 5. Test Aturan Bisnis API: Menutup Lowongan
    public function test_api_dapat_menutup_status_lowongan(): void
    {
        $user = User::factory()->create(['role' => 'perusahaan']);
        $perusahaan = Perusahaan::create([
            'user_id' => $user->id,
            'nama_perusahaan' => 'PT Uji Coba',
            'alamat' => 'Jakarta',
        ]);
        $bidang = Bidang::create([
            'nama_bidang' => 'Desain & Kreatif',
            'slug' => 'desain-kreatif',
        ]);

        $lowongan = Lowongan::create([
            'perusahaan_id' => $perusahaan->id,
            'bidang_id' => $bidang->id,
            'judul' => 'UI/UX Designer',
            'tipe' => 'magang',
            'lokasi' => 'Jakarta Timur',
            'deskripsi' => 'Menguasai Figma.',
            'batas_waktu' => now()->addDays(5)->toDateString(),
            'status' => 'buka',
        ]);

        $response = $this->patchJson("/api/v1/lowongan/{$lowongan->id}/tutup");

        $response->assertStatus(200)
            ->assertJsonFragment(['status' => 'tutup']);

        $this->assertDatabaseHas('lowongan', [
            'id' => $lowongan->id,
            'status' => 'tutup',
        ]);
    }
}
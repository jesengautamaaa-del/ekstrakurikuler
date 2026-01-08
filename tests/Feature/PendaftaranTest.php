<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PendaftaranTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test siswa dapat melihat daftar ekstrakurikuler tersedia
     */
    public function test_siswa_can_view_available_ekstrakurikuler(): void
    {
        $siswa = User::factory()->create([
            'role' => 'siswa',
            'is_active' => true,
        ]);

        $pembina = User::factory()->create([
            'role' => 'pembina',
            'is_active' => true,
        ]);

        $ekstrakurikuler = Ekstrakurikuler::factory()->create([
            'pembina_id' => $pembina->id,
            'is_active' => true,
            'status_pendaftaran' => true,
        ]);

        $response = $this->actingAs($siswa)
            ->get('/siswa/ekstrakurikuler');

        $response->assertStatus(200);
        $response->assertSee($ekstrakurikuler->nama);
    }

    /**
     * Test siswa dapat mendaftar ke ekstrakurikuler
     */
    public function test_siswa_can_register_to_ekstrakurikuler(): void
    {
        $siswa = User::factory()->create([
            'role' => 'siswa',
            'is_active' => true,
        ]);

        $pembina = User::factory()->create([
            'role' => 'pembina',
            'is_active' => true,
        ]);

        $ekstrakurikuler = Ekstrakurikuler::factory()->create([
            'pembina_id' => $pembina->id,
            'is_active' => true,
            'status_pendaftaran' => true,
            'kuota_maksimal' => 10,
        ]);

        $response = $this->actingAs($siswa)
            ->post('/siswa/pendaftaran', [
                'ekstrakurikuler_id' => $ekstrakurikuler->id,
                'alasan' => 'Saya ingin belajar lebih banyak tentang ekstrakurikuler ini',
            ]);

        $response->assertRedirect('/siswa/pendaftaran/status');
        
        $this->assertDatabaseHas('pendaftaran', [
            'siswa_id' => $siswa->id,
            'ekstrakurikuler_id' => $ekstrakurikuler->id,
            'status' => 'pending',
        ]);
    }

    /**
     * Test siswa tidak dapat mendaftar dua kali ke ekstrakurikuler yang sama
     */
    public function test_siswa_cannot_register_twice_to_same_ekstrakurikuler(): void
    {
        $siswa = User::factory()->create([
            'role' => 'siswa',
            'is_active' => true,
        ]);

        $pembina = User::factory()->create([
            'role' => 'pembina',
            'is_active' => true,
        ]);

        $ekstrakurikuler = Ekstrakurikuler::factory()->create([
            'pembina_id' => $pembina->id,
            'is_active' => true,
            'status_pendaftaran' => true,
        ]);

        Pendaftaran::factory()->create([
            'siswa_id' => $siswa->id,
            'ekstrakurikuler_id' => $ekstrakurikuler->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($siswa)
            ->post('/siswa/pendaftaran', [
                'ekstrakurikuler_id' => $ekstrakurikuler->id,
                'alasan' => 'Pendaftaran kedua',
            ]);

        $response->assertSessionHasErrors();
    }

    /**
     * Test siswa tidak dapat mendaftar jika kuota penuh
     */
    public function test_siswa_cannot_register_if_quota_full(): void
    {
        $siswa = User::factory()->create([
            'role' => 'siswa',
            'is_active' => true,
        ]);

        $pembina = User::factory()->create([
            'role' => 'pembina',
            'is_active' => true,
        ]);

        $ekstrakurikuler = Ekstrakurikuler::factory()->create([
            'pembina_id' => $pembina->id,
            'is_active' => true,
            'status_pendaftaran' => true,
            'kuota_maksimal' => 1,
        ]);

        // Isi kuota dengan anggota
        \App\Models\Anggota::factory()->create([
            'siswa_id' => User::factory()->create(['role' => 'siswa'])->id,
            'ekstrakurikuler_id' => $ekstrakurikuler->id,
            'status' => 'active',
        ]);

        $response = $this->actingAs($siswa)
            ->post('/siswa/pendaftaran', [
                'ekstrakurikuler_id' => $ekstrakurikuler->id,
                'alasan' => 'Pendaftaran ke ekstrakurikuler penuh',
            ]);

        $response->assertSessionHasErrors();
    }

    /**
     * Test siswa dapat melihat status pendaftaran
     */
    public function test_siswa_can_view_registration_status(): void
    {
        $siswa = User::factory()->create([
            'role' => 'siswa',
            'is_active' => true,
        ]);

        $pembina = User::factory()->create([
            'role' => 'pembina',
            'is_active' => true,
        ]);

        $ekstrakurikuler = Ekstrakurikuler::factory()->create([
            'pembina_id' => $pembina->id,
        ]);

        Pendaftaran::factory()->create([
            'siswa_id' => $siswa->id,
            'ekstrakurikuler_id' => $ekstrakurikuler->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($siswa)
            ->get('/siswa/pendaftaran/status');

        $response->assertStatus(200);
        $response->assertSee('Pending');
    }
}

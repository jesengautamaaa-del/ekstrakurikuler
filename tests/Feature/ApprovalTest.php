<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;
use App\Models\Anggota;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApprovalTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test pembina dapat melihat daftar pendaftaran
     */
    public function test_pembina_can_view_pendaftaran_list(): void
    {
        $pembina = User::factory()->create([
            'role' => 'pembina',
            'is_active' => true,
        ]);

        $siswa = User::factory()->create([
            'role' => 'siswa',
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

        $response = $this->actingAs($pembina)
            ->get('/pembina/pendaftaran');

        $response->assertStatus(200);
        $response->assertSee($siswa->name);
    }

    /**
     * Test pembina dapat menyetujui pendaftaran
     */
    public function test_pembina_can_approve_pendaftaran(): void
    {
        $pembina = User::factory()->create([
            'role' => 'pembina',
            'is_active' => true,
        ]);

        $siswa = User::factory()->create([
            'role' => 'siswa',
            'is_active' => true,
        ]);

        $ekstrakurikuler = Ekstrakurikuler::factory()->create([
            'pembina_id' => $pembina->id,
        ]);

        $pendaftaran = Pendaftaran::factory()->create([
            'siswa_id' => $siswa->id,
            'ekstrakurikuler_id' => $ekstrakurikuler->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($pembina)
            ->post("/pembina/pendaftaran/{$pendaftaran->id}/approve", [
                'status' => 'approved',
                'catatan_pembina' => 'Selamat bergabung!',
            ]);

        $response->assertRedirect('/pembina/pendaftaran');

        $this->assertDatabaseHas('pendaftaran', [
            'id' => $pendaftaran->id,
            'status' => 'approved',
        ]);

        // Pastikan anggota baru dibuat
        $this->assertDatabaseHas('anggota', [
            'siswa_id' => $siswa->id,
            'ekstrakurikuler_id' => $ekstrakurikuler->id,
            'status' => 'active',
        ]);
    }

    /**
     * Test pembina dapat menolak pendaftaran
     */
    public function test_pembina_can_reject_pendaftaran(): void
    {
        $pembina = User::factory()->create([
            'role' => 'pembina',
            'is_active' => true,
        ]);

        $siswa = User::factory()->create([
            'role' => 'siswa',
            'is_active' => true,
        ]);

        $ekstrakurikuler = Ekstrakurikuler::factory()->create([
            'pembina_id' => $pembina->id,
        ]);

        $pendaftaran = Pendaftaran::factory()->create([
            'siswa_id' => $siswa->id,
            'ekstrakurikuler_id' => $ekstrakurikuler->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($pembina)
            ->post("/pembina/pendaftaran/{$pendaftaran->id}/approve", [
                'status' => 'rejected',
                'catatan_pembina' => 'Maaf, kuota sudah penuh.',
            ]);

        $response->assertRedirect('/pembina/pendaftaran');

        $this->assertDatabaseHas('pendaftaran', [
            'id' => $pendaftaran->id,
            'status' => 'rejected',
        ]);

        // Pastikan anggota tidak dibuat
        $this->assertDatabaseMissing('anggota', [
            'siswa_id' => $siswa->id,
            'ekstrakurikuler_id' => $ekstrakurikuler->id,
        ]);
    }

    /**
     * Test pembina tidak dapat approve pendaftaran yang bukan miliknya
     */
    public function test_pembina_cannot_approve_other_pembina_pendaftaran(): void
    {
        $pembina1 = User::factory()->create([
            'role' => 'pembina',
            'is_active' => true,
        ]);

        $pembina2 = User::factory()->create([
            'role' => 'pembina',
            'is_active' => true,
        ]);

        $siswa = User::factory()->create([
            'role' => 'siswa',
            'is_active' => true,
        ]);

        $ekstrakurikuler = Ekstrakurikuler::factory()->create([
            'pembina_id' => $pembina1->id,
        ]);

        $pendaftaran = Pendaftaran::factory()->create([
            'siswa_id' => $siswa->id,
            'ekstrakurikuler_id' => $ekstrakurikuler->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($pembina2)
            ->post("/pembina/pendaftaran/{$pendaftaran->id}/approve", [
                'status' => 'approved',
            ]);

        $response->assertStatus(403);
    }
}

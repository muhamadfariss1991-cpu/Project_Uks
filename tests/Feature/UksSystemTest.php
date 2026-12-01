<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Database\Seeders\SiswaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UksSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_and_crud_forms_are_available_without_login(): void
    {
        $this->get('/dashboard')->assertOk();
        $this->get('/siswas')->assertOk();
        $this->get('/siswas/create')->assertOk();
        $this->get('/obats')->assertOk();
        $this->get('/obats/create')->assertOk();
        $this->get('/kunjungans')->assertOk();
        $this->get('/kunjungans/create')->assertOk();
    }

    public function test_kunjungan_form_allows_typing_to_search_registered_students_and_medicine(): void
    {
        Siswa::create([
            'nis' => '2025098',
            'nama' => 'Ihsan Fakot',
            'kelas' => 'X PPLG 1',
            'jenis_kelamin' => 'L',
        ]);
        Obat::create([
            'kode_obat' => 'OBT-098',
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Analgesik & Antipiretik',
            'stok' => 5,
            'satuan' => 'Tablet',
        ]);

        $this->get('/kunjungans/create')
            ->assertOk()
            ->assertSee('Ihsan Fakot')
            ->assertSee('Paracetamol')
            ->assertSee('placeholder="Ketik NIS atau nama siswa..."', false)
            ->assertSee('placeholder="Ketik nama obat..."', false)
            ->assertSee('name="siswa_id"', false)
            ->assertSee('name="obat_id"', false)
            ->assertSee('data-display="2025098 — Ihsan Fakot (X PPLG 1)"', false)
            ->assertSee('data-display="Paracetamol (Stok: 5 Tablet)"', false);
    }

    public function test_siswa_seeder_includes_ihsan_fakot(): void
    {
        $this->seed(SiswaSeeder::class);

        $this->assertDatabaseHas('siswas', [
            'nis' => '2025011',
            'nama' => 'Ihsan Fakot',
        ]);
    }

    public function test_siswa_crud_with_validation_and_search_without_login(): void
    {
        // Validation failure
        $this->post('/siswas', [
            'nis' => '',
            'nama' => '',
        ])->assertSessionHasErrors(['nis', 'nama', 'kelas', 'jenis_kelamin']);

        // Store
        $this->post('/siswas', [
            'nis' => '2025099',
            'nama' => 'Rina Kartika',
            'kelas' => 'XI PPLG 1',
            'jenis_kelamin' => 'P',
            'no_telp' => '08123456789',
            'riwayat_alergi' => 'Alergi dingin',
        ])->assertRedirect(route('siswas.index'));

        $siswa = Siswa::where('nis', '2025099')->firstOrFail();

        $editResponse = $this->get("/siswas/{$siswa->id}/edit")->assertOk();
        $this->assertStringStartsWith('<!DOCTYPE html>', $editResponse->getContent());

        // Search & Show
        $this->get('/siswas?q=Rina')->assertOk()->assertSee('Rina Kartika');
        $this->get("/siswas/{$siswa->id}")->assertOk()->assertSee('Alergi dingin');

        // Update
        $this->put("/siswas/{$siswa->id}", [
            'nis' => '2025099',
            'nama' => 'Rina Kartika Putri',
            'kelas' => 'XII PPLG 1',
            'jenis_kelamin' => 'P',
        ])->assertRedirect(route('siswas.index'));

        $this->assertDatabaseHas('siswas', ['id' => $siswa->id, 'nama' => 'Rina Kartika Putri']);

        // Delete
        $this->delete("/siswas/{$siswa->id}")->assertRedirect(route('siswas.index'));
        $this->assertDatabaseMissing('siswas', ['id' => $siswa->id]);
    }

    public function test_obat_crud_with_image_upload_without_login(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('paracetamol.jpg', 300, 300);

        $this->post('/obats', [
            'kode_obat' => 'OBT-900',
            'nama_obat' => 'Paracetamol Sirup',
            'kategori' => 'Analgesik & Antipiretik',
            'stok' => 15,
            'satuan' => 'Botol',
            'gambar' => $file,
        ])->assertRedirect(route('obats.index'));

        $obat = Obat::where('kode_obat', 'OBT-900')->firstOrFail();
        $this->assertNotNull($obat->gambar);
        Storage::disk('public')->assertExists($obat->gambar);

        $editResponse = $this->get("/obats/{$obat->id}/edit")->assertOk();
        $this->assertStringStartsWith('<!DOCTYPE html>', $editResponse->getContent());

        $oldPath = $obat->gambar;
        $newFile = UploadedFile::fake()->image('paracetamol-new.png', 300, 300);

        $this->put("/obats/{$obat->id}", [
            'kode_obat' => 'OBT-900',
            'nama_obat' => 'Paracetamol Sirup Anak',
            'kategori' => 'Analgesik & Antipiretik',
            'stok' => 25,
            'satuan' => 'Botol',
            'gambar' => $newFile,
        ])->assertRedirect(route('obats.index'));

        $obat->refresh();
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($obat->gambar);

        $currentPath = $obat->gambar;
        $this->delete("/obats/{$obat->id}")->assertRedirect(route('obats.index'));
        Storage::disk('public')->assertMissing($currentPath);
        $this->assertDatabaseMissing('obats', ['id' => $obat->id]);
    }

    public function test_kunjungan_crud_relations_stock_sync_and_exports_without_login(): void
    {
        $siswa = Siswa::create([
            'nis' => '2025010',
            'nama' => 'Dina Melati',
            'kelas' => 'X TKJ 2',
            'jenis_kelamin' => 'P',
        ]);

        $obat = Obat::create([
            'kode_obat' => 'OBT-101',
            'nama_obat' => 'Antasida',
            'kategori' => 'Pencernaan',
            'stok' => 10,
            'satuan' => 'Tablet',
        ]);

        // Insufficient stock validation
        $this->post('/kunjungans', [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => now()->format('Y-m-d\TH:i'),
            'keluhan' => 'Sakit maag',
            'jumlah_obat' => 50,
            'status' => 'Ditangani',
        ])->assertSessionHasErrors('jumlah_obat');

        // Store kunjungan (stock 10 -> 8)
        $this->post('/kunjungans', [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => now()->format('Y-m-d\TH:i'),
            'keluhan' => 'Nyeri lambung dan mual',
            'tindakan' => 'Diberi Antasida 2 tablet',
            'jumlah_obat' => 2,
            'status' => 'Istirahat di UKS',
        ])->assertRedirect(route('kunjungans.index'));

        $this->assertEquals(8, $obat->fresh()->stok);

        $kunjungan = Kunjungan::firstOrFail();
        $this->assertNull($kunjungan->user_id);
        $this->assertTrue($kunjungan->siswa->is($siswa));
        $this->assertTrue($kunjungan->obat->is($obat));
        $this->assertTrue($siswa->kunjungans->contains($kunjungan));
        $this->assertTrue($obat->kunjungans->contains($kunjungan));

        $editResponse = $this->get("/kunjungans/{$kunjungan->id}/edit")->assertOk();
        $this->assertStringStartsWith('<!DOCTYPE html>', $editResponse->getContent());

        // Filter & Export PDF / Excel
        $this->get('/kunjungans?q=Melati&status=Istirahat+di+UKS')
            ->assertOk()
            ->assertSee('Dina Melati');

        $pdfResponse = $this->get('/kunjungans/export/pdf');
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        $excelResponse = $this->get('/kunjungans/export/excel');
        $excelResponse->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $excelResponse->headers->get('content-type')
        );

        // Update kunjungan jumlah_obat 2 -> 4 (stock 8 + 2 - 4 = 6)
        $this->put("/kunjungans/{$kunjungan->id}", [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => now()->format('Y-m-d\TH:i'),
            'keluhan' => 'Nyeri lambung berlanjut',
            'jumlah_obat' => 4,
            'status' => 'Pulang',
        ])->assertRedirect(route('kunjungans.index'));

        $this->assertEquals(6, $obat->fresh()->stok);

        // Destroy kunjungan restores stock (6 + 4 = 10)
        $this->delete("/kunjungans/{$kunjungan->id}")
            ->assertRedirect(route('kunjungans.index'));

        $this->assertEquals(10, $obat->fresh()->stok);
    }
}

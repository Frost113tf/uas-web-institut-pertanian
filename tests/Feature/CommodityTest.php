<?php

namespace Tests\Feature;

use App\Enums\CommodityCategory;
use App\Enums\GrowthStatus;
use App\Models\Commodity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CommodityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
        $this->actingAs(User::factory()->create());
    }

    private function validData(array $changes = []): array
    {
        return [
            'name' => 'Padi Ciherang',
            'category' => 'pangan',
            'garden_block' => 'A-03',
            'growth_status' => 'siap_panen',
            'description' => 'Petak contoh.',
            'is_published' => '1',
            ...$changes,
        ];
    }

    public function test_t04_editor_dapat_menambah_komoditas_dengan_slug(): void
    {
        $this->post('/admin/komoditas', $this->validData())
            ->assertRedirect('/admin/komoditas')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('commodities', [
            'name' => 'Padi Ciherang',
            'slug' => 'padi-ciherang',
            'growth_status' => 'siap_panen',
            'is_published' => true,
        ]);
    }

    #[DataProvider('invalidData')]
    public function test_t05_data_tidak_valid_ditolak(string $field, array $changes): void
    {
        $this->post('/admin/komoditas', $this->validData($changes))->assertSessionHasErrors($field);

        $this->assertDatabaseEmpty('commodities');
    }

    public static function invalidData(): array
    {
        return [
            'nama kosong' => ['name', ['name' => '']],
            'nama lebih dari 150 karakter' => ['name', ['name' => str_repeat('a', 151)]],
            'kategori tidak dikenal' => ['category', ['category' => 'ikan']],
            'status tidak dikenal' => ['growth_status', ['growth_status' => 'layu']],
            'blok kosong' => ['garden_block', ['garden_block' => '']],
            'luas negatif' => ['area_m2', ['area_m2' => '-5']],
            'panen sebelum tanam' => ['harvest_estimate_at', ['planted_at' => '2026-12-10', 'harvest_estimate_at' => '2026-12-09']],
            'prodi tidak ada' => ['study_program_id', ['study_program_id' => '99']],
            'deskripsi kosong' => ['description', ['description' => '']],
            'foto bukan gambar' => ['image', ['image' => UploadedFile::fake()->create('foto.pdf', 10, 'application/pdf')]],
            'foto lebih dari 2 MB' => ['image', ['image' => UploadedFile::fake()->image('foto.jpg')->size(2049)]],
        ];
    }

    public function test_batas_yang_diizinkan_diterima(): void
    {
        $this->post('/admin/komoditas', $this->validData([
            'area_m2' => '0',
            'planted_at' => '2026-12-10',
            'harvest_estimate_at' => '2026-12-10',
            'image' => UploadedFile::fake()->image('foto.webp')->size(2048),
        ]))->assertSessionHasNoErrors();

        $this->post('/admin/komoditas', $this->validData(['harvest_estimate_at' => '2026-12-10']))->assertSessionHasNoErrors();

        $this->assertDatabaseCount('commodities', 2);
    }

    public function test_pesan_kesalahan_berbahasa_indonesia(): void
    {
        $this->post('/admin/komoditas', $this->validData(['name' => '', 'area_m2' => '-5']))
            ->assertSessionHasErrors(['name' => 'Nama wajib diisi.', 'area_m2' => 'Luas tanam minimal 0.']);
    }

    public function test_t06_nama_yang_sama_mendapat_slug_berbeda(): void
    {
        $this->post('/admin/komoditas', $this->validData());
        $this->post('/admin/komoditas', $this->validData());

        $this->assertSame(['padi-ciherang', 'padi-ciherang-2'], Commodity::orderBy('id')->pluck('slug')->all());
    }

    public function test_t07_pencarian_dan_filter_hanya_menampilkan_yang_cocok(): void
    {
        Commodity::factory()->create(['name' => 'Padi Ciherang', 'latin_name' => 'Oryza sativa', 'growth_status' => GrowthStatus::SiapPanen]);
        Commodity::factory()->create(['name' => 'Padi Gogo', 'variety' => 'Inpago 8']);
        Commodity::factory()->create(['name' => 'Cabai Rawit', 'category' => CommodityCategory::Hortikultura]);

        $this->get('/komoditas?q=PADI')->assertSee('Padi Ciherang')->assertSee('Padi Gogo')->assertDontSee('Cabai Rawit');
        $this->get('/komoditas?q=oryza')->assertSee('Padi Ciherang')->assertDontSee('Padi Gogo');
        $this->get('/komoditas?q=inpago')->assertSee('Padi Gogo')->assertDontSee('Padi Ciherang');
        $this->get('/komoditas?kategori=hortikultura')->assertSee('Cabai Rawit')->assertDontSee('Padi Gogo');
        $this->get('/komoditas?q=padi&kategori=pangan&status=siap_panen')->assertSee('Padi Ciherang')->assertDontSee('Padi Gogo');
    }

    public function test_t08_komoditas_draf_tidak_tampil_di_publik(): void
    {
        Commodity::factory()->create(['name' => 'Vanili Draf', 'is_published' => false]);

        $this->get('/')->assertDontSee('Vanili Draf');
        $this->get('/komoditas')->assertDontSee('Vanili Draf');
        $this->get('/komoditas/vanili-draf')->assertNotFound();
        $this->get('/admin/komoditas')->assertSee('Vanili Draf')->assertSee('Draf');
    }

    public function test_slug_tetap_saat_nama_diubah(): void
    {
        $commodity = Commodity::factory()->create();

        $this->get("/admin/komoditas/{$commodity->id}/ubah")->assertOk()->assertSee('Padi Ciherang');
        $this->put("/admin/komoditas/{$commodity->id}", $this->validData(['name' => 'Padi Baru', 'is_published' => '0']))
            ->assertRedirect('/admin/komoditas');

        $commodity->refresh();
        $this->assertSame('Padi Baru', $commodity->name);
        $this->assertSame('padi-ciherang', $commodity->slug);
        $this->assertFalse($commodity->is_published);
    }

    public function test_foto_lama_dihapus_saat_diganti_dan_saat_data_dihapus(): void
    {
        $this->post('/admin/komoditas', $this->validData(['image' => UploadedFile::fake()->image('satu.jpg')]));
        $commodity = Commodity::first();
        $first = $commodity->image_path;
        Storage::assertExists($first);

        // Menyimpan tanpa memilih foto baru tidak menghapus foto yang ada.
        $this->put("/admin/komoditas/{$commodity->id}", $this->validData());
        Storage::assertExists($first);

        $this->put("/admin/komoditas/{$commodity->id}", $this->validData(['image' => UploadedFile::fake()->image('dua.png')]));
        $second = $commodity->refresh()->image_path;
        $this->assertNotSame($first, $second);
        Storage::assertMissing($first);
        Storage::assertExists($second);

        $this->delete("/admin/komoditas/{$commodity->id}")->assertRedirect('/admin/komoditas');
        Storage::assertMissing($second);
        $this->assertDatabaseEmpty('commodities');
    }

    public function test_daftar_admin_dapat_dicari_dan_dibagi_sepuluh_baris(): void
    {
        Commodity::factory()->count(11)->create();
        Commodity::factory()->create(['name' => 'Karet', 'garden_block' => 'D-02']);

        $this->assertCount(10, $this->get('/admin/komoditas')->viewData('commodities'));
        $this->get('/admin/komoditas?q=d-02')->assertSee('Karet')->assertDontSee('Padi Ciherang');
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('publicPages')]
    public function test_halaman_publik_terbuka(string $url, string $text): void
    {
        $this->get($url)->assertOk()->assertSee($text);
    }

    public static function publicPages(): array
    {
        return [
            'P-01 beranda' => ['/', 'Lihat komoditas kebun'],
            'P-02 profil' => ['/profil', 'Misi'],
            'P-03 daftar berita' => ['/berita', '6 berita'],
            'P-04 detail berita' => ['/berita/panen-perdana-padi-ciherang-di-petak-a-03', '18 Desember 2026'],
            'P-05 daftar pengumuman' => ['/pengumuman', 'Berlaku sampai'],
            'P-06 detail pengumuman' => ['/pengumuman/layanan-uji-sampel-tanah-untuk-kelompok-tani-mitra', 'Diterbitkan 9 Desember 2026'],
            'P-07 program studi' => ['/program-studi', 'Agribisnis Pedesaan'],
            'P-08 detail program studi' => ['/program-studi/agroteknologi', 'Dr. Ir. Siti Aminah, M.Si.'],
            'P-09 fasilitas' => ['/fasilitas', 'Rumah Kaca Pembibitan'],
            'P-10 katalog komoditas' => ['/komoditas', '16 komoditas'],
            'P-11 detail komoditas' => ['/komoditas/padi-ciherang', '1.200 m²'],
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
        $this->seed();

        // Masa berlaku pengumuman bergantung pada tanggal, jadi tanggalnya dikunci.
        $this->travelTo('2026-12-25 10:00');
    }

    public function test_pencarian_tidak_membedakan_huruf_dan_dapat_digabung_dengan_filter(): void
    {
        $this->get('/komoditas?q=ORYZA')->assertSee('Padi Ciherang')->assertSee('1 komoditas');

        $this->get('/komoditas?kategori=hortikultura&status=siap_panen')
            ->assertSee('Tomat Dataran Rendah')
            ->assertDontSee('Cabai Rawit')
            ->assertDontSee('Padi Ciherang');

        $this->get('/komoditas?q=tidak-ada')->assertSee('Tidak ada komoditas yang cocok');
    }

    public function test_filter_terbawa_saat_pindah_halaman(): void
    {
        $response = $this->get('/komoditas?q=a')->assertOk();

        $this->assertStringContainsString('q=a', $response->viewData('commodities')->url(2));
        $this->get('/komoditas?page=2')->assertSee('Temulawak')->assertDontSee('Cabai Rawit');
    }

    public function test_nilai_filter_yang_tidak_dikenal_diabaikan(): void
    {
        $this->get('/komoditas?kategori=ngawur&status[]=x&q[]=y')->assertOk()->assertSee('16 komoditas');
    }

    public function test_slug_yang_tidak_ada_menghasilkan_404(): void
    {
        foreach (['berita', 'pengumuman', 'program-studi', 'komoditas'] as $section) {
            $this->get("/{$section}/tidak-ada")->assertNotFound()->assertSee('Halaman tidak ditemukan');
        }
    }

    public function test_berita_dengan_tanggal_terbit_di_masa_depan_belum_tampil(): void
    {
        $this->travelTo('2026-12-10');

        $this->get('/berita')->assertDontSee('Panen Perdana Padi Ciherang');
        $this->get('/berita/panen-perdana-padi-ciherang-di-petak-a-03')->assertNotFound();
    }

    public function test_pengumuman_yang_berakhir_hanya_terbuka_lewat_tautan_langsung(): void
    {
        $title = 'Penyesuaian Jam Kunjungan Kebun Percobaan Bulan November';

        $this->get('/')->assertDontSee($title);
        $this->get('/pengumuman')->assertDontSee($title);
        $this->get('/pengumuman/penyesuaian-jam-kunjungan-kebun-percobaan-bulan-november')
            ->assertOk()
            ->assertSee('Sudah berakhir');
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_t01_editor_mendapat_403_di_halaman_pengguna(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/pengguna')->assertForbidden();
    }

    public function test_t02_admin_dapat_membuka_halaman_pengguna(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/admin/pengguna')->assertOk();
    }

    public function test_t03_pengunjung_diarahkan_ke_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->post('/admin/komoditas')->assertRedirect('/login');
    }

    #[DataProvider('sharedModules')]
    public function test_modul_bersama_terbuka_untuk_editor_dan_admin(string $url): void
    {
        $this->actingAs(User::factory()->create())->get($url)->assertOk();
        $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
    }

    public static function sharedModules(): array
    {
        return [
            ['/admin'],
            ['/admin/berita'], ['/admin/berita/tambah'],
            ['/admin/pengumuman'], ['/admin/pengumuman/tambah'],
            ['/admin/komoditas'], ['/admin/komoditas/tambah'],
        ];
    }

    #[DataProvider('adminModules')]
    public function test_modul_admin_menolak_editor(string $method, string $url): void
    {
        $this->actingAs(User::factory()->create())->call($method, $url)->assertForbidden();
    }

    public static function adminModules(): array
    {
        return [
            ['GET', '/admin/program-studi'], ['GET', '/admin/program-studi/tambah'], ['POST', '/admin/program-studi'],
            ['GET', '/admin/fasilitas'], ['GET', '/admin/fasilitas/tambah'], ['POST', '/admin/fasilitas'],
            ['GET', '/admin/pengaturan'], ['PUT', '/admin/pengaturan'],
            ['GET', '/admin/pengguna/tambah'], ['POST', '/admin/pengguna'], ['DELETE', '/admin/pengguna/1'],
        ];
    }

    public function test_menu_editor_tidak_memuat_modul_admin(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')
            ->assertSee(route('admin.komoditas.index'))
            ->assertDontSee(route('admin.pengguna.index'))
            ->assertDontSee(route('admin.pengaturan.edit'));
    }
}

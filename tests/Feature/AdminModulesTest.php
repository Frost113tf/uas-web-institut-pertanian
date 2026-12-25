<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Announcement;
use App\Models\Commodity;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminModulesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
        $this->admin = User::factory()->admin()->create();
        $this->actingAs($this->admin);
    }

    public function test_crud_berita(): void
    {
        $data = ['title' => 'Panen Raya', 'excerpt' => 'Ringkas.', 'body' => 'Isi.', 'is_published' => '1'];

        $this->post('/admin/berita', [...$data, 'image' => UploadedFile::fake()->image('a.jpg')])->assertRedirect('/admin/berita');
        $post = Post::first();
        $this->assertSame($this->admin->id, $post->user_id);
        $this->assertNotNull($post->published_at);
        Storage::assertExists($post->image_path);
        $this->get('/berita/panen-raya')->assertOk()->assertSee($this->admin->name);

        $this->get("/admin/berita/{$post->id}/ubah")->assertOk();
        $this->put("/admin/berita/{$post->id}", [...$data, 'title' => 'Panen Kedua', 'is_published' => '0'])->assertRedirect('/admin/berita');
        $this->get('/berita/panen-raya')->assertNotFound();
        $this->get('/admin/berita')->assertSee('Panen Kedua')->assertSee('Draf');

        $this->delete("/admin/berita/{$post->id}")->assertRedirect('/admin/berita');
        $this->assertDatabaseEmpty('posts');
    }

    public function test_crud_pengumuman(): void
    {
        $data = ['title' => 'Jadwal PKL', 'body' => 'Isi.', 'is_published' => '1', 'published_at' => '2026-12-01T08:00', 'expires_at' => '2027-01-20T23:59'];

        $this->post('/admin/pengumuman', [...$data, 'expires_at' => '2026-11-30T08:00'])->assertSessionHasErrors('expires_at');
        $this->post('/admin/pengumuman', $data)->assertRedirect('/admin/pengumuman');
        $announcement = Announcement::first();
        $this->assertSame('2027-01-20 23:59', $announcement->expires_at->format('Y-m-d H:i'));

        $this->get("/admin/pengumuman/{$announcement->id}/ubah")->assertOk()->assertSee('2027-01-20T23:59');
        $this->put("/admin/pengumuman/{$announcement->id}", [...$data, 'expires_at' => ''])->assertRedirect('/admin/pengumuman');
        $this->assertNull($announcement->refresh()->expires_at);

        $this->delete("/admin/pengumuman/{$announcement->id}");
        $this->assertDatabaseEmpty('announcements');
    }

    public function test_crud_program_studi_dan_komoditas_tetap_ada_saat_prodi_dihapus(): void
    {
        $data = ['name' => 'Agroteknologi', 'level' => 'Sarjana (S1)', 'accreditation' => 'Baik', 'head_name' => 'Dr. Aminah', 'description' => 'Isi.'];

        $this->post('/admin/program-studi', $data)->assertRedirect('/admin/program-studi');
        $studyProgram = StudyProgram::first();
        $commodity = Commodity::factory()->create(['study_program_id' => $studyProgram->id]);
        $this->get('/program-studi/agroteknologi')->assertSee('Padi Ciherang');

        $this->get("/admin/program-studi/{$studyProgram->id}/ubah")->assertOk();
        $this->put("/admin/program-studi/{$studyProgram->id}", [...$data, 'accreditation' => 'Unggul']);
        $this->get('/admin/program-studi')->assertSee('Unggul');

        $this->delete("/admin/program-studi/{$studyProgram->id}");
        $this->assertNull($commodity->refresh()->study_program_id);
        $this->get('/komoditas/padi-ciherang')->assertOk();
    }

    public function test_crud_fasilitas_mengikuti_urutan_tampil(): void
    {
        $this->post('/admin/fasilitas', ['name' => 'Perpustakaan', 'description' => 'Isi.', 'sort_order' => '2'])->assertRedirect('/admin/fasilitas');
        $this->post('/admin/fasilitas', ['name' => 'Rumah Kaca', 'description' => 'Isi.', 'sort_order' => '1']);
        $this->get('/fasilitas')->assertSeeInOrder(['Rumah Kaca', 'Perpustakaan']);

        $facility = Facility::firstWhere('name', 'Perpustakaan');
        $this->get("/admin/fasilitas/{$facility->id}/ubah")->assertOk();
        $this->put("/admin/fasilitas/{$facility->id}", ['name' => 'Perpustakaan', 'description' => 'Isi.', 'sort_order' => '0']);
        $this->get('/fasilitas')->assertSeeInOrder(['Perpustakaan', 'Rumah Kaca']);

        $this->delete("/admin/fasilitas/{$facility->id}");
        $this->assertDatabaseCount('facilities', 1);
    }

    public function test_pengaturan_situs_tampil_di_halaman_publik(): void
    {
        $data = array_fill_keys(Setting::KEYS, 'Teks baru');
        $data['email'] = 'baru@contoh.test';

        $this->get('/admin/pengaturan')->assertOk();
        $this->put('/admin/pengaturan', [...$data, 'email' => 'bukan-email'])->assertSessionHasErrors('email');
        $this->put('/admin/pengaturan', $data)->assertRedirect('/admin/pengaturan');

        $this->get('/')->assertSee('Teks baru')->assertSee('baru@contoh.test');
    }

    public function test_crud_pengguna(): void
    {
        $data = ['name' => 'Staf Kebun', 'email' => 'Staf@Contoh.test', 'role' => 'editor', 'password' => 'rahasia-uji', 'password_confirmation' => 'rahasia-uji'];

        $this->post('/admin/pengguna', [...$data, 'password_confirmation' => 'beda'])->assertSessionHasErrors('password');
        $this->post('/admin/pengguna', $data)->assertRedirect('/admin/pengguna');
        $user = User::firstWhere('email', 'staf@contoh.test');
        $this->assertTrue(Hash::check('rahasia-uji', $user->password));
        $this->post('/admin/pengguna', $data)->assertSessionHasErrors('email');

        // Password yang dikosongkan tidak mengganti password lama.
        $this->get("/admin/pengguna/{$user->id}/ubah")->assertOk();
        $this->put("/admin/pengguna/{$user->id}", ['name' => 'Staf Kebun', 'email' => 'staf@contoh.test', 'role' => 'admin', 'password' => '']);
        $user->refresh();
        $this->assertSame(UserRole::Admin, $user->role);
        $this->assertTrue(Hash::check('rahasia-uji', $user->password));
    }

    public function test_konten_tetap_ada_saat_penulisnya_dihapus(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $this->delete("/admin/pengguna/{$user->id}")->assertSessionHas('success');

        $this->assertNull($post->refresh()->user_id);
        $this->get("/berita/{$post->slug}")->assertOk();
    }

    public function test_admin_tidak_dapat_menghapus_atau_menurunkan_akun_sendiri(): void
    {
        $url = "/admin/pengguna/{$this->admin->id}";

        $this->delete($url)->assertSessionHas('error');
        $this->put($url, ['name' => 'Admin', 'email' => $this->admin->email, 'role' => 'editor'])->assertSessionHasErrors('role');

        $this->assertSame(UserRole::Admin, $this->admin->refresh()->role);
    }

    public function test_isi_dari_pengguna_di_escape(): void
    {
        Post::factory()->create(['body' => '<script>alert(1)</script>']);

        $this->get('/berita/panen-raya')->assertDontSee('<script>alert(1)</script>', false);
    }
}

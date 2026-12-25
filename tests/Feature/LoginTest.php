<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_lalu_logout(): void
    {
        $user = User::factory()->create(['email' => 'editor@contoh.test']);

        $this->get('/login')->assertOk();
        $this->post('/login', ['email' => 'Editor@Contoh.test', 'password' => 'password'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
        $this->get('/login')->assertRedirect('/admin');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_pesan_gagal_sama_untuk_email_dan_password_yang_salah(): void
    {
        User::factory()->create(['email' => 'editor@contoh.test']);
        $message = ['email' => 'Email atau password tidak sesuai.'];

        $this->post('/login', ['email' => 'editor@contoh.test', 'password' => 'salah'])->assertSessionHasErrors($message);
        $this->post('/login', ['email' => 'tidak-ada@contoh.test', 'password' => 'salah'])->assertSessionHasErrors($message);
        $this->assertGuest();
    }

    public function test_login_ditahan_setelah_lima_kali_gagal_dalam_satu_menit(): void
    {
        User::factory()->create(['email' => 'editor@contoh.test']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'editor@contoh.test', 'password' => 'salah']);
        }

        $this->post('/login', ['email' => 'editor@contoh.test', 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post('/login', ['email' => 'editor@contoh.test', 'password' => 'password'])->assertRedirect('/admin');
    }

    public function test_tidak_ada_pendaftaran_akun(): void
    {
        $this->get('/register')->assertNotFound();
    }
}

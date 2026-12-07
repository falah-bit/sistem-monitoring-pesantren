<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('admin|127.0.0.1');
    }

    public function test_login_berhasil_dengan_username_dan_password(): void
    {
        User::factory()->create([
            'username' => 'admin',
            'nama' => 'Admin Test',
            'password' => '123',
        ]);

        $this->post('/login', [
            'username' => 'admin',
            'password' => '123',
        ])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }

    public function test_password_salah_menampilkan_pesan_login_gagal(): void
    {
        User::factory()->create([
            'username' => 'admin',
            'password' => '123',
        ]);

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'salah',
        ])->assertSessionHasErrors('username', 'Login gagal, periksa kembali username dan password');

        $this->assertGuest();
    }

    public function test_username_tidak_ditemukan_menampilkan_pesan_yang_sama(): void
    {
        $this->post('/login', [
            'username' => 'tidakada',
            'password' => 'salah',
        ])->assertSessionHasErrors('username', 'Login gagal, periksa kembali username dan password');

        $this->assertGuest();
    }

    public function test_login_dibatasi_setelah_lima_kali_gagal(): void
    {
        User::factory()->create([
            'username' => 'admin',
            'password' => '123',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'username' => 'admin',
                'password' => 'salah',
            ]);
        }

        $this->post('/login', [
            'username' => 'admin',
            'password' => '123',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }
}

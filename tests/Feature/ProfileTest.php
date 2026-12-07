<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_profile_dapat_dibuka(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Update Password')
            ->assertDontSee('Delete Account');
    }

    public function test_user_dan_admin_tidak_dapat_menghapus_akunnya_sendiri_lewat_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->delete('/profile', ['password' => 'password'])
            ->assertMethodNotAllowed();

        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_password_profile_dapat_diperbarui(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password-lama'),
        ]);

        $this->actingAs($user)
            ->put('/password', [
                'current_password' => 'password-lama',
                'password' => 'password-baru-123',
                'password_confirmation' => 'password-baru-123',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('password-baru-123', $user->fresh()->password));
    }
}

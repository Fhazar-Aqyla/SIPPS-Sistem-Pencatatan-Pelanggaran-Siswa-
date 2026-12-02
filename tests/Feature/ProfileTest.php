<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_and_update_profile(): void
    {
        $user = User::factory()->create([
            'name' => 'Guru BK SMK PGRI Telagasari',
            'email' => 'gurubk@smkpgritelagasari.sch.id',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($user)
            ->get('/profile')
            ->assertStatus(200)
            ->assertSee('Profile Guru')
            ->assertSee('Guru BK SMK PGRI Telagasari');

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => 'Guru BK SMK PGRI Telagasari, S.Pd.',
                'email' => 'gurubk.baru@smkpgritelagasari.sch.id',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Guru BK SMK PGRI Telagasari, S.Pd.',
            'email' => 'gurubk.baru@smkpgritelagasari.sch.id',
        ]);
    }

    public function test_authenticated_user_can_update_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($user)
            ->put('/profile/password', [
                'current_password' => 'password123',
                'password' => 'newsecret123',
                'password_confirmation' => 'newsecret123',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('newsecret123', $user->fresh()->password));
    }
}

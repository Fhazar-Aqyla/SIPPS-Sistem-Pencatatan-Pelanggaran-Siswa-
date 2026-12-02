<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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

    public function test_authenticated_user_can_update_profile_photo_and_logout_is_at_bottom(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'name' => 'Guru BK SMK PGRI Telagasari',
            'email' => 'gurubk@smkpgritelagasari.sch.id',
            'foto' => 'images/app/avatar-anggia.png',
        ]);

        $pageResponse = $this->actingAs($user)->get('/profile');
        $pageResponse->assertStatus(200)
            ->assertSeeInOrder(['Update Password', 'Log Out']);

        $firstPhoto = UploadedFile::fake()->image('avatar-1.jpg', 200, 200);

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'foto' => $firstPhoto,
            ])
            ->assertRedirect();

        $firstPath = $user->fresh()->foto;
        $this->assertNotNull($firstPath);
        $this->assertStringStartsWith('avatars/', $firstPath);
        Storage::disk('public')->assertExists($firstPath);

        // Updating name/email without a new photo preserves existing photo
        $this->actingAs($user)
            ->patch('/profile', [
                'name' => 'Guru BK Telagasari',
                'email' => $user->email,
            ])
            ->assertRedirect();

        $this->assertSame($firstPath, $user->fresh()->foto);
        Storage::disk('public')->assertExists($firstPath);

        // Uploading a new photo replaces and deletes the old custom photo
        $secondPhoto = UploadedFile::fake()->image('avatar-2.png', 200, 200);

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => 'Guru BK Telagasari',
                'email' => $user->email,
                'foto' => $secondPhoto,
            ])
            ->assertRedirect();

        $secondPath = $user->fresh()->foto;
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);
    }
}

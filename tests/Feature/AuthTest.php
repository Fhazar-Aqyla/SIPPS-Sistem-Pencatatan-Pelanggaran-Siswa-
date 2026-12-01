<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders_correctly(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Selamat datang!');
        $response->assertSee('Login Sekarang');
        $response->assertSee('Lupa password?');
    }

    public function test_user_can_login_with_username_and_password(): void
    {
        $user = User::factory()->create([
            'username' => 'anggiaskyee',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'username' => 'anggiaskyee',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/dashboard');
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'username' => 'anggiaskyee',
            'password' => Hash::make('password123'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'username' => 'anggiaskyee',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('username');
        }

        $response = $this->post('/login', [
            'username' => 'anggiaskyee',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_password_reset_flow_works_with_single_use_token(): void
    {
        $user = User::factory()->create([
            'email' => 'anggiaskyee.smkpgri@tlgsr.ac.id',
            'password' => Hash::make('oldpassword'),
        ]);

        $verifyResponse = $this->post('/lupa-password', [
            'email' => $user->email,
        ]);

        $verifyResponse->assertRedirect();
        $location = $verifyResponse->headers->get('Location');
        $this->assertNotNull($location);

        parse_str(parse_url($location, PHP_URL_QUERY) ?? '', $query);
        $path = parse_url($location, PHP_URL_PATH) ?? '';
        $token = basename($path);

        $this->get($location)->assertStatus(200)->assertSee('Buat Password Baru');

        $resetResponse = $this->post('/reset-password', [
            'token' => $token,
            'email' => $query['email'] ?? $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $resetResponse->assertRedirect('/login');
        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));

        // Token cannot be reused
        $reuseResponse = $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'anotherpass123',
            'password_confirmation' => 'anotherpass123',
        ]);
        $reuseResponse->assertSessionHasErrors('password');
    }
}

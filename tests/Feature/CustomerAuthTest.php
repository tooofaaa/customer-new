<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerAuthTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_login_succeeds_with_correct_credentials(): void
    {
        User::factory()->create([
            'email' => 'customer@jupi.com',
            'password' => bcrypt('Jupi2026!'),
            'email_verified_at' => now(),
        ]);

        $this->get('/');
        $token = csrf_token();

        $response = $this->post('/login', [
            '_token' => $token,
            'email' => 'customer@jupi.com',
            'password' => 'Jupi2026!',
        ]);

        $response->assertStatus(302);
        $this->assertAuthenticated();
    }

    /** @test */
    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'customer@jupi.com',
            'password' => bcrypt('Jupi2026!'),
            'email_verified_at' => now(),
        ]);

        $this->get('/');
        $token = csrf_token();

        $response = $this->withHeaders(['Accept' => 'application/json'])
            ->post('/login', [
                '_token' => $token,
                'email' => 'customer@jupi.com',
                'password' => 'wrong-password',
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('email');
        $this->assertGuest();
    }

    /** @test */
    public function test_dashboard_requires_auth(): void
    {
        $response = $this->get('/dashboard');

        $response->assertStatus(302);
    }

    /** @test */
    public function test_email_verified_user_can_access_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'customer@jupi.com',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
    }
}

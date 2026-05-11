<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->withSession(['captcha.auth.login' => '12'])
            ->post('/login', [
                'login' => $user->email,
                'password' => 'password',
                'captcha_answer' => '12',
            ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->withSession(['captcha.auth.login' => '7'])
            ->post('/login', [
                'login' => $user->email,
                'password' => 'wrong-password',
                'captcha_answer' => '7',
            ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_admin_can_authenticate_with_hardcoded_username_and_password(): void
    {
        $response = $this->withSession(['captcha.auth.login' => '5'])
            ->post('/login', [
                'login' => 'admin',
                'password' => 'admin123',
                'captcha_answer' => '5',
            ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }
}

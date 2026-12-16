<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_sign_in_and_out_with_a_username(): void
    {
        $user = User::factory()->create(['username' => 'test-user']);

        $this->post('/login', [
            'username' => 'TEST-USER',
            'password' => 'password',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
        $this->get('/')->assertOk()->assertSeeText("Szia, {$user->name}!");
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/')->assertRedirect('/login');
    }

    public function test_wrong_password_does_not_authenticate(): void
    {
        User::factory()->create(['username' => 'test-user']);

        $this->from('/login')->post('/login', [
            'username' => 'test-user',
            'password' => 'wrong-password',
        ])->assertRedirect('/login')->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_repeated_failed_logins_are_limited(): void
    {
        $key = 'login:missing|127.0.0.1';
        RateLimiter::clear($key);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from('/login')->post('/login', [
                'username' => 'missing',
                'password' => 'wrong-password',
            ])->assertRedirect('/login');
        }

        $this->from('/login')->post('/login', [
            'username' => 'missing',
            'password' => 'wrong-password',
        ])->assertTooManyRequests();
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_view_the_registration_page(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Create an account', false);
    }

    public function test_a_student_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Ada Obi',
            'email' => 'ada@example.com',
            'role' => 'student',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'ada@example.com',
            'role' => 'student',
        ]);
    }

    public function test_a_tutor_can_register(): void
    {
        $this->post('/register', [
            'name' => 'Tunde Bello',
            'email' => 'tunde@example.com',
            'role' => 'tutor',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('home'));

        $this->assertDatabaseHas('users', [
            'email' => 'tunde@example.com',
            'role' => 'tutor',
        ]);
    }

    public function test_registration_rejects_an_unknown_role(): void
    {
        $this->from('/register')->post('/register', [
            'name' => 'Ada Obi',
            'email' => 'ada@example.com',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/register');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'ada@example.com']);
    }

    public function test_registration_requires_a_unique_email_and_confirmed_password(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->from('/register')->post('/register', [
            'name' => 'Ada Obi',
            'email' => 'taken@example.com',
            'role' => 'student',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertRedirect('/register')
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_a_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create([
            'email' => 'student@example.com',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => 'student@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_a_user_cannot_log_in_with_a_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'student@example.com',
            'password' => 'password123',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'student@example.com',
            'password' => 'wrong-password',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_an_account_is_locked_after_too_many_failed_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'lockme@example.com',
            'password' => 'password123',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')->post('/login', [
                'email' => 'lockme@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $response = $this->from('/login')->post('/login', [
            'email' => 'lockme@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertStringContainsString(
            'temporarily locked',
            session('errors')->first('email')
        );

        // Lockout is per account, even from a different IP.
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.99'])
            ->from('/login')
            ->post('/login', [
                'email' => 'lockme@example.com',
                'password' => 'password123',
            ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_ip_rate_limiting_blocks_rapid_attempts(): void
    {
        User::factory()->create([
            'email' => 'iplimit@example.com',
            'password' => 'password123',
        ]);

        $ipKey = 'login:ip:127.0.0.1';
        RateLimiter::clear($ipKey);

        for ($i = 0; $i < 10; $i++) {
            RateLimiter::hit($ipKey, 60);
        }

        $response = $this->from('/login')->post('/login', [
            'email' => 'iplimit@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Too many sign-in attempts from this IP address.',
            session('errors')->first('email')
        );
        $this->assertGuest();
    }

    public function test_successful_login_clears_account_lockout_counter(): void
    {
        $user = User::factory()->create([
            'email' => 'clear@example.com',
            'password' => 'password123',
        ]);

        for ($i = 0; $i < 4; $i++) {
            $this->from('/login')->post('/login', [
                'email' => 'clear@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $this->post('/login', [
            'email' => 'clear@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
        $this->post('/logout');

        for ($i = 0; $i < 4; $i++) {
            $this->from('/login')->post('/login', [
                'email' => 'clear@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $this->post('/login', [
            'email' => 'clear@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
    }
}

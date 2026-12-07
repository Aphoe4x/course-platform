<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}

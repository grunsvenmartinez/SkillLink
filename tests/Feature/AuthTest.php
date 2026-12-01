<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_the_home_page(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_login_and_registration_screens_can_be_rendered(): void
    {
        $this->get('/login')->assertOk();

        $this->get('/register')
            ->assertOk()
            ->assertSee('name="role"', false)
            ->assertSee('value="student"', false)
            ->assertSee('value="tutor"', false);
    }

    public function test_a_student_can_register(): void
    {
        $this->post('/register', [
            'name' => 'Test Student',
            'email' => 'student@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => User::ROLE_STUDENT,
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();

        $user = User::firstWhere('email', 'student@example.test');
        $this->assertSame(User::ROLE_STUDENT, $user->role);
        $this->assertTrue($user->is_active);
    }

    public function test_a_tutor_can_register(): void
    {
        $this->post('/register', [
            'name' => 'Test Tutor',
            'email' => 'tutor@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => User::ROLE_TUTOR,
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->assertSame(User::ROLE_TUTOR, User::firstWhere('email', 'tutor@example.test')->role);
    }

    public function test_the_adviser_role_cannot_be_self_assigned_at_registration(): void
    {
        $this->from('/register')->post('/register', [
            'name' => 'Sneaky Adviser',
            'email' => 'sneaky@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => User::ROLE_ADVISER,
        ])->assertRedirect('/register')
            ->assertSessionHasErrors('role');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'sneaky@example.test']);
    }

    public function test_registration_validates_email_and_password_confirmation(): void
    {
        $this->from('/register')->post('/register', [
            'name' => 'Bad Input',
            'email' => 'not-an-email',
            'password' => 'Password123!',
            'password_confirmation' => 'different-password',
            'role' => 'student',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_passwords_are_stored_as_bcrypt_hashes(): void
    {
        $user = User::factory()->create(['password' => 'Password123!']);

        $this->assertStringStartsWith('$2y$', $user->password);
        $this->assertNotSame('Password123!', $user->password);
        $this->assertTrue(Hash::check('Password123!', $user->password));
    }

    public function test_a_user_can_log_in(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_a_user_cannot_log_in_with_the_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'definitely-wrong',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_a_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_guests_cannot_reach_the_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/profile')->assertRedirect('/login');
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_candidate_can_register(): void
    {
        $this->post('/register', [
            'account_type' => 'candidate',
            'name' => 'Candidate Example',
            'email' => 'candidate@example.com',
            'phone' => '+8801712345678',
            'country' => 'Bangladesh',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'candidate@example.com',
            'role' => 'candidate',
        ]);
        $this->assertAuthenticated();
    }

    public function test_employer_can_register(): void
    {
        $this->post('/register', [
            'account_type' => 'employer',
            'name' => 'Employer Example',
            'email' => 'employer@example.com',
            'company_name' => 'Example Company',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'employer@example.com',
            'role' => 'employer',
            'company_name' => 'Example Company',
        ]);
    }

    public function test_public_registration_cannot_create_an_admin(): void
    {
        $this->post('/register', [
            'account_type' => 'admin',
            'name' => 'Admin Example',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ])->assertSessionHasErrors('account_type');

        $this->assertDatabaseMissing('users', [
            'email' => 'admin@example.com',
        ]);
    }

    public function test_admin_registration_is_forbidden_to_non_admins(): void
    {
        $candidate = User::factory()->create(['role' => 'candidate']);

        $this->actingAs($candidate)
            ->get('/admin/register')
            ->assertForbidden();
    }

    public function test_admin_can_register_another_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/register', [
                'name' => 'New Administrator',
                'email' => 'new-admin@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect('/admin/register');

        $this->assertDatabaseHas('users', [
            'email' => 'new-admin@example.com',
            'role' => 'admin',
        ]);
    }
}

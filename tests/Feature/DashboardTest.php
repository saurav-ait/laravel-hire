<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_candidate_is_sent_to_the_candidate_dashboard_after_login(): void
    {
        $user = User::factory()->create([
            'name' => 'Candidate Example',
            'role' => 'candidate',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'role' => 'candidate',
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Candidate Dashboard')
            ->assertSee('Candidate Example');
    }

    public function test_employer_sees_their_company_on_the_dashboard(): void
    {
        $employer = User::factory()->create([
            'role' => 'employer',
            'company_name' => 'Example Company',
        ]);

        $this->actingAs($employer)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Employer Dashboard')
            ->assertSee('Example Company');
    }

    public function test_admin_is_shown_the_administration_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Recruitment Overview')
            ->assertSee($admin->name);
    }
}

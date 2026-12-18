<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobPostingManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_employer_can_create_update_and_delete_a_job_posting(): void
    {
        Country::create(['name' => 'Serbia', 'status' => 'active']);
        $employer = User::factory()->create(['role' => 'employer']);
        $payload = [
            'title' => 'Construction Worker',
            'description' => 'Build and repair structures.',
            'location' => 'Serbia',
            'category' => 'Construction Jobs',
            'salary' => '800–1,000 / month',
            'salary_currency' => 'EUR',
            'employment_type' => 'full_time',
        ];

        $this->actingAs($employer)
            ->post(route('dashboard.jobs.store'), $payload)
            ->assertRedirect(route('dashboard.jobs.index'))
            ->assertSessionHas('status', 'Job posting created.');

        $jobPosting = JobPosting::firstOrFail();
        $this->assertSame($employer->id, $jobPosting->user_id);
        $this->assertSame('active', $jobPosting->status);
        $this->assertSame('EUR', $jobPosting->salary_currency);

        $this->get(route('dashboard.jobs.index'))
            ->assertOk()
            ->assertSee('Construction Worker')
            ->assertSee('€ 800–1,000 / month')
            ->assertSee('Create Job')
            ->assertSee('Salary')
            ->assertSee(route('dashboard.jobs.edit', $jobPosting))
            ->assertSee('id="jobCreateModal"', false);

        $this->get(route('dashboard.jobs.edit', $jobPosting))
            ->assertOk()
            ->assertViewIs('dashboard.jobs.edit')
            ->assertSee('Edit job posting')
            ->assertSee('value="Construction Worker"', false)
            ->assertSee('value="Serbia"', false)
            ->assertSee('Save changes');

        $this->get(route('jobs.index'))
            ->assertOk()
            ->assertSee('€ 800–1,000 / month');

        $this->patch(route('dashboard.jobs.update', $jobPosting), [
            ...$payload,
            'title' => 'Senior Construction Worker',
            'status' => 'closed',
        ])->assertRedirect(route('dashboard.jobs.index'));

        $this->assertDatabaseHas('job_postings', [
            'id' => $jobPosting->id,
            'title' => 'Senior Construction Worker',
            'status' => 'closed',
            'salary_currency' => 'EUR',
        ]);

        $this->delete(route('dashboard.jobs.destroy', $jobPosting))
            ->assertRedirect(route('dashboard.jobs.index'));

        $this->assertDatabaseMissing('job_postings', ['id' => $jobPosting->id]);
    }

    public function test_employer_cannot_publish_a_posting_with_an_unsupported_category(): void
    {
        Country::create(['name' => 'Serbia', 'status' => 'active']);
        $employer = User::factory()->create(['role' => 'employer']);

        $this->actingAs($employer)
            ->from(route('dashboard.jobs.index'))
            ->post(route('dashboard.jobs.store'), [
                'title' => 'Uncategorized job',
                'description' => 'A role with a category the listing cannot filter.',
                'location' => 'Serbia',
                'category' => 'Unsupported category',
                'salary' => 'Negotiable',
                'salary_currency' => 'NONE',
                'employment_type' => 'full_time',
            ])
            ->assertRedirect(route('dashboard.jobs.index'))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseCount('job_postings', 0);
    }

    public function test_employer_cannot_publish_a_posting_with_an_unsupported_salary_currency(): void
    {
        Country::create(['name' => 'Serbia', 'status' => 'active']);
        $employer = User::factory()->create(['role' => 'employer']);

        $this->actingAs($employer)
            ->from(route('dashboard.jobs.index'))
            ->post(route('dashboard.jobs.store'), [
                'title' => 'Warehouse Operator',
                'description' => 'Handle daily warehouse operations.',
                'location' => 'Serbia',
                'category' => 'Factory Jobs',
                'salary' => '800 / month',
                'salary_currency' => 'INVALID',
                'employment_type' => 'full_time',
            ])
            ->assertRedirect(route('dashboard.jobs.index'))
            ->assertSessionHasErrors('salary_currency');

        $this->assertDatabaseCount('job_postings', 0);
    }

    public function test_employers_cannot_manage_or_view_another_employers_postings(): void
    {
        $owner = User::factory()->create(['role' => 'employer']);
        $otherEmployer = User::factory()->create(['role' => 'employer']);
        $otherJob = $otherEmployer->jobPostings()->create([
            'title' => 'Private employer job',
            'description' => 'A role belonging to another company.',
            'location' => 'Romania',
            'category' => 'Factory Jobs',
            'employment_type' => 'contract',
        ]);

        $this->actingAs($owner)
            ->get(route('dashboard.jobs.index'))
            ->assertOk()
            ->assertDontSee('Private employer job');

        $this->patch(route('dashboard.jobs.update', $otherJob), [
            'title' => 'Changed job',
            'description' => 'Unauthorized edit.',
            'location' => 'Romania',
            'category' => 'Factory Jobs',
            'salary' => 'Negotiable',
            'salary_currency' => 'NONE',
            'employment_type' => 'contract',
            'status' => 'closed',
        ])->assertForbidden();

        $this->get(route('dashboard.jobs.edit', $otherJob))
            ->assertForbidden();

        $this->delete(route('dashboard.jobs.destroy', $otherJob))
            ->assertForbidden();

        $candidate = User::factory()->create(['role' => 'candidate']);
        $this->actingAs($candidate)
            ->get(route('dashboard.jobs.index'))
            ->assertForbidden();

        $this->post(route('dashboard.jobs.store'))
            ->assertForbidden();
    }

    public function test_public_listing_shows_active_jobs_and_admin_can_manage_all_jobs(): void
    {
        $employer = User::factory()->create([
            'role' => 'employer',
            'company_name' => 'Example Company',
        ]);
        $activeJob = $employer->jobPostings()->create([
            'title' => 'Active vacancy',
            'description' => 'A currently open role.',
            'location' => 'Serbia',
            'category' => 'Driving Jobs',
            'salary' => '€700 / month',
            'employment_type' => 'part_time',
            'created_at' => now()->subDays(45),
            'updated_at' => now()->subDays(45),
        ]);
        $closedJob = $employer->jobPostings()->create([
            'title' => 'Closed vacancy',
            'description' => 'A filled role.',
            'location' => 'Romania',
            'category' => 'Factory Jobs',
            'salary' => 'Negotiable',
            'employment_type' => 'contract',
            'status' => 'closed',
        ]);

        $this->get(route('jobs.index'))
            ->assertOk()
            ->assertSee('Active vacancy')
            ->assertSee('Example Company')
            ->assertDontSee('Closed vacancy');

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('dashboard.jobs.index'))
            ->assertOk()
            ->assertSee('Active vacancy')
            ->assertSee('Closed vacancy')
            ->assertSee('id="dbSidebar"', false)
            ->assertSee('id="dbMenuBtn"', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee(route('dashboard.jobs.index'));

        $this->patch(route('dashboard.jobs.update', $activeJob), [
            'title' => $activeJob->title,
            'description' => $activeJob->description,
            'location' => $activeJob->location,
            'category' => $activeJob->category,
            'salary' => $activeJob->salary,
            'salary_currency' => 'NONE',
            'employment_type' => $activeJob->employment_type,
            'status' => 'closed',
        ])->assertRedirect(route('dashboard.jobs.index'));

        $this->assertDatabaseHas('job_postings', [
            'id' => $activeJob->id,
            'status' => 'closed',
        ]);
        $this->assertDatabaseHas('job_postings', ['id' => $closedJob->id]);
    }

    public function test_admin_can_create_a_job_posting_from_the_dashboard_modal(): void
    {
        Country::create(['name' => 'Serbia', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('dashboard.jobs.index'))
            ->assertOk()
            ->assertSee('id="jobCreateModal"', false)
            ->assertSee('Create Job')
            ->assertSee('Name')
            ->assertSee('Country')
            ->assertSee('Job Type')
            ->assertSee('Salary')
            ->assertSee('Job Nature')
            ->assertSee('EUR (€)');

        $this->post(route('dashboard.jobs.store'), [
            'title' => 'Warehouse Operator',
            'description' => 'Handle daily warehouse operations.',
            'location' => 'Serbia',
            'category' => 'Factory Jobs',
            'salary' => 'Negotiable',
            'salary_currency' => 'NONE',
            'employment_type' => 'full_time',
        ])->assertRedirect(route('dashboard.jobs.index'));

        $this->assertDatabaseHas('job_postings', [
            'user_id' => $admin->id,
            'title' => 'Warehouse Operator',
            'salary' => 'Negotiable',
        ]);
        $this->get(route('jobs.index'))
            ->assertOk()
            ->assertSee('Warehouse Operator')
            ->assertSee('Negotiable');
    }
}

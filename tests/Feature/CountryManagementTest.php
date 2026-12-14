<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CountryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_change_country_status_and_job_form_lists_active_countries(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('admin.countries.index'))
            ->assertOk()
            ->assertSee('Countries')
            ->assertSee('aria-current="page"', false);

        $this->post(route('admin.countries.store'), [
            'name' => 'Serbia',
            'status' => Country::ACTIVE,
        ])->assertRedirect(route('admin.countries.index'));

        $this->post(route('admin.countries.store'), [
            'name' => 'Bangladesh',
            'status' => Country::INACTIVE,
        ])->assertRedirect(route('admin.countries.index'));

        $employer = User::factory()->create(['role' => 'employer']);
        $this->actingAs($employer)
            ->get(route('dashboard.jobs.index'))
            ->assertOk()
            ->assertSee('value="Serbia"', false)
            ->assertDontSee('value="Bangladesh"', false);

        $this->post(route('dashboard.jobs.store'), [
            'title' => 'Inactive country job',
            'description' => 'This country is not available for new listings.',
            'location' => 'Bangladesh',
            'category' => 'Construction Jobs',
            'salary' => 'Negotiable',
            'salary_currency' => 'NONE',
            'employment_type' => 'full_time',
        ])->assertSessionHasErrors('location');

        $serbia = Country::where('name', 'Serbia')->firstOrFail();
        $this->actingAs($admin)
            ->patch(route('admin.countries.update', $serbia), [
                'status' => Country::INACTIVE,
            ])
            ->assertRedirect(route('admin.countries.index'));

        $this->assertDatabaseHas('countries', [
            'id' => $serbia->id,
            'status' => Country::INACTIVE,
        ]);

        $this->actingAs($employer)
            ->get(route('dashboard.jobs.index'))
            ->assertDontSee('value="Serbia"', false);

        $this->post(route('dashboard.jobs.store'), [
            'title' => 'Inactive Serbia job',
            'description' => 'Inactive countries cannot be used for new listings.',
            'location' => 'Serbia',
            'category' => 'Construction Jobs',
            'salary' => 'Negotiable',
            'salary_currency' => 'NONE',
            'employment_type' => 'full_time',
        ])->assertSessionHasErrors('location');
    }

    public function test_non_admins_cannot_manage_countries(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $country = Country::create(['name' => 'Serbia', 'status' => Country::ACTIVE]);

        $this->actingAs($employer)
            ->get(route('admin.countries.index'))
            ->assertForbidden();

        $this->post(route('admin.countries.store'), [
            'name' => 'Romania',
            'status' => Country::ACTIVE,
        ])->assertForbidden();

        $this->patch(route('admin.countries.update', $country), [
            'status' => Country::INACTIVE,
        ])->assertForbidden();
    }
}

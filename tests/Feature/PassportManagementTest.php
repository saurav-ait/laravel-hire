<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\Passport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PassportManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_view_edit_filter_and_delete_passport_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $country = Country::create(['name' => 'Serbia', 'status' => Country::ACTIVE]);
        $payload = $this->passportPayload($country);

        $this->actingAs($admin)
            ->get(route('admin.passports.create'))
            ->assertOk()
            ->assertSee('Create passport record')
            ->assertSee('Passport number');

        $this->post(route('admin.passports.store'), $payload)
            ->assertRedirect(route('admin.passports.index'))
            ->assertSessionHas('status', 'Passport created.');

        $passport = Passport::firstOrFail();
        $this->assertDatabaseHas('passports', [
            'id' => $passport->id,
            'passport_number' => 'P1234567',
            'country_id' => $country->id,
            'is_public' => false,
        ]);
        $this->assertDatabaseHas('passport_job_interests', [
            'passport_id' => $passport->id,
            'job_type' => 'Construction Jobs',
        ]);

        $this->get(route('admin.passports.index', ['search' => 'P1234567', 'country' => $country->id]))
            ->assertOk()
            ->assertSee('P1234567')
            ->assertSee('Rahman Amina');

        $this->get(route('admin.passports.show', $passport))
            ->assertOk()
            ->assertSee('Rahman Amina')
            ->assertSee('Passport number');

        $this->get(route('admin.passports.edit', $passport))
            ->assertOk()
            ->assertSee('Edit passport record')
            ->assertSee('value="P1234567"', false);

        $this->put(route('admin.passports.update', $passport), [
            ...$payload,
            'passport_number' => 'P7654321',
            'familyname' => 'Karim',
            'is_public' => '1',
            'job_types' => ['Driving Jobs'],
        ])->assertRedirect(route('admin.passports.index'))
            ->assertSessionHas('status', 'Passport updated.');

        $this->assertDatabaseHas('passports', [
            'id' => $passport->id,
            'passport_number' => 'P7654321',
            'familyname' => 'Karim',
            'is_public' => true,
        ]);
        $this->assertDatabaseHas('passport_job_interests', [
            'passport_id' => $passport->id,
            'job_type' => 'Driving Jobs',
        ]);
        $this->assertDatabaseMissing('passport_job_interests', [
            'passport_id' => $passport->id,
            'job_type' => 'Construction Jobs',
        ]);

        $this->delete(route('admin.passports.destroy', $passport))
            ->assertRedirect(route('admin.passports.index'))
            ->assertSessionHas('status', 'Passport deleted.');

        $this->assertDatabaseMissing('passports', ['id' => $passport->id]);
    }

    public function test_passport_management_is_admin_only_and_validates_unique_numbers_and_dates(): void
    {
        $country = Country::create(['name' => 'Serbia', 'status' => Country::ACTIVE]);
        $passport = Passport::create($this->passportPayload($country));
        $employer = User::factory()->create(['role' => 'employer']);

        $this->actingAs($employer)
            ->get(route('admin.passports.index'))
            ->assertForbidden();

        $this->get(route('admin.passports.show', $passport))
            ->assertForbidden();

        $this->get(route('admin.passports.edit', $passport))
            ->assertForbidden();

        $this->post(route('admin.passports.store'), $this->passportPayload($country, [
            'passport_number' => $passport->passport_number,
            'expiry_date' => '2020-01-01',
            'marital_status' => 'Married',
            'spouse_name' => '',
        ]))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->from(route('admin.passports.create'))
            ->post(route('admin.passports.store'), $this->passportPayload($country, [
                'passport_number' => $passport->passport_number,
                'expiry_date' => '2020-01-01',
                'marital_status' => 'Married',
                'spouse_name' => '',
            ]))
            ->assertRedirect(route('admin.passports.create'))
            ->assertSessionHasErrors(['passport_number', 'expiry_date', 'spouse_name']);
    }

    public function test_passport_job_types_are_restricted_to_supported_categories(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $country = Country::create(['name' => 'Serbia', 'status' => Country::ACTIVE]);

        $this->actingAs($admin)
            ->from(route('admin.passports.create'))
            ->post(route('admin.passports.store'), $this->passportPayload($country, [
                'job_types' => ['Unsupported job type'],
            ]))
            ->assertRedirect(route('admin.passports.create'))
            ->assertSessionHasErrors('job_types.0');

        $this->assertDatabaseCount('passports', 0);
    }

    private function passportPayload(Country $country, array $overrides = []): array
    {
        return array_merge([
            'passport_number' => 'P1234567',
            'familyname' => 'Rahman',
            'givenname' => 'Amina',
            'father_name' => 'Karim Rahman',
            'mother_name' => 'Nadia Rahman',
            'date_of_birth' => '1995-02-14',
            'place_of_birth' => 'Dhaka',
            'gender' => 'Female',
            'nationality' => 'Bangladeshi',
            'marital_status' => 'Single',
            'spouse_name' => '',
            'occupation' => 'Engineer',
            'issue_date' => '2020-01-01',
            'expiry_date' => '2030-01-01',
            'place_of_issue' => 'Dhaka',
            'address' => 'Dhaka, Bangladesh',
            'phone' => '+880123456789',
            'email' => 'amina@example.test',
            'country_id' => $country->id,
            'job_types' => ['Construction Jobs', 'Welding Jobs'],
        ], $overrides);
    }
}

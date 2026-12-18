<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\Passport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_listing_page_renders_jobs_and_assets(): void
    {
        $employer = User::factory()->create([
            'role' => 'employer',
            'company_name' => 'Example Hiring Company',
        ]);
        $employer->jobPostings()->create([
            'title' => 'Bricklayer Mason',
            'description' => 'Build and repair brick structures.',
            'location' => 'Serbia',
            'category' => 'Construction Jobs',
            'salary' => '€900 / month',
            'employment_type' => 'full_time',
        ]);

        $this->get(route('jobs.index'))
            ->assertOk()
            ->assertViewIs('joblist')
            ->assertSee('Bricklayer Mason')
            ->assertSee('€900 / month')
            ->assertSee('Example Hiring Company')
            ->assertSee('job-list.css')
            ->assertSee('Download .csv');
    }

    public function test_employer_listing_shows_employers_without_exposing_other_accounts(): void
    {
        User::factory()->create([
            'role' => 'employer',
            'company_name' => 'Example Hiring Company',
            'country' => 'Romania',
        ]);
        $candidate = User::factory()->create([
            'role' => 'candidate',
            'company_name' => 'Private Candidate Company',
        ]);

        $this->get(route('employers.index'))
            ->assertOk()
            ->assertViewIs('employerlist')
            ->assertSee('Example Hiring Company')
            ->assertSee('Romania')
            ->assertDontSee('Private Candidate Company')
            ->assertDontSee($candidate->email)
            ->assertSee('employee-list.css')
            ->assertSee('Search employers');
    }

    public function test_public_candidate_listing_only_shows_admin_approved_safe_profile_fields(): void
    {
        $country = Country::create(['name' => 'Serbia', 'status' => Country::ACTIVE]);
        $passport = Passport::create([
            'passport_number' => 'SECRET-PASSPORT-987',
            'familyname' => 'Rahman',
            'givenname' => 'Amina',
            'father_name' => 'Private Father Name',
            'mother_name' => 'Private Mother Name',
            'date_of_birth' => '1995-02-14',
            'place_of_birth' => 'Private Birthplace',
            'gender' => 'Female',
            'nationality' => 'Bangladeshi',
            'marital_status' => 'Single',
            'issue_date' => '2020-01-01',
            'expiry_date' => '2030-01-01',
            'place_of_issue' => 'Private Issuing Office',
            'address' => 'Private Home Address',
            'phone' => '+8801000000000',
            'email' => 'private-candidate@example.test',
            'occupation' => 'Welder',
            'country_id' => $country->id,
        ]);
        $passport->interestedJobTypes()->createMany([
            ['job_type' => 'Construction Jobs'],
            ['job_type' => 'Welding Jobs'],
        ]);

        $this->get(route('candidates.index'))
            ->assertOk()
            ->assertViewIs('candidatelist')
            ->assertSee('No public candidate profiles yet')
            ->assertDontSee('SECRET-PASSPORT-987')
            ->assertDontSee('private-candidate@example.test');

        $passport->update(['is_public' => true]);
        $this->get(route('candidates.index', ['search' => 'Welder', 'country' => $country->id]))
            ->assertOk()
            ->assertSee('Rahman Amina')
            ->assertSee('Welder')
            ->assertSee('Bangladeshi')
            ->assertSee('Serbia')
            ->assertSee('Construction Jobs')
            ->assertSee('Welding Jobs')
            ->assertDontSee('SECRET-PASSPORT-987')
            ->assertDontSee('Private Home Address')
            ->assertDontSee('+8801000000000')
            ->assertDontSee('private-candidate@example.test')
            ->assertDontSee('Private Birthplace');

        $otherCandidate = Passport::create([
            'passport_number' => 'SECRET-PASSPORT-654',
            'familyname' => 'Ahmed',
            'givenname' => 'Rafi',
            'father_name' => 'Private Father Name',
            'mother_name' => 'Private Mother Name',
            'date_of_birth' => '1994-04-04',
            'place_of_birth' => 'Private Birthplace',
            'gender' => 'Male',
            'nationality' => 'Bangladeshi',
            'marital_status' => 'Single',
            'issue_date' => '2020-01-01',
            'expiry_date' => '2030-01-01',
            'place_of_issue' => 'Private Issuing Office',
            'occupation' => 'Driver',
            'country_id' => $country->id,
            'is_public' => true,
        ]);
        $otherCandidate->interestedJobTypes()->create(['job_type' => 'Driving Jobs']);

        $this->get(route('candidates.index', ['job_type' => 'Welding Jobs']))
            ->assertOk()
            ->assertSee('Rahman Amina')
            ->assertDontSee('Ahmed Rafi');

        $this->get(route('index'))
            ->assertOk()
            ->assertSee(route('candidates.index'));
    }
}

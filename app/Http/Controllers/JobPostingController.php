<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\JobPosting;
use App\Models\Passport;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JobPostingController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authenticatedUser($request);
        abort_unless(in_array($user->role, ['admin', 'employer'], true), 403);

        $jobPostings = JobPosting::query()
            ->with('employer')
            ->when($user->role === 'employer', fn ($query) => $query->where('user_id', $user->id))
            ->latest()
            ->get();

        $viewData = [
            'jobPostings' => $jobPostings,
            'user' => $user,
            'canCreate' => true,
            'countries' => Country::query()->where('status', Country::ACTIVE)->orderBy('name')->get(),
        ];

        if ($user->role === 'admin') {
            $viewData += [
                'candidateCount' => User::where('role', 'candidate')->count(),
                'employerCount' => User::where('role', 'employer')->count(),
                'jobCount' => $jobPostings->count(),
                'passportCount' => Passport::count(),
            ];
        }

        return view('dashboard.jobs.index', $viewData);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        abort_unless(in_array($user->role, ['admin', 'employer'], true), 403);

        $user->jobPostings()->create($this->validatedPosting($request));

        return to_route('dashboard.jobs.index')->with('status', 'Job posting created.');
    }

    public function edit(Request $request, JobPosting $jobPosting): View
    {
        $user = $this->authenticatedUser($request);
        $this->authorizePosting($user, $jobPosting);

        $viewData = [
            'jobPosting' => $jobPosting,
            'user' => $user,
            'countries' => Country::query()->where('status', Country::ACTIVE)->orderBy('name')->get(),
        ];

        if ($user->role === 'admin') {
            $viewData += [
                'candidateCount' => User::where('role', 'candidate')->count(),
                'employerCount' => User::where('role', 'employer')->count(),
                'jobCount' => JobPosting::count(),
                'passportCount' => Passport::count(),
            ];
        }

        return view('dashboard.jobs.edit', $viewData);
    }

    public function update(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        $this->authorizePosting($user, $jobPosting);

        $jobPosting->update($this->validatedPosting($request, $jobPosting));

        return to_route('dashboard.jobs.index')->with('status', 'Job posting updated.');
    }

    public function destroy(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        $this->authorizePosting($user, $jobPosting);
        $jobPosting->delete();

        return to_route('dashboard.jobs.index')->with('status', 'Job posting deleted.');
    }

    private function validatedPosting(Request $request, ?JobPosting $jobPosting = null): array
    {
        $allowedLocations = Country::query()
            ->where('status', Country::ACTIVE)
            ->pluck('name')
            ->all();

        if ($jobPosting !== null && ! in_array($jobPosting->location, $allowedLocations, true)) {
            $allowedLocations[] = $jobPosting->location;
        }

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['required', 'string', 'max:255', Rule::in($allowedLocations)],
            'category' => ['required', 'string', 'max:100', Rule::in(JobPosting::CATEGORIES)],
            'salary' => ['required', 'string', 'max:100'],
            'salary_currency' => ['required', Rule::in([...array_keys(JobPosting::SALARY_CURRENCIES), 'NONE'])],
            'employment_type' => ['required', 'in:full_time,part_time,contract'],
        ];

        if ($jobPosting !== null) {
            $rules['status'] = ['required', 'in:active,closed'];
        }

        $validated = $request->validate($rules);
        $validated['salary_currency'] = $validated['salary_currency'] === 'NONE'
            ? null
            : $validated['salary_currency'];

        return $validated;
    }

    private function authorizePosting(User $user, JobPosting $jobPosting): void
    {
        abort_unless(
            $user->role === 'admin' || ($user->role === 'employer' && $jobPosting->user_id === $user->id),
            403
        );
    }

    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}

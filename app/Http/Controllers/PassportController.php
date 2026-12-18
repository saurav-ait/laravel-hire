<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\JobPosting;
use App\Models\Passport;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PassportController extends Controller
{
    public function index(Request $request): View
    {
        $passports = Passport::query()
            ->with(['country', 'interestedJobTypes'])
            ->when($request->filled('search'), function (Builder $query) use ($request) {
                $term = '%'.$request->string('search')->trim().'%';
                $query->where(function (Builder $query) use ($term) {
                    $query->where('passport_number', 'like', $term)
                        ->orWhere('familyname', 'like', $term)
                        ->orWhere('givenname', 'like', $term);
                });
            })
            ->when($request->filled('country'), fn (Builder $query) => $query->where('country_id', $request->input('country')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('dashboard.passports.index', [
            'passports' => $passports,
            'countries' => Country::query()->orderBy('name')->get(),
            'jobTypes' => JobPosting::CATEGORIES,
            ...$this->sidebarCounts(),
        ]);
    }

    public function create(): View
    {
        return view('dashboard.passports.create', [
            'countries' => Country::query()->where('status', Country::ACTIVE)->orderBy('name')->get(),
            'jobTypes' => JobPosting::CATEGORIES,
            ...$this->sidebarCounts(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedPassport($request);
        $jobTypes = $validated['job_types'] ?? [];
        unset($validated['job_types']);

        DB::transaction(function () use ($validated, $jobTypes): void {
            $passport = Passport::create($validated);
            $passport->interestedJobTypes()->createMany(
                array_map(fn (string $jobType) => ['job_type' => $jobType], $jobTypes)
            );
        });

        return to_route('admin.passports.index')->with('status', 'Passport created.');
    }

    public function show(Passport $passport): View
    {
        return view('dashboard.passports.show', [
            'passport' => $passport->load('country', 'interestedJobTypes'),
            ...$this->sidebarCounts(),
        ]);
    }

    public function edit(Passport $passport): View
    {
        $countries = Country::query()
            ->where('status', Country::ACTIVE)
            ->when($passport->country_id !== null, fn ($query) => $query->orWhere('id', $passport->country_id))
            ->orderBy('name')
            ->get();

        return view('dashboard.passports.edit', [
            'passport' => $passport->load('interestedJobTypes'),
            'countries' => $countries,
            'jobTypes' => JobPosting::CATEGORIES,
            ...$this->sidebarCounts(),
        ]);
    }

    public function update(Request $request, Passport $passport): RedirectResponse
    {
        $validated = $this->validatedPassport($request, $passport);
        $jobTypes = $validated['job_types'] ?? [];
        unset($validated['job_types']);

        DB::transaction(function () use ($passport, $validated, $jobTypes): void {
            $passport->update($validated);
            $passport->interestedJobTypes()->delete();
            $passport->interestedJobTypes()->createMany(
                array_map(fn (string $jobType) => ['job_type' => $jobType], $jobTypes)
            );
        });

        return to_route('admin.passports.index')->with('status', 'Passport updated.');
    }

    public function destroy(Passport $passport): RedirectResponse
    {
        $passport->delete();

        return to_route('admin.passports.index')->with('status', 'Passport deleted.');
    }

    private function validatedPassport(Request $request, ?Passport $passport = null): array
    {
        $allowedCountryIds = Country::query()
            ->where('status', Country::ACTIVE)
            ->pluck('id')
            ->all();

        if ($passport?->country_id !== null && ! in_array($passport->country_id, $allowedCountryIds, true)) {
            $allowedCountryIds[] = $passport->country_id;
        }

        $validated = $request->validate([
            'passport_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('passports', 'passport_number')->ignore($passport?->id),
            ],
            'familyname' => ['required', 'string', 'max:255'],
            'givenname' => ['required', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'mother_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date'],
            'place_of_birth' => ['required', 'string', 'max:255'],
            'gender' => ['required', Rule::in(Passport::GENDERS)],
            'nationality' => ['required', 'string', 'max:255'],
            'marital_status' => ['required', Rule::in(Passport::MARITAL_STATUSES)],
            'spouse_name' => ['nullable', 'required_unless:marital_status,Single', 'string', 'max:255'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'issue_date' => ['required', 'date'],
            'expiry_date' => ['required', 'date', 'after:issue_date'],
            'place_of_issue' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'country_id' => ['nullable', Rule::in($allowedCountryIds)],
            'is_public' => ['sometimes', 'boolean'],
            'job_types' => ['nullable', 'array'],
            'job_types.*' => ['required', 'string', 'distinct', Rule::in(JobPosting::CATEGORIES)],
        ]);

        if ($validated['marital_status'] === 'Single') {
            $validated['spouse_name'] = null;
        }

        $validated['is_public'] = $request->boolean('is_public');

        return $validated;
    }

    private function sidebarCounts(): array
    {
        return [
            'candidateCount' => User::where('role', 'candidate')->count(),
            'employerCount' => User::where('role', 'employer')->count(),
            'jobCount' => JobPosting::count(),
            'passportCount' => Passport::count(),
        ];
    }
}

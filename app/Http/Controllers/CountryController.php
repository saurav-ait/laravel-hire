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

class CountryController extends Controller
{
    public function index(): View
    {
        return view('dashboard.countries.index', [
            'countries' => Country::query()->orderBy('name')->get(),
            'candidateCount' => User::where('role', 'candidate')->count(),
            'employerCount' => User::where('role', 'employer')->count(),
            'jobCount' => JobPosting::count(),
            'passportCount' => Passport::count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:countries,name'],
            'status' => ['required', Rule::in([Country::ACTIVE, Country::INACTIVE])],
        ]);

        Country::create($validated);

        return to_route('admin.countries.index')->with('status', 'Country created.');
    }

    public function update(Request $request, Country $country): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([Country::ACTIVE, Country::INACTIVE])],
        ]);

        $country->update($validated);

        return to_route('admin.countries.index')->with('status', 'Country status updated.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\JobPosting;
use App\Models\Passport;
use App\Models\User;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ViewController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function login()
    {
        return view('login');
    }

    public function register()
    {
        return view('register');
    }

    public function adminRegister()
    {
        return view('register', ['adminRegistration' => true]);
    }

    public function joblist()
    {
        $jobs = JobPosting::query()
            ->with('employer')
            ->where('status', 'active')
            ->latest()
            ->get()
            ->map(fn (JobPosting $job) => [
                'title' => $job->title,
                'company' => $job->employer?->company_name
                    ?: ($job->employer?->role === 'admin' ? 'HireAisa Workforce' : 'Employer'),
                'location' => $job->location,
                'category' => $job->category,
                'salary' => $job->formatted_salary,
                'days' => (int) $job->created_at->diffInDays(now()),
                'type' => match ($job->employment_type) {
                    'part_time' => 'Part Time',
                    'contract' => 'Contract',
                    default => 'Full Time',
                },
                'typeClass' => match ($job->employment_type) {
                    'part_time' => 'part',
                    'contract' => 'contract',
                    default => 'full',
                },
            ])
            ->all();

        return view('joblist', compact('jobs'));
    }

    public function employerlist()
    {
        $employers = User::query()
            ->where('role', 'employer')
            ->whereNotNull('company_name')
            ->where('company_name', '<>', '')
            ->orderBy('company_name')
            ->get(['id', 'company_name', 'country']);

        $countries = $employers->pluck('country')->filter()->unique()->sort()->values();

        return view('employerlist', compact('employers', 'countries'));
    }

    public function candidatelist(Request $request)
    {
        $candidates = Passport::query()
            ->select(['id', 'familyname', 'givenname', 'occupation', 'nationality', 'country_id', 'profile_photo_path'])
            ->with(['country:id,name', 'interestedJobTypes'])
            ->where('is_public', true)
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%'.$request->string('search')->trim().'%';
                $query->where(function ($query) use ($term) {
                    $query->where('familyname', 'like', $term)
                        ->orWhere('givenname', 'like', $term)
                        ->orWhere('occupation', 'like', $term)
                        ->orWhere('nationality', 'like', $term);
                });
            })
            ->when($request->filled('country'), fn ($query) => $query->where('country_id', $request->input('country')))
            ->when(
                in_array($request->input('job_type'), JobPosting::CATEGORIES, true),
                fn ($query) => $query->whereHas('interestedJobTypes', fn ($query) => $query->where('job_type', $request->input('job_type')))
            )
            ->orderBy('familyname')
            ->orderBy('givenname')
            ->paginate(12)
            ->withQueryString();

        $countries = Country::query()
            ->whereIn('id', Passport::query()->where('is_public', true)->whereNotNull('country_id')->select('country_id'))
            ->orderBy('name')
            ->get();

        return view('candidatelist', [
            'candidates' => $candidates,
            'countries' => $countries,
            'jobTypes' => JobPosting::CATEGORIES,
        ]);
    }

    public function candidatePhoto(Passport $passport): StreamedResponse
    {
        abort_unless($passport->is_public && $passport->profile_photo_path !== null, 404);

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');
        abort_unless($disk->exists($passport->profile_photo_path), 404);

        return $disk->response($passport->profile_photo_path);
    }
}

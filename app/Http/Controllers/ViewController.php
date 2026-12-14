<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Models\User;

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
}

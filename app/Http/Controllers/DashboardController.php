<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Models\Passport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        return match ($request->user()->role) {
            'admin' => view('dashboard.index', [
                'candidateCount' => User::where('role', 'candidate')->count(),
                'employerCount' => User::where('role', 'employer')->count(),
                'adminCount' => User::where('role', 'admin')->count(),
                'jobCount' => JobPosting::count(),
                'passportCount' => Passport::count(),
                'totalUsers' => User::count(),
                'recentCandidates' => User::where('role', 'candidate')->latest()->limit(6)->get(),
                'recentEmployers' => User::where('role', 'employer')->latest()->limit(6)->get(),
            ]),
            'candidate', 'employer' => view('dashboard.portal', [
                'user' => $request->user(),
            ]),
            default => abort(403),
        };
    }
}

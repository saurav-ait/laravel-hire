<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\PassportController;
use App\Http\Controllers\ViewController;
use App\Http\Controllers\WebMigrationController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Public routes
Route::get('/', [ViewController::class, 'index'])->name('index');
Route::get('/jobs', [ViewController::class, 'joblist'])->name('jobs.index');
Route::get('/employers', [ViewController::class, 'employerlist'])->name('employers.index');
Route::get('/candidates', [ViewController::class, 'candidatelist'])->name('candidates.index');
Route::get('/candidates/{passport}/photo', [ViewController::class, 'candidatePhoto'])->name('candidates.photo');

// Authentication routes
Route::get('/login', [ViewController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/register', [ViewController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/register', [ViewController::class, 'adminRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'registerAdmin'])->name('register.store');
    Route::get('/countries', [CountryController::class, 'index'])->name('countries.index');
    Route::post('/countries', [CountryController::class, 'store'])->name('countries.store');
    Route::patch('/countries/{country}', [CountryController::class, 'update'])->name('countries.update');
    Route::resource('passports', PassportController::class)->except(['destroy']);
    Route::delete('/passports/{passport}', [PassportController::class, 'destroy'])->name('passports.destroy');
    Route::get('/passports/{passport}/files/{file}', [PassportController::class, 'downloadFile'])
        ->name('passports.files.download');

    Route::get('/run-migrations', [WebMigrationController::class, 'show'])->name('migrations.form');
    Route::post('/run-migrations', [WebMigrationController::class, 'run'])
        ->middleware('throttle:5,1')
        ->name('migrations.run');
});

// Dashboard routes
Route::middleware(['auth'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/jobs', [JobPostingController::class, 'index'])->name('jobs.index');
    Route::post('/jobs', [JobPostingController::class, 'store'])->name('jobs.store');
    Route::get('/jobs/{jobPosting}/edit', [JobPostingController::class, 'edit'])->name('jobs.edit');
    Route::patch('/jobs/{jobPosting}', [JobPostingController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{jobPosting}', [JobPostingController::class, 'destroy'])->name('jobs.destroy');
});

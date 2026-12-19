<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\JobPosting;
use App\Models\Passport;
use App\Models\PassportFile;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
        $documents = $validated['documents'] ?? [];
        $profilePhoto = $validated['profile_photo'] ?? null;
        $videoLinks = array_filter($validated['video_links'] ?? [], fn (?string $url) => filled($url));
        unset($validated['job_types'], $validated['documents'], $validated['profile_photo'], $validated['video_links']);

        DB::transaction(function () use ($validated, $jobTypes, $documents, $profilePhoto, $videoLinks): void {
            $passport = Passport::create($validated);
            $passport->interestedJobTypes()->createMany(
                array_map(fn (string $jobType) => ['job_type' => $jobType], $jobTypes)
            );
            $this->storePassportMedia($passport, $documents, $videoLinks);
            $this->storeProfilePhoto($passport, $profilePhoto);
        });

        return to_route('admin.passports.index')->with('status', 'Passport created.');
    }

    public function show(Passport $passport): View
    {
        return view('dashboard.passports.show', [
            'passport' => $passport->load('country', 'interestedJobTypes', 'files', 'videoLinks'),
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
        $documents = $validated['documents'] ?? [];
        $profilePhoto = $validated['profile_photo'] ?? null;
        $videoLinks = array_filter($validated['video_links'] ?? [], fn (?string $url) => filled($url));
        unset($validated['job_types'], $validated['documents'], $validated['profile_photo'], $validated['video_links']);

        $oldProfilePhotoPath = null;
        DB::transaction(function () use ($passport, $validated, $jobTypes, $documents, $profilePhoto, $videoLinks, &$oldProfilePhotoPath): void {
            $passport->update($validated);
            $passport->interestedJobTypes()->delete();
            $passport->interestedJobTypes()->createMany(
                array_map(fn (string $jobType) => ['job_type' => $jobType], $jobTypes)
            );
            $this->storePassportMedia($passport, $documents, $videoLinks);

            if ($profilePhoto !== null) {
                $oldProfilePhotoPath = $passport->profile_photo_path;
                $this->storeProfilePhoto($passport, $profilePhoto);
            }
        });

        if ($oldProfilePhotoPath !== null && ! Storage::disk('local')->delete($oldProfilePhotoPath)) {
            throw new RuntimeException('Unable to remove the previous passport profile photo from storage.');
        }

        return to_route('admin.passports.index')->with('status', 'Passport updated.');
    }

    public function destroy(Passport $passport): RedirectResponse
    {
        $filePaths = $passport->files()->pluck('path')->all();
        if ($passport->profile_photo_path !== null) {
            $filePaths[] = $passport->profile_photo_path;
        }
        $passport->delete();

        if ($filePaths !== [] && ! Storage::disk('local')->delete($filePaths)) {
            throw new RuntimeException('Unable to remove the passport files from storage.');
        }

        return to_route('admin.passports.index')->with('status', 'Passport deleted.');
    }

    public function downloadFile(Passport $passport, PassportFile $file): StreamedResponse
    {
        abort_unless($file->passport_id === $passport->id, 404);
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');
        abort_unless($disk->exists($file->path), 404);

        return $disk->download($file->path, $file->original_name);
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
            'documents' => ['nullable', 'array', 'max:10'],
            'documents.*' => ['array'],
            'documents.*.file' => ['nullable', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,doc,docx'],
            'documents.*.file_type' => ['required_with:documents.*.file', 'nullable', 'string', 'max:100'],
            'profile_photo' => ['nullable', 'image', 'max:5120'],
            'video_links' => ['nullable', 'array', 'max:10'],
            'video_links.*' => ['nullable', 'url', 'max:2048'],
        ]);

        if ($validated['marital_status'] === 'Single') {
            $validated['spouse_name'] = null;
        }

        $validated['is_public'] = $request->boolean('is_public');

        return $validated;
    }

    private function storeProfilePhoto(Passport $passport, ?UploadedFile $photo): void
    {
        if ($photo === null) {
            return;
        }

        $path = $photo->store('passports/'.$passport->id.'/profile', 'local');
        if ($path === false) {
            throw new RuntimeException('Unable to store the passport profile photo.');
        }

        $passport->update(['profile_photo_path' => $path]);
    }

    private function storePassportMedia(Passport $passport, array $documents, array $videoLinks): void
    {
        foreach ($documents as $document) {
            if (empty($document['file'])) {
                continue;
            }

            $file = $document['file'];
            $path = $file->store('passports/'.$passport->id, 'local');
            if ($path === false) {
                throw new RuntimeException('Unable to store the uploaded passport file.');
            }

            $passport->files()->create([
                'file_type' => $document['file_type'],
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
            ]);
        }

        $passport->videoLinks()->delete();
        $passport->videoLinks()->createMany(
            array_map(fn (string $url) => ['url' => $url], $videoLinks)
        );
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

@include('template.header')

<main class="employee-section candidate-directory">
    <header class="employer-directory-heading">
        <h1>Candidate Listing</h1>
        <p>Explore candidate profiles approved for public viewing.</p>
        <p class="candidate-privacy-note">Only profile pictures, names, occupations, nationalities, interested countries, and selected job types are shown. Passport and contact details stay private.</p>
    </header>

    <form class="employer-search candidate-search" method="GET" action="{{ route('candidates.index') }}" role="search">
        <label>
            <span class="sr-only">Search candidates</span>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Name, occupation, or nationality">
        </label>
        <label>
            <span class="sr-only">Interested country</span>
            <select name="country">
                <option value="">All interested countries</option>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}" @selected((string) request('country') === (string) $country->id)>{{ $country->name }}</option>
                @endforeach
            </select>
        </label>
        <label>
            <span class="sr-only">Interested job type</span>
            <select name="job_type">
                <option value="">All job types</option>
                @foreach ($jobTypes as $jobType)
                    <option value="{{ $jobType }}" @selected(request('job_type') === $jobType)>{{ $jobType }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit">Search candidates</button>
    </form>

    <section class="candidate-results" aria-label="Candidate results">
        <div class="candidate-results__heading">
            <h2>Public candidate profiles</h2>
            <span>{{ $candidates->total() }} candidates</span>
        </div>

        <div class="candidate-list">
            @forelse ($candidates as $candidate)
                @php($name = trim($candidate->familyname.' '.$candidate->givenname))
                <article class="employee-card candidate-card">
                    @if ($candidate->profile_photo_path)
                        <div class="employee-photo candidate-mark">
                            <img src="{{ route('candidates.photo', $candidate) }}" alt="{{ $name }}" loading="lazy">
                        </div>
                    @else
                        <div class="employee-photo candidate-mark" aria-hidden="true">{{ strtoupper(substr($name, 0, 1)) }}</div>
                    @endif
                    <div class="employee-info">
                        <h3 class="employee-name">{{ $name }}</h3>
                        <div class="employee-meta">
                            <span class="meta-item">{{ $candidate->occupation ?: 'Occupation not provided' }}</span>
                            <span class="meta-item">{{ $candidate->nationality }}</span>
                            <span class="meta-item">{{ $candidate->country?->name ?? 'Interested country not specified' }}</span>
                        </div>
                        <div class="candidate-job-types" aria-label="Interested job types">
                            @forelse ($candidate->interestedJobTypes as $interest)
                                <span class="candidate-job-type">{{ $interest->job_type }}</span>
                            @empty
                                <span class="candidate-job-type candidate-job-type--muted">Job types not specified</span>
                            @endforelse
                        </div>
                    </div>
                    <span class="candidate-public-badge">Public profile</span>
                </article>
            @empty
                <div class="empty-state candidate-empty">
                    <h2>{{ request()->filled('search') || request()->filled('country') || request()->filled('job_type') ? 'No candidates match your search' : 'No public candidate profiles yet' }}</h2>
                    <p>{{ request()->filled('search') || request()->filled('country') || request()->filled('job_type') ? 'Try changing your search or filters.' : 'Candidates approved for public listing will appear here.' }}</p>
                </div>
            @endforelse
        </div>

        {{ $candidates->links() }}
    </section>
</main>

@include('template.footer')

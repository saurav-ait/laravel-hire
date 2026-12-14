@extends('template.dashboard')

@section('dashboard-content')
@if ($user->role === 'admin')
  @include('dashboard.partials.admin-sidebar', ['activeNav' => 'jobs'])
  <div class="db-scrim" id="dbScrim"></div>
@endif

<div class="db-main {{ $user->role === 'admin' ? '' : 'db-main--full' }}">
  <header class="db-topbar db-portal-topbar">
    @if ($user->role === 'admin')
      <button type="button" class="db-menu-btn" id="dbMenuBtn" aria-label="Open menu" aria-expanded="false">
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
      </button>
    @else
      <a href="{{ route('dashboard.index') }}" class="db-portal-logo">Hire<span>Asia Workforce</span></a>
    @endif
    <div class="db-topbar__actions">
      <span class="db-portal-user">{{ $user->name }} · {{ ucfirst($user->role) }}</span>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="db-btn db-btn--ghost">Log out</button>
      </form>
    </div>
  </header>

  <main class="db-content">
    <div class="db-page-head">
      <div>
        <span class="db-eyebrow">Dashboard <span>/ Jobs</span></span>
        <h1 class="db-title">Job postings</h1>
      </div>
      <div class="db-page-actions">
        <a href="{{ route('jobs.index') }}" class="db-btn db-btn--ghost">View public listings</a>
        @if ($canCreate)
          <button type="button" class="db-btn" id="openJobCreateModal">Create Job</button>
        @endif
      </div>
    </div>

    @if (session('status'))
      <p class="db-job-notice" role="status">{{ session('status') }}</p>
    @endif

    @if ($countries->isEmpty())
      <p class="db-job-errors" role="status">
        No active countries are configured, so new job postings cannot be published.
        @if ($user->role === 'admin')
          <a href="{{ route('admin.countries.index') }}">Add or activate a country</a>.
        @else
          Please contact an administrator.
        @endif
      </p>
    @endif

    @if ($errors->any())
      <div class="db-job-errors" role="alert">
        <p>Please correct the following:</p>
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @if ($canCreate)
      <dialog class="db-modal" id="jobCreateModal" aria-labelledby="createJobTitle">
        <div class="db-modal__header">
          <h2 class="db-card__title" id="createJobTitle">Create a job posting</h2>
          <button type="button" class="db-modal__close" id="closeJobCreateModal" aria-label="Close dialog">×</button>
        </div>
        <form method="POST" action="{{ route('dashboard.jobs.store') }}" class="db-job-form">
          @csrf
          <input type="hidden" name="form_type" value="create">
          <div class="db-job-form__grid">
            <label>
              <span>Name</span>
              <input name="title" value="{{ old('form_type') === 'create' ? old('title') : '' }}" required maxlength="255">
            </label>
            <label>
              <span>Country</span>
              <select name="location" required>
                <option value="">Choose a country</option>
                @foreach ($countries as $country)
                  <option value="{{ $country->name }}" @selected(old('form_type') === 'create' && old('location') === $country->name)>{{ $country->name }}</option>
                @endforeach
              </select>
            </label>
            <label>
              <span>Job Type</span>
              <select name="category" required>
                <option value="">Choose a job type</option>
                @foreach (\App\Models\JobPosting::CATEGORIES as $category)
                  <option value="{{ $category }}" @selected(old('form_type') === 'create' && old('category') === $category)>{{ $category }}</option>
                @endforeach
              </select>
            </label>
            <label>
              <span>Salary</span>
              <div class="db-salary-input">
                <select name="salary_currency" aria-label="Salary currency" required>
                  <option value="NONE" @selected(old('form_type') === 'create' && old('salary_currency') === 'NONE')>No currency</option>
                  @foreach (\App\Models\JobPosting::SALARY_CURRENCIES as $currencyCode => $currency)
                    <option value="{{ $currencyCode }}" @selected((old('form_type') === 'create' ? old('salary_currency', 'EUR') : 'EUR') === $currencyCode)>{{ $currencyCode }} ({{ $currency['symbol'] }})</option>
                  @endforeach
                </select>
                <input name="salary" value="{{ old('form_type') === 'create' ? old('salary') : '' }}" required maxlength="100" placeholder="e.g. 800–1,000 / month">
              </div>
            </label>
            <label>
              <span>Job Nature</span>
              <select name="employment_type" required>
                <option value="full_time" @selected(old('form_type') !== 'create' || old('employment_type') === 'full_time')>Full time</option>
                <option value="part_time" @selected(old('form_type') === 'create' && old('employment_type') === 'part_time')>Part time</option>
                <option value="contract" @selected(old('form_type') === 'create' && old('employment_type') === 'contract')>Contract</option>
              </select>
            </label>
            <label class="db-job-form__wide">
              <span>Description</span>
              <textarea name="description" rows="5" required maxlength="5000">{{ old('form_type') === 'create' ? old('description') : '' }}</textarea>
            </label>
          </div>
          <div class="db-modal__actions">
            <button type="button" class="db-btn db-btn--ghost" id="cancelJobCreateModal">Cancel</button>
            <button type="submit" class="db-btn">Create job</button>
          </div>
        </form>
      </dialog>
    @endif

    <section class="db-card" aria-labelledby="jobListTitle">
      <div class="db-card__head">
        <h2 class="db-card__title" id="jobListTitle">All job postings</h2>
        <span class="db-badge db-badge--info">{{ $jobPostings->count() }} total</span>
      </div>
      <div class="db-table-wrap">
        <table class="db-table">
          <thead>
            <tr>
              <th>Name</th>
              @if ($user->role === 'admin')
                <th>Employer</th>
              @endif
              <th>Country</th>
              <th>Salary</th>
              <th>Job Nature</th>
              <th>Status</th>
              <th>Posted</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($jobPostings as $jobPosting)
              @php($editing = old('form_type') === 'edit' && (int) old('job_posting_id') === $jobPosting->id)
              <tr>
                <td>
                  <strong>{{ $jobPosting->title }}</strong><br>
                  <span>{{ $jobPosting->category }}</span>
                </td>
                @if ($user->role === 'admin')
                  <td>{{ $jobPosting->employer?->company_name ?: ($jobPosting->employer?->role === 'admin' ? 'HireAisa Workforce' : $jobPosting->employer?->name) }}</td>
                @endif
                <td>{{ $jobPosting->location }}</td>
                <td>{{ $jobPosting->formatted_salary }}</td>
                <td>{{ str_replace('_', ' ', ucfirst($jobPosting->employment_type)) }}</td>
                <td><span class="db-job-status db-job-status--{{ $jobPosting->status }}">{{ ucfirst($jobPosting->status) }}</span></td>
                <td>{{ $jobPosting->created_at->format('M d, Y') }}</td>
                <td>
                  <details class="db-job-edit" @if ($editing) open @endif>
                    <summary class="db-btn db-btn--ghost">Edit</summary>
                    <form method="POST" action="{{ route('dashboard.jobs.update', $jobPosting) }}" class="db-job-form db-job-form--edit">
                      @csrf
                      @method('PATCH')
                      <input type="hidden" name="form_type" value="edit">
                      <input type="hidden" name="job_posting_id" value="{{ $jobPosting->id }}">
                      <label>
                        <span>Name</span>
                        <input name="title" value="{{ $editing ? old('title', $jobPosting->title) : $jobPosting->title }}" required maxlength="255">
                      </label>
                      <label>
                        <span>Country</span>
                        @php($selectedLocation = $editing ? old('location', $jobPosting->location) : $jobPosting->location)
                        <select name="location" required>
                          @if (! $countries->contains('name', $jobPosting->location))
                            <option value="{{ $jobPosting->location }}" @selected($selectedLocation === $jobPosting->location)>{{ $jobPosting->location }} (inactive or unavailable)</option>
                          @endif
                          @foreach ($countries as $country)
                            <option value="{{ $country->name }}" @selected($selectedLocation === $country->name)>{{ $country->name }}</option>
                          @endforeach
                        </select>
                      </label>
                      <label>
                        <span>Job Type</span>
                        <select name="category" required>
                          @foreach (\App\Models\JobPosting::CATEGORIES as $category)
                            <option value="{{ $category }}" @selected(($editing ? old('category', $jobPosting->category) : $jobPosting->category) === $category)>{{ $category }}</option>
                          @endforeach
                        </select>
                      </label>
                      <label>
                        <span>Salary</span>
                        @php($selectedCurrency = $editing ? old('salary_currency', $jobPosting->salary_currency ?? 'NONE') : ($jobPosting->salary_currency ?? 'NONE'))
                        <div class="db-salary-input">
                          <select name="salary_currency" aria-label="Salary currency" required>
                            <option value="NONE" @selected($selectedCurrency === 'NONE')>No currency</option>
                            @foreach (\App\Models\JobPosting::SALARY_CURRENCIES as $currencyCode => $currency)
                              <option value="{{ $currencyCode }}" @selected($selectedCurrency === $currencyCode)>{{ $currencyCode }} ({{ $currency['symbol'] }})</option>
                            @endforeach
                          </select>
                          <input name="salary" value="{{ $editing ? old('salary', $jobPosting->salary) : $jobPosting->salary }}" required maxlength="100" placeholder="e.g. 800–1,000 / month">
                        </div>
                      </label>
                      <label>
                        <span>Job Nature</span>
                        <select name="employment_type" required>
                          @foreach (['full_time' => 'Full time', 'part_time' => 'Part time', 'contract' => 'Contract'] as $value => $label)
                            <option value="{{ $value }}" @selected(($editing ? old('employment_type', $jobPosting->employment_type) : $jobPosting->employment_type) === $value)>{{ $label }}</option>
                          @endforeach
                        </select>
                      </label>
                      <label>
                        <span>Status</span>
                        <select name="status" required>
                          @foreach (['active', 'closed'] as $status)
                            <option value="{{ $status }}" @selected(($editing ? old('status', $jobPosting->status) : $jobPosting->status) === $status)>{{ ucfirst($status) }}</option>
                          @endforeach
                        </select>
                      </label>
                      <label class="db-job-form__wide">
                        <span>Description</span>
                        <textarea name="description" rows="5" required maxlength="5000">{{ $editing ? old('description', $jobPosting->description) : $jobPosting->description }}</textarea>
                      </label>
                      <button type="submit" class="db-btn">Save changes</button>
                    </form>
                  </details>
                  <form method="POST" action="{{ route('dashboard.jobs.destroy', $jobPosting) }}" class="db-job-delete" onsubmit="return confirm('Delete this job posting?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="db-btn db-btn--danger">Delete</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="{{ $user->role === 'admin' ? 8 : 7 }}">No job postings yet.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>
@if ($canCreate)
  <script>
    const jobCreateModal = document.getElementById('jobCreateModal');
    document.getElementById('openJobCreateModal').addEventListener('click', () => jobCreateModal.showModal());
    document.getElementById('closeJobCreateModal').addEventListener('click', () => jobCreateModal.close());
    document.getElementById('cancelJobCreateModal').addEventListener('click', () => jobCreateModal.close());
    jobCreateModal.addEventListener('click', (event) => {
      if (event.target === jobCreateModal) jobCreateModal.close();
    });
    @if ($errors->any() && old('form_type') === 'create')
      jobCreateModal.showModal();
    @endif
  </script>
@endif
@endsection
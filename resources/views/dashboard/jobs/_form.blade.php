<form method="POST" action="{{ route('dashboard.jobs.update', $jobPosting) }}" class="db-job-form db-job-edit-form">
  @csrf
  @method('PATCH')
  <div class="db-job-form__grid">
    <label>
      <span>Name</span>
      <input name="title" value="{{ old('title', $jobPosting->title) }}" required maxlength="255">
    </label>
    <label>
      <span>Country</span>
      @php($selectedLocation = old('location', $jobPosting->location))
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
          <option value="{{ $category }}" @selected(old('category', $jobPosting->category) === $category)>{{ $category }}</option>
        @endforeach
      </select>
    </label>
    <label>
      <span>Salary</span>
      @php($selectedCurrency = old('salary_currency', $jobPosting->salary_currency ?? 'NONE'))
      <div class="db-salary-input">
        <select name="salary_currency" aria-label="Salary currency" required>
          <option value="NONE" @selected($selectedCurrency === 'NONE')>No currency</option>
          @foreach (\App\Models\JobPosting::SALARY_CURRENCIES as $currencyCode => $currency)
            <option value="{{ $currencyCode }}" @selected($selectedCurrency === $currencyCode)>{{ $currencyCode }} ({{ $currency['symbol'] }})</option>
          @endforeach
        </select>
        <input name="salary" value="{{ old('salary', $jobPosting->salary) }}" required maxlength="100" placeholder="e.g. 800–1,000 / month">
      </div>
    </label>
    <label>
      <span>Job Nature</span>
      <select name="employment_type" required>
        @foreach (['full_time' => 'Full time', 'part_time' => 'Part time', 'contract' => 'Contract'] as $value => $label)
          <option value="{{ $value }}" @selected(old('employment_type', $jobPosting->employment_type) === $value)>{{ $label }}</option>
        @endforeach
      </select>
    </label>
    <label>
      <span>Status</span>
      <select name="status" required>
        @foreach (['active', 'closed'] as $status)
          <option value="{{ $status }}" @selected(old('status', $jobPosting->status) === $status)>{{ ucfirst($status) }}</option>
        @endforeach
      </select>
    </label>
    <label class="db-job-form__wide">
      <span>Description</span>
      <textarea name="description" rows="7" required maxlength="5000">{{ old('description', $jobPosting->description) }}</textarea>
    </label>
  </div>
  <div class="db-job-edit-actions">
    <a href="{{ route('dashboard.jobs.index') }}" class="db-btn db-btn--ghost">Cancel</a>
    <button type="submit" class="db-btn">Save changes</button>
  </div>
</form>

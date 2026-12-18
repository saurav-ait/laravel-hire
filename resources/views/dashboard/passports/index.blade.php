@extends('template.dashboard')

@section('dashboard-content')
@include('dashboard.partials.admin-sidebar', ['activeNav' => 'passports'])
<div class="db-scrim" id="dbScrim"></div>

<div class="db-main">
  <header class="db-topbar db-portal-topbar">
    <button type="button" class="db-menu-btn" id="dbMenuBtn" aria-label="Open menu" aria-expanded="false">
      <i class="fa-solid fa-bars" aria-hidden="true"></i>
    </button>
    <div class="db-topbar__actions">
      <span class="db-portal-user">{{ auth()->user()->name }} · Admin</span>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="db-btn db-btn--ghost">Log out</button>
      </form>
    </div>
  </header>

  <main class="db-content">
    <div class="db-page-head">
      <div>
        <span class="db-eyebrow">Dashboard <span>/ Passports</span></span>
        <h1 class="db-title">Passport records</h1>
      </div>
      <a href="{{ route('admin.passports.create') }}" class="db-btn">Add passport</a>
    </div>

    @if (session('status'))
      <p class="db-job-notice" role="status">{{ session('status') }}</p>
    @endif

    <section class="db-card db-passport-list">
      <form method="GET" action="{{ route('admin.passports.index') }}" class="db-passport-filters">
        <label>
          <span>Search by passport or name</span>
          <input type="search" name="search" value="{{ request('search') }}" placeholder="Passport number or name">
        </label>
        <label>
          <span>Interested country</span>
          <select name="country">
            <option value="">All countries</option>
            @foreach ($countries as $country)
              <option value="{{ $country->id }}" @selected((string) request('country') === (string) $country->id)>{{ $country->name }}</option>
            @endforeach
          </select>
        </label>
        <div class="db-passport-filter-actions">
          <button type="submit" class="db-btn">Filter</button>
          <a href="{{ route('admin.passports.index') }}" class="db-btn db-btn--ghost">Clear</a>
        </div>
      </form>

      <div class="db-card__head">
        <h2 class="db-card__title">Passports</h2>
        <span class="db-badge db-badge--info">{{ $passports->total() }} total</span>
      </div>
      <div class="db-table-wrap">
        <table class="db-table db-passport-table">
          <thead>
            <tr>
              <th>Passport number</th>
              <th>Holder</th>
              <th>Nationality</th>
              <th>Expiry date</th>
              <th>Interested country</th>
              <th>Interested job types</th>
              <th>Public listing</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($passports as $passport)
              <tr>
                <td><strong>{{ $passport->passport_number }}</strong></td>
                <td>{{ $passport->familyname }} {{ $passport->givenname }}</td>
                <td>{{ $passport->nationality }}</td>
                <td>{{ $passport->expiry_date->format('M d, Y') }}</td>
                <td>{{ $passport->country?->name ?? '—' }}</td>
                <td>{{ $passport->interestedJobTypes->pluck('job_type')->join(', ') ?: '—' }}</td>
                <td>{{ $passport->is_public ? 'Published' : 'Private' }}</td>
                <td>
                  <div class="db-passport-actions">
                    <a href="{{ route('admin.passports.show', $passport) }}" class="db-btn db-btn--ghost">View</a>
                    <a href="{{ route('admin.passports.edit', $passport) }}" class="db-btn db-btn--ghost">Edit</a>
                    <form method="POST" action="{{ route('admin.passports.destroy', $passport) }}" onsubmit="return confirm('Delete this passport record?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="db-btn db-btn--danger">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="8">No passport records found.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {{ $passports->links() }}
    </section>
  </main>
</div>
@endsection

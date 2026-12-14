@extends('template.dashboard')

@section('dashboard-content')
@include('dashboard.partials.admin-sidebar', ['activeNav' => 'countries'])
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
        <span class="db-eyebrow">Dashboard <span>/ Countries</span></span>
        <h1 class="db-title">Countries</h1>
      </div>
      <a href="{{ route('dashboard.jobs.index') }}" class="db-btn db-btn--ghost">Manage jobs</a>
    </div>

    @if (session('status'))
      <p class="db-job-notice" role="status">{{ session('status') }}</p>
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

    <section class="db-card db-country-create" aria-labelledby="createCountryTitle">
      <div class="db-card__head">
        <h2 class="db-card__title" id="createCountryTitle">Add a country</h2>
      </div>
      <form method="POST" action="{{ route('admin.countries.store') }}" class="db-job-form">
        @csrf
        <div class="db-job-form__grid">
          <label>
            <span>Country name</span>
            <input name="name" value="{{ old('name') }}" required maxlength="255">
          </label>
          <label>
            <span>Status</span>
            <select name="status" required>
              <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
              <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
            </select>
          </label>
        </div>
        <button type="submit" class="db-btn">Add country</button>
      </form>
    </section>

    <section class="db-card" aria-labelledby="countryListTitle">
      <div class="db-card__head">
        <h2 class="db-card__title" id="countryListTitle">Country list</h2>
        <span class="db-badge db-badge--info">{{ $countries->count() }} total</span>
      </div>
      <div class="db-table-wrap">
        <table class="db-table">
          <thead>
            <tr>
              <th>Country</th>
              <th>Status</th>
              <th>Update status</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($countries as $country)
              <tr>
                <td><strong>{{ $country->name }}</strong></td>
                <td>
                  <span class="db-badge {{ $country->status === 'active' ? 'db-badge--ok' : 'db-badge--bad' }}">
                    {{ ucfirst($country->status) }}
                  </span>
                </td>
                <td>
                  <form method="POST" action="{{ route('admin.countries.update', $country) }}" class="db-country-status-form">
                    @csrf
                    @method('PATCH')
                    <label class="db-sr-only" for="country-status-{{ $country->id }}">Status for {{ $country->name }}</label>
                    <select id="country-status-{{ $country->id }}" name="status" required>
                      <option value="active" @selected($country->status === 'active')>Active</option>
                      <option value="inactive" @selected($country->status === 'inactive')>Inactive</option>
                    </select>
                    <button type="submit" class="db-btn db-btn--ghost">Save</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="3">No countries have been added yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>
@endsection

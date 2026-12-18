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
        <span class="db-eyebrow">Dashboard <span>/ Jobs / Edit</span></span>
        <h1 class="db-title">Edit job posting</h1>
      </div>
      <a href="{{ route('dashboard.jobs.index') }}" class="db-btn db-btn--ghost">Back to jobs</a>
    </div>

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

    <section class="db-card db-job-edit-card" aria-labelledby="editJobTitle">
      <div class="db-card__head">
        <h2 class="db-card__title" id="editJobTitle">{{ $jobPosting->title }}</h2>
        <span class="db-job-status db-job-status--{{ $jobPosting->status }}">{{ ucfirst($jobPosting->status) }}</span>
      </div>
      @include('dashboard.jobs._form', ['jobPosting' => $jobPosting, 'countries' => $countries])
    </section>
  </main>
</div>
@endsection

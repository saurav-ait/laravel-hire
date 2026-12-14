@extends('template.dashboard')

@section('dashboard-content')
<div class="db-main db-main--full">
  <header class="db-topbar db-portal-topbar">
    <a href="{{ route('index') }}" class="db-portal-logo">Hire<span>Asia Workforce</span></a>
    <div class="db-topbar__actions">
      <span class="db-portal-user">{{ $user->name }}</span>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="db-btn db-btn--ghost">Log out</button>
      </form>
    </div>
  </header>

  <main class="db-content">
    <div class="db-page-head">
      <div>
        <span class="db-eyebrow">Welcome <span>Back!</span></span>
        <h1 class="db-title">{{ $user->role === 'candidate' ? 'Candidate Dashboard' : 'Employer Dashboard' }}</h1>
      </div>
      @if ($user->role === 'employer')
        <a href="{{ route('dashboard.jobs.index') }}" class="db-btn">Manage jobs</a>
      @else
        <a href="{{ route('index') }}" class="db-btn">Visit website</a>
      @endif
    </div>

    <section class="db-card db-portal-card" aria-labelledby="accountTitle">
      <div class="db-card__head">
        <h2 class="db-card__title" id="accountTitle">
          {{ $user->role === 'candidate' ? 'Candidate profile' : 'Employer profile' }}
        </h2>
        <span class="db-badge db-badge--info">Profile</span>
      </div>

      <p class="db-portal-intro">
        {{ $user->role === 'candidate'
          ? 'Your account is ready. Keep your contact details up to date so employers can reach you.'
          : 'Your employer account is ready. Your company details are shown below.' }}
      </p>

      <dl class="db-portal-profile">
        @if ($user->role === 'employer')
          <div>
            <dt>Company</dt>
            <dd>{{ $user->company_name }}</dd>
          </div>
        @endif
        <div>
          <dt>Contact name</dt>
          <dd>{{ $user->name }}</dd>
        </div>
        <div>
          <dt>Email</dt>
          <dd>{{ $user->email }}</dd>
        </div>
        @if ($user->role === 'candidate')
          <div>
            <dt>Phone</dt>
            <dd>{{ $user->phone ?: 'Not provided' }}</dd>
          </div>
          <div>
            <dt>Country</dt>
            <dd>{{ $user->country ?: 'Not provided' }}</dd>
          </div>
        @endif
        <div>
          <dt>Account type</dt>
          <dd>{{ ucfirst($user->role) }}</dd>
        </div>
      </dl>
    </section>
  </main>
</div>
@endsection

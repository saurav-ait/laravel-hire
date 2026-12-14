@extends('template.dashboard')
@section('dashboard-content')
@include('dashboard.partials.admin-sidebar', ['activeNav' => 'overview'])
<div class="db-scrim" id="dbScrim"></div>


<!-- ============================================================
     MAIN
============================================================ -->
<div class="db-main">

  <!-- Top bar -->
  <header class="db-topbar">
    <button type="button" class="db-menu-btn" id="dbMenuBtn" aria-label="Open menu" aria-expanded="false">
      <i class="fa-solid fa-bars" aria-hidden="true"></i>
    </button>

    <div class="db-search">
      <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
      <input type="search" id="dbSearch" placeholder="Search candidates by name, email or country" aria-label="Search candidates" />
    </div>

    <div class="db-topbar__actions">
      <button type="button" class="db-icon-btn" aria-label="Notifications">
        <i class="fa-regular fa-bell" aria-hidden="true"></i>
        <span class="db-icon-btn__dot"></span>
      </button>
      <span class="db-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
    </div>
  </header>


  <main class="db-content">

    <!-- Page heading -->
    <div class="db-page-head">
      <div>
        <span class="db-eyebrow">Welcome <span>{{ auth()->user()->name }}</span></span>
        <h1 class="db-title">Recruitment Overview</h1>
      </div>
      <a href="{{ route('admin.register') }}" class="db-btn"><i class="fa-solid fa-user-plus" aria-hidden="true"></i> Add Administrator</a>
    </div>

    <!-- ── Stat cards ── -->
    <section class="db-stats" aria-label="Key figures">
      <div class="db-card db-stat">
        <span class="db-stat__icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
        <div>
          <span class="db-stat__label">Candidates</span>
          <span class="db-stat__value">{{ number_format($candidateCount) }}</span>
          <span class="db-stat__trend">Registered accounts</span>
        </div>
      </div>

      <div class="db-card db-stat">
        <span class="db-stat__icon"><i class="fa-solid fa-briefcase" aria-hidden="true"></i></span>
        <div>
          <span class="db-stat__label">Employers</span>
          <span class="db-stat__value">{{ number_format($employerCount) }}</span>
          <span class="db-stat__trend">Registered accounts</span>
        </div>
      </div>

      <div class="db-card db-stat">
        <span class="db-stat__icon"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></span>
        <div>
          <span class="db-stat__label">Administrators</span>
          <span class="db-stat__value">{{ number_format($adminCount) }}</span>
          <span class="db-stat__trend">Administrator accounts</span>
        </div>
      </div>

      <div class="db-card db-stat">
        <span class="db-stat__icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
        <div>
          <span class="db-stat__label">Total Accounts</span>
          <span class="db-stat__value">{{ number_format($totalUsers) }}</span>
          <span class="db-stat__trend">All account types</span>
        </div>
      </div>
    </section>


    <!-- Account tables -->
    <div class="db-row db-row--3-2">
      <section class="db-card" id="candidates" aria-labelledby="candTitle">
        <div class="db-card__head">
          <h2 class="db-card__title" id="candTitle">Recent Candidates</h2>
        </div>
        <div class="db-table-wrap">
          <table class="db-table" id="dbTable">
            <thead>
              <tr><th>Candidate</th><th>Email</th><th>Country</th><th>Joined</th></tr>
            </thead>
            <tbody>
              @forelse ($recentCandidates as $candidate)
                <tr>
                  <td>
                    <div class="db-person">
                      <span class="db-avatar">{{ strtoupper(substr($candidate->name, 0, 2)) }}</span>
                      <div><span class="db-person__name">{{ $candidate->name }}</span></div>
                    </div>
                  </td>
                  <td>{{ $candidate->email }}</td>
                  <td>{{ $candidate->country ?: 'Not provided' }}</td>
                  <td>{{ $candidate->created_at->format('M d, Y') }}</td>
                </tr>
              @empty
                <tr><td colspan="4">No candidate accounts yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <p class="db-empty" id="dbEmpty">No candidates match your search.</p>
      </section>

      <section class="db-card" id="employers" aria-labelledby="employerTitle">
        <div class="db-card__head">
          <h2 class="db-card__title" id="employerTitle">Recent Employers</h2>
        </div>
        <div class="db-table-wrap">
          <table class="db-table">
            <thead>
              <tr><th>Company</th><th>Contact</th><th>Email</th></tr>
            </thead>
            <tbody>
              @forelse ($recentEmployers as $employer)
                <tr>
                  <td>{{ $employer->company_name }}</td>
                  <td>{{ $employer->name }}</td>
                  <td>{{ $employer->email }}</td>
                </tr>
              @empty
                <tr><td colspan="3">No employer accounts yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>
    </div>

  </main>
</div>
@endsection
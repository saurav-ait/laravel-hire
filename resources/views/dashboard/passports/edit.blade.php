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
        <span class="db-eyebrow">Dashboard <span>/ Passports / Edit</span></span>
        <h1 class="db-title">Edit passport record</h1>
      </div>
      <a href="{{ route('admin.passports.index') }}" class="db-btn db-btn--ghost">Back to passports</a>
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

    <section class="db-card db-passport-card">
      @include('dashboard.passports._form', [
        'formAction' => route('admin.passports.update', $passport),
        'isEdit' => true,
        'passport' => $passport,
        'countries' => $countries,
      ])
    </section>
  </main>
</div>
@endsection

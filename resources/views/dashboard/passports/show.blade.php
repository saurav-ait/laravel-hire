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
        <span class="db-eyebrow">Dashboard <span>/ Passports / Details</span></span>
        <h1 class="db-title">{{ $passport->familyname }} {{ $passport->givenname }}</h1>
      </div>
      <div class="db-page-actions">
        <a href="{{ route('admin.passports.index') }}" class="db-btn db-btn--ghost">Back to passports</a>
        <a href="{{ route('admin.passports.edit', $passport) }}" class="db-btn">Edit record</a>
      </div>
    </div>

    <section class="db-card db-passport-details">
      <h2 class="db-card__title">Personal information</h2>
      <dl class="db-passport-details__grid">
        <div><dt>Passport number</dt><dd>{{ $passport->passport_number }}</dd></div>
        <div><dt>Family name</dt><dd>{{ $passport->familyname }}</dd></div>
        <div><dt>Given name</dt><dd>{{ $passport->givenname }}</dd></div>
        <div><dt>Father's name</dt><dd>{{ $passport->father_name }}</dd></div>
        <div><dt>Mother's name</dt><dd>{{ $passport->mother_name }}</dd></div>
        <div><dt>Date of birth</dt><dd>{{ $passport->date_of_birth->format('M d, Y') }}</dd></div>
        <div><dt>Place of birth</dt><dd>{{ $passport->place_of_birth }}</dd></div>
        <div><dt>Gender</dt><dd>{{ $passport->gender }}</dd></div>
        <div><dt>Nationality</dt><dd>{{ $passport->nationality }}</dd></div>
        <div><dt>Marital status</dt><dd>{{ $passport->marital_status }}</dd></div>
        @if ($passport->spouse_name)
          <div><dt>Spouse name</dt><dd>{{ $passport->spouse_name }}</dd></div>
        @endif
        <div><dt>Occupation</dt><dd>{{ $passport->occupation ?: '—' }}</dd></div>
        <div><dt>Issue date</dt><dd>{{ $passport->issue_date->format('M d, Y') }}</dd></div>
        <div><dt>Expiry date</dt><dd>{{ $passport->expiry_date->format('M d, Y') }}</dd></div>
        <div><dt>Place of issue</dt><dd>{{ $passport->place_of_issue }}</dd></div>
        <div><dt>Interested country</dt><dd>{{ $passport->country?->name ?? '—' }}</dd></div>
        <div><dt>Interested job types</dt><dd>{{ $passport->interestedJobTypes->pluck('job_type')->join(', ') ?: '—' }}</dd></div>
        <div><dt>Address</dt><dd>{{ $passport->address ?: '—' }}</dd></div>
        <div><dt>Phone</dt><dd>{{ $passport->phone ?: '—' }}</dd></div>
        <div><dt>Email</dt><dd>{{ $passport->email ?: '—' }}</dd></div>
      </dl>
    </section>

    <section class="db-card db-passport-details">
      <h2 class="db-card__title">Passport files</h2>
      @if ($passport->files->isEmpty())
        <p class="db-passport-help">No files uploaded.</p>
      @else
        <ul class="db-passport-media-display">
          @foreach ($passport->files as $file)
            <li>
              <span><strong>{{ $file->file_type }}</strong> · {{ $file->original_name }}</span>
              <a href="{{ route('admin.passports.files.download', [$passport, $file]) }}" class="db-btn db-btn--ghost">Download</a>
            </li>
          @endforeach
        </ul>
      @endif
    </section>

    <section class="db-card db-passport-details">
      <h2 class="db-card__title">Video links</h2>
      @if ($passport->videoLinks->isEmpty())
        <p class="db-passport-help">No video links added.</p>
      @else
        <ul class="db-passport-media-display">
          @foreach ($passport->videoLinks as $videoLink)
            <li><a href="{{ $videoLink->url }}" target="_blank" rel="noopener noreferrer">{{ $videoLink->url }}</a></li>
          @endforeach
        </ul>
      @endif
    </section>
  </main>
</div>
@endsection

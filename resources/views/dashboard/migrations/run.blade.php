@extends('template.dashboard')

@section('dashboard-content')
<div class="db-main db-main--full">
  <header class="db-topbar db-portal-topbar">
    <a href="{{ route('dashboard.index') }}" class="db-portal-logo">Hire<span>Asia Workforce</span></a>
    <div class="db-topbar__actions">
      <span class="db-portal-user">{{ auth()->user()->name }} · Admin</span>
      <a href="{{ route('dashboard.index') }}" class="db-btn db-btn--ghost">Dashboard</a>
    </div>
  </header>

  <main class="db-content">
    <div class="db-page-head">
      <div>
        <span class="db-eyebrow">Admin <span>/ Temporary deployment tool</span></span>
        <h1 class="db-title">Run database migrations</h1>
      </div>
    </div>

    <section class="db-card db-migration-card">
      <p class="db-migration-warning">
        This runs pending Laravel migrations against the configured database. Confirm your database settings and backup before continuing.
        Disable this tool and remove its route after deployment.
      </p>

      @if ($migrationSucceeded === true)
        <p class="db-job-notice" role="status">Migrations completed successfully.</p>
      @elseif ($migrationSucceeded === false)
        <p class="db-job-errors" role="alert">The migration command failed. Review the output and Laravel logs.</p>
      @endif

      @if ($migrationOutput !== null)
        <pre class="db-migration-output">{{ $migrationOutput }}</pre>
      @endif

      <form method="POST" action="{{ route('admin.migrations.run') }}" class="db-job-form">
        @csrf
        <label>
          <span>Temporary migration token</span>
          <input type="password" name="migration_token" required minlength="32" maxlength="255" autocomplete="off">
        </label>
        @error('migration_token')
          <span class="db-job-errors" role="alert">{{ $message }}</span>
        @enderror
        <button type="submit" class="db-btn">Run migrations</button>
      </form>
    </section>
  </main>
</div>
@endsection

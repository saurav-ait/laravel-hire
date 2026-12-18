<aside class="db-sidebar" id="dbSidebar" aria-label="Dashboard navigation">
  <a href="{{ route('index') }}" class="db-brand" aria-label="HireAisa Workforce home">
    <svg viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
      <line x1="0" y1="14" x2="10" y2="14" stroke="#f68c1f" stroke-width="2.5" stroke-linecap="round"/>
      <line x1="2" y1="19" x2="9" y2="19" stroke="#f68c1f" stroke-width="2.5" stroke-linecap="round"/>
      <line x1="0" y1="24" x2="10" y2="24" stroke="#f68c1f" stroke-width="2.5" stroke-linecap="round"/>
      <circle cx="24" cy="19" r="12" fill="#f68c1f"/>
      <circle cx="24" cy="19" r="9" fill="#161c27"/>
      <line x1="24" y1="19" x2="24" y2="13" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/>
      <line x1="24" y1="19" x2="29" y2="21" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/>
      <circle cx="24" cy="19" r="1.2" fill="#fff"/>
    </svg>
    <span>Hire<span class="co">Asia</span></span>
  </a>

  <nav class="db-nav" aria-label="Main dashboard navigation">
    <span class="db-nav__label">Main</span>
    <ul class="db-nav__list">
      <li>
        <a href="{{ route('dashboard.index') }}" class="db-nav__link {{ $activeNav === 'overview' ? 'is-active' : '' }}" @if ($activeNav === 'overview') aria-current="page" @endif>
          <i class="fa-solid fa-chart-pie" aria-hidden="true"></i> Overview
        </a>
      </li>
      <li><a href="#" class="db-nav__link"><i class="fa-solid fa-users" aria-hidden="true"></i> Candidates <span class="db-nav__badge">{{ $candidateCount }}</span></a></li>
      <li><a href="#" class="db-nav__link"><i class="fa-regular fa-building" aria-hidden="true"></i> Employers <span class="db-nav__badge">{{ $employerCount }}</span></a></li>
      <li><a href="{{ route('admin.register') }}" class="db-nav__link"><i class="fa-solid fa-user-shield" aria-hidden="true"></i> Administrators</a></li>
      <li>
        <a href="{{ route('dashboard.jobs.index') }}" class="db-nav__link {{ $activeNav === 'jobs' ? 'is-active' : '' }}" @if ($activeNav === 'jobs') aria-current="page" @endif>
          <i class="fa-solid fa-briefcase" aria-hidden="true"></i> Jobs <span class="db-nav__badge">{{ $jobCount }}</span>
        </a>
      </li>
      <li>
        <a href="{{ route('admin.countries.index') }}" class="db-nav__link {{ $activeNav === 'countries' ? 'is-active' : '' }}" @if ($activeNav === 'countries') aria-current="page" @endif>
          <i class="fa-solid fa-earth-americas" aria-hidden="true"></i> Countries
        </a>
      </li>
      <li>
        <a href="{{ route('admin.passports.index') }}" class="db-nav__link {{ $activeNav === 'passports' ? 'is-active' : '' }}" @if ($activeNav === 'passports') aria-current="page" @endif>
          <i class="fa-solid fa-passport" aria-hidden="true"></i> Passports <span class="db-nav__badge">{{ $passportCount }}</span>
        </a>
      </li>
    </ul>
  </nav>

  <div class="db-user">
    <span class="db-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
    <div>
      <span class="db-user__name">{{ auth()->user()->name }}</span>
      <span class="db-user__role">Administrator</span>
    </div>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="db-user__logout" aria-label="Log out">
        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
      </button>
    </form>
  </div>
</aside>

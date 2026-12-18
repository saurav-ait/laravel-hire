<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>
    @if (request()->routeIs('jobs.index'))
      Job Listings | HireAisa Workforce
    @elseif (request()->routeIs('employers.index'))
      Employer Listing | HireAisa Workforce
    @elseif (request()->routeIs('candidates.index'))
      Candidate Listing | HireAisa Workforce
    @else
      HireAisa Workforce
    @endif
  </title>

  <!--
    FONTS
    Nunito 700/800 — logo, headings, buttons, ghost step numbers
    Open Sans 400/600 — nav, body text, inputs, placeholders
  -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet" />

  <!--
    ICONS — Font Awesome 6 Free
    The original template ships a Flaticon custom webfont for the step icons.
    Swap "fa-solid fa-*" with your Flaticon class names if you have them.
  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
  integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">

  <!-- SECTION STYLES -->
  <link rel="stylesheet" href="{{ asset('css/hero-section.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/how-it-works.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/who-we-are.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/what-we-serve.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/country-section.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/we-serve-overseas.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/recruitement-process.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/operation-process.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/way-of-presenting.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/sectors-section.css') }}" />

  <!-- Lottie Web player — renders the animated globe -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
  <link rel="stylesheet" href="{{ asset('css/contact-foreign.css') }}" />

  <link rel="stylesheet" href="{{ asset('css/footer.css') }}" />
  @if (request()->routeIs('jobs.index'))
    <link rel="stylesheet" href="{{ asset('css/job-list.css') }}" />
  @elseif (request()->routeIs('employers.index'))
    <link rel="stylesheet" href="{{ asset('css/employee-list.css') }}" />
  @elseif (request()->routeIs('candidates.index'))
    <link rel="stylesheet" href="{{ asset('css/employee-list.css') }}" />
  @endif

  <style>
    /* Preloader */
    .preloader {
      position: fixed;
      inset: 0;
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #fff;
      transition: opacity 0.4s ease, visibility 0.4s ease;
    }
    .preloader.hidden {
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
    }
    .preloader__inner {
      text-align: center;
    }
    .preloader__spinner {
      width: 58px;
      height: 58px;
      border: 6px solid rgba(246, 140, 31, 0.2);
      border-top-color: #f68c1f;
      border-radius: 50%;
      animation: preloader-spin 1.2s linear infinite;
      margin: 0 auto 16px;
    }
    .preloader__text {
      font-family: 'Open Sans', sans-serif;
      color: #1a1a1a;
      font-size: 0.95rem;
      letter-spacing: 0.05em;
    }
    .noscript-banner {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 10000;
      background: #161c27;
      color: #f5f5f5;
      border-bottom: 3px solid #f68c1f;
      padding: 14px 16px;
      text-align: center;
      font-family: 'Open Sans', sans-serif;
      font-size: 0.95rem;
      letter-spacing: 0.025em;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.18);
    }
    .noscript-banner strong {
      color: #f68c1f;
    }
    .noscript-close-checkbox {
      position: absolute;
      left: -9999px;
      visibility: hidden;
    }
    .noscript-banner {
      transition: opacity 0.25s ease, transform 0.25s ease;
    }
    .noscript-close-checkbox:checked + .noscript-banner {
      opacity: 0;
      transform: translateY(-10px);
      visibility: hidden;
      pointer-events: none;
    }
    .noscript-close {
      position: absolute;
      top: 12px;
      right: 14px;
      width: 28px;
      height: 28px;
      line-height: 28px;
      text-align: center;
      border-radius: 50%;
      border: 1px solid rgba(255,255,255,0.38);
      color: #fff;
      background: rgba(255,255,255,0.08);
      cursor: pointer;
      font-size: 1.1rem;
      font-weight: 700;
      text-decoration: none;
    }
    .noscript-close:hover {
      background: rgba(255,255,255,0.16);
    }
    .topbar {
      background: #f7f7f7;
      color: #161c27;
      font-family: 'Open Sans', sans-serif;
      font-weight: 300;
      font-size: 12px;
      letter-spacing: 0.2px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 20px;
      min-height: 40px;
      height: 40px;
      border-bottom: 1px solid rgba(22, 28, 39, 0.08);
    }
    .topbar__left,
    .topbar__right {
      display: flex;
      align-items: center;
      gap: 18px;
    }
    .topbar__item {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: #6b7280;
      text-decoration: none;
    }
    .topbar__item:hover {
      color: #f68c1f;
    }
    .topbar__icon {
      width: 16px;
      text-align: center;
      color: #6b7280;
    }
    .topbar__social {
      display: inline-flex;
      align-items: center;
      gap: 12px;
    }
    .topbar__social a,
    .topbar__social-toggle {
      color: #6b7280;
      text-decoration: none;
      font-size: 0.95rem;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .topbar__social a:hover,
    .topbar__social-toggle:hover {
      color: #f68c1f;
    }
    .topbar__social-links {
      display: inline-flex;
      gap: 12px;
    }
    @media (max-width: 768px) {
      .topbar {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
        padding: 12px 16px;
      }
      .topbar__left,
      .topbar__right {
        flex-wrap: wrap;
        justify-content: center;
      }
      .topbar__left {
        gap: 12px;
      }
      .topbar__right {
        gap: 12px;
      }
      .topbar__item {
        width: 100%;
        justify-content: center;
        padding: 6px 0;
      }
      .topbar__social {
        justify-content: center;
        width: 100%;
      }
      .topbar__social-links {
        display: none;
      }
      .topbar__social-toggle {
        justify-content: center;
        width: 100%;
        padding: 8px 0;
      }
    }
    .sr-only {
      position: absolute;
      width: 1px;
      height: 1px;
      margin: -1px;
      padding: 0;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      clip-path: inset(50%);
      border: 0;
      white-space: nowrap;
    }
    @keyframes preloader-spin {
      to { transform: rotate(360deg); }
    }
  </style>
</head>
<body>
<div class="preloader" id="pagePreloader" aria-hidden="true">
  <div class="preloader__inner">
    <div class="preloader__spinner"></div>
    <div class="preloader__text">Loading HireAisa Workforce...</div>
  </div>
</div>
<noscript>
  <input type="checkbox" id="noscriptClose" class="noscript-close-checkbox" />
  <div class="noscript-banner" role="alert">
    <label for="noscriptClose" class="noscript-close" aria-label="Dismiss message">
      ×
      <span class="sr-only">Dismiss this warning</span>
    </label>
    <strong>JavaScript is disabled.</strong> Some site features may not work correctly.
  </div>
</noscript>
<div class="topbar">
  <div class="topbar__left">
    <a href="tel:+8801711924102" class="topbar__item">
      <span class="topbar__icon"><i class="fa-solid fa-phone"></i></span>
      <span>+8801711924102</span>
    </a>
    <a href="mailto:hireasiaworkforce@gmail.com" class="topbar__item">
      <span class="topbar__icon"><i class="fa-solid fa-envelope"></i></span>
      <span>hireasiaworkforce@gmail.com</span>
    </a>
  </div>
  <div class="topbar__right topbar__social" aria-label="Social media links">
    <a href="#" aria-label="Open social links" class="topbar__item topbar__social-toggle">
      <span class="topbar__icon"><i class="fa-solid fa-share-nodes"></i></span>
      <span>Social</span>
    </a>
    <div class="topbar__social-links">
      <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
      <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
      <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
      <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
    </div>
  </div>
</div>

<!-- ============================================================
     HEADER
     CSS:  .hc-header, .hc-header__inner, .hc-logo, .hc-nav,
           .hc-header__auth, .hc-auth-btn, .hc-hamburger
============================================================ -->
<header class="hc-header" id="site-header">
  <div class="hc-header__inner">

    <!-- Logo -->
    <a href="{{ route('index') }}" class="hc-logo" aria-label="HireAisa Workforce home">
      <!-- Clock icon with speed lines — inline SVG replicates the template logo -->
      <div class="hc-logo__icon" aria-hidden="true">
        <svg viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg">
          <!-- Speed lines left of the clock -->
          <line x1="0" y1="14" x2="10" y2="14" stroke="#f68c1f" stroke-width="2.5" stroke-linecap="round"/>
          <line x1="2" y1="19" x2="9"  y2="19" stroke="#f68c1f" stroke-width="2.5" stroke-linecap="round"/>
          <line x1="0" y1="24" x2="10" y2="24" stroke="#f68c1f" stroke-width="2.5" stroke-linecap="round"/>
          <!-- Clock circle -->
          <circle cx="24" cy="19" r="12" fill="#f68c1f"/>
          <circle cx="24" cy="19" r="9"  fill="#fff"/>
          <!-- Clock hands -->
          <line x1="24" y1="19" x2="24" y2="13" stroke="#1a1a1a" stroke-width="1.8" stroke-linecap="round"/>
          <line x1="24" y1="19" x2="29" y2="21" stroke="#1a1a1a" stroke-width="1.8" stroke-linecap="round"/>
          <circle cx="24" cy="19" r="1.2" fill="#1a1a1a"/>
        </svg>
      </div>
      <span class="hc-logo__text">Hire<span class="logo-co">Asia Workforce</span></span>
    </a>

    <!-- Primary nav -->
    <nav class="hc-nav" id="mainNav" aria-label="Main navigation">
      <ul class="hc-nav__list">

        <li class="hc-nav__item hc-nav__item--active">
          <a href="{{ route('index') }}" class="hc-nav__link">
            Home <i class="fa-solid fa-chevron-down chevron" aria-hidden="true"></i>
          </a>
          <ul class="hc-dropdown">
            <li><a href="#">About Us</a></li>
            <!--<li><a href="#">Home 2 – Job Consultancy</a></li>-->
            <!--<li><a href="#">Home 3 – Human Resource</a></li>-->
          </ul>
        </li>

        <!--<li class="hc-nav__item">-->
        <!--  <a href="#" class="hc-nav__link">-->
        <!--    Pages <i class="fa-solid fa-chevron-down chevron" aria-hidden="true"></i>-->
        <!--  </a>-->
        <!--  <ul class="hc-dropdown">-->
        <!--    <li><a href="#">About Us</a></li>-->
        <!--    <li><a href="#">Pricing</a></li>-->
        <!--    <li><a href="#">FAQ</a></li>-->
        <!--    <li><a href="#">Contact</a></li>-->
        <!--  </ul>-->
        <!--</li>-->

        <li class="hc-nav__item">
          <a href="#" class="hc-nav__link">
            Jobs <i class="fa-solid fa-chevron-down chevron" aria-hidden="true"></i>
          </a>
          <ul class="hc-dropdown">
            <li><a href="{{ route('jobs.index') }}">Job Listing</a></li>
            <!--<li><a href="#">Job Grid</a></li>-->
            <!--<li><a href="#">Job Detail</a></li>-->
            <!--<li><a href="#">Apply for Job</a></li>-->
          </ul>
        </li>

        <li class="hc-nav__item">
          <a href="#" class="hc-nav__link">
            Employers <i class="fa-solid fa-chevron-down chevron" aria-hidden="true"></i>
          </a>
          <ul class="hc-dropdown">
            <li><a href="{{ route('employers.index') }}">Employer Listing</a></li>
            <!--<li><a href="#">Employer Profile</a></li>-->
            <!--<li><a href="#">Post a Job</a></li>-->
          </ul>
        </li>

        <li class="hc-nav__item">
          <a href="#" class="hc-nav__link">
            Candidates <i class="fa-solid fa-chevron-down chevron" aria-hidden="true"></i>
          </a>
          <ul class="hc-dropdown">
            <li><a href="{{ route('candidates.index') }}">Candidate Listing</a></li>
            <!--<li><a href="#">Candidate Profile</a></li>-->
            <!--<li><a href="#">Upload Resume</a></li>-->
          </ul>
        </li>

        <!--<li class="hc-nav__item">-->
        <!--  <a href="#" class="hc-nav__link">-->
        <!--    Blog <i class="fa-solid fa-chevron-down chevron" aria-hidden="true"></i>-->
        <!--  </a>-->
        <!--  <ul class="hc-dropdown">-->
        <!--    <li><a href="#">Blog List</a></li>-->
        <!--    <li><a href="#">Blog Detail</a></li>-->
        <!--  </ul>-->
        <!--</li>-->

      </ul>
    </nav>

    <div class="hc-header__auth">
      @auth
        <span>{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
        @if (auth()->user()->role === 'admin')
          <a href="{{ route('admin.register') }}" class="hc-auth-btn">Add Admin</a>
        @endif
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="hc-auth-btn">Log out</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="hc-auth-btn">
          <i class="fa-solid fa-lock" aria-hidden="true"></i>
          Login
        </a>
        <a href="{{ route('register') }}" class="hc-auth-btn">Register</a>
      @endauth
    </div>

    <!-- Mobile hamburger (shown via CSS at ≤992px) -->
    <button class="hc-hamburger" id="hamburger" aria-label="Toggle navigation" aria-expanded="false">
      <span></span>
      <span></span>
      <span></span>
    </button>

  </div>
</header>
<!-- /HEADER -->
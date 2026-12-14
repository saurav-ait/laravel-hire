<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Login – HireAisa Workforce</title>

<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="stylesheet" href="{{ asset('css/loginpanel.css') }}" />
</head>
<body class="lp-body">

<header class="lp-topbar">
  <div class="lp-topbar__inner">
    <a href="{{ route('index') }}" class="lp-logo" aria-label="HireAisa Workforce home">
      <svg viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <line x1="0" y1="14" x2="10" y2="14" stroke="#f68c1f" stroke-width="2.5" stroke-linecap="round"/>
        <line x1="2" y1="19" x2="9" y2="19" stroke="#f68c1f" stroke-width="2.5" stroke-linecap="round"/>
        <line x1="0" y1="24" x2="10" y2="24" stroke="#f68c1f" stroke-width="2.5" stroke-linecap="round"/>
        <circle cx="24" cy="19" r="12" fill="#f68c1f"/>
        <circle cx="24" cy="19" r="9" fill="#fff"/>
        <line x1="24" y1="19" x2="24" y2="13" stroke="#1a1a1a" stroke-width="1.8" stroke-linecap="round"/>
        <line x1="24" y1="19" x2="29" y2="21" stroke="#1a1a1a" stroke-width="1.8" stroke-linecap="round"/>
        <circle cx="24" cy="19" r="1.2" fill="#1a1a1a"/>
      </svg>
      <span>Hire<span class="lp-logo__accent">Aisa Workforce</span></span>
    </a>
  </div>
</header>

<main class="lp-main">
  <div class="lp-wrap">
    <aside class="lp-aside">
      <span class="lp-aside__eyebrow">Welcome <span>Back!</span></span>
      <h1 class="lp-aside__title">Access Your HireAisa Account</h1>
      <p class="lp-aside__text">Manage your profile, applications and recruitment dashboard.</p>
      <ul class="lp-perks">
        <li><i class="fa-regular fa-circle-check"></i><span>Track job applications and progress</span></li>
        <li><i class="fa-regular fa-circle-check"></i><span>Keep your candidate or employer profile updated</span></li>
        <li><i class="fa-regular fa-circle-check"></i><span>Get support throughout the recruitment process</span></li>
      </ul>
    </aside>

    <section class="lp-panel">
      <header class="lp-head">
        <h2 class="lp-head__title" id="lpTitle">Login to Your Account</h2>
        <p class="lp-head__sub">Choose your account type, then enter your credentials.</p>
      </header>

      @if (session('status'))
        <div class="lp-success" role="status">{{ session('status') }}</div>
      @endif

      @if ($errors->any())
        <div class="lp-alert" role="alert">
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <form class="lp-form" id="loginForm" method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <div class="lp-field">
          <label class="lp-label" for="lpRole">Login as</label>
          <select class="lp-input lp-role" id="lpRole" name="role" required>
            <option value="candidate" @selected(old('role', 'candidate') === 'candidate')>Candidate</option>
            <option value="employer" @selected(old('role') === 'employer')>Employer</option>
            <option value="admin" @selected(old('role') === 'admin')>Administrator</option>
          </select>
        </div>
        <div class="lp-field">
          <label class="lp-label" for="lpEmail">Email Address</label>
          <div class="lp-input-wrap">
            <i class="fa-regular fa-envelope lp-icon" aria-hidden="true"></i>
            <input class="lp-input @error('email') is-invalid @enderror" type="email" id="lpEmail" name="email"
                   value="{{ old('email') }}" placeholder="Enter your email" autocomplete="email" required autofocus />
          </div>
        </div>

        <div class="lp-field">
          <label class="lp-label" for="lpPassword">Password</label>
          <div class="lp-input-wrap">
            <i class="fa-solid fa-lock lp-icon" aria-hidden="true"></i>
            <input class="lp-input" type="password" id="lpPassword" name="password"
                   placeholder="Enter your password" autocomplete="current-password" required />
            <button type="button" class="lp-toggle-pw" id="lpTogglePw" aria-label="Show password">
              <i class="fa-regular fa-eye" aria-hidden="true"></i>
            </button>
          </div>
        </div>

        <div class="lp-options">
          <label class="lp-check">
            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} /> Remember me
          </label>
          <span class="lp-muted">Forgot your password? Contact support.</span>
        </div>

        <button type="submit" class="lp-submit" id="lpSubmit">Login</button>
      </form>

      <div class="lp-divider">or</div>

      <a href="https://wa.me/+8801711924102?text=I%20need%20help%20with%20my%20account" class="lp-alt">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Need help? Chat on WhatsApp
      </a>

      <p class="lp-foot">
        Don’t have an account? <a href="{{ route('register') }}" class="lp-link">Sign Up</a>
      </p>
    </section>
  </div>
</main>

<script>
(function () {
  'use strict';
  var form     = document.getElementById('loginForm');
  var pw       = document.getElementById('lpPassword');
  var togglePw = document.getElementById('lpTogglePw');
  var submit   = document.getElementById('lpSubmit');
  togglePw.addEventListener('click', function () {
    var show = pw.type === 'password';
    pw.type = show ? 'text' : 'password';
    togglePw.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    togglePw.firstElementChild.className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
  });

  form.addEventListener('submit', function () {
    submit.disabled = true;
    submit.textContent = 'Logging in…';
  });
})();
</script>
</body>
</html>
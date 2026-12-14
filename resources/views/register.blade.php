<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>{{ ($adminRegistration ?? false) ? 'Create Admin Account' : 'Create Account' }} – HireAisa Workforce</title>

<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="stylesheet" href="{{ asset('css/registerpanel.css') }}" />
</head>
<body class="rg-body">

<!-- ============================================================
     TOP BAR
============================================================ -->
<header class="rg-topbar">
  <div class="rg-topbar__inner">
    <a href="{{ route('index') }}" class="rg-logo" aria-label="HireAisa Workforce home">
      <svg viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <line x1="0" y1="14" x2="10" y2="14" stroke="#f68c1f" stroke-width="2.5" stroke-linecap="round"/>
        <line x1="2" y1="19" x2="9"  y2="19" stroke="#f68c1f" stroke-width="2.5" stroke-linecap="round"/>
        <line x1="0" y1="24" x2="10" y2="24" stroke="#f68c1f" stroke-width="2.5" stroke-linecap="round"/>
        <circle cx="24" cy="19" r="12" fill="#f68c1f"/>
        <circle cx="24" cy="19" r="9"  fill="#fff"/>
        <line x1="24" y1="19" x2="24" y2="13" stroke="#1a1a1a" stroke-width="1.8" stroke-linecap="round"/>
        <line x1="24" y1="19" x2="29" y2="21" stroke="#1a1a1a" stroke-width="1.8" stroke-linecap="round"/>
        <circle cx="24" cy="19" r="1.2" fill="#1a1a1a"/>
      </svg>
      <span>Hire<span class="co">Asia Workforce</span></span>
    </a>
    <span class="rg-topbar__link">
      @if (($adminRegistration ?? false) && auth()->check())
        Signed in as {{ auth()->user()->name }} · <a href="{{ route('index') }}" class="rg-link">Home</a>
      @else
        Already have an account? <a href="{{ route('login') }}" class="rg-link">Login</a>
      @endif
    </span>
  </div>
</header>


<!-- ============================================================
     REGISTER
============================================================ -->
<main class="rg-main">
  <div class="rg-wrap">

    <!-- LEFT: why register -->
    <aside class="rg-aside">
      <span class="rg-aside__eyebrow">Join <span>Us!</span></span>
      <h1 class="rg-aside__title">Start Your Journey With HireAisa Workforce</h1>
      <p class="rg-aside__text">
        Create a free account to apply for jobs in Serbia and the Balkans, or to hire
        verified Asian workers for your company.
      </p>

      <ul class="rg-perks">
        <li>
          <i class="fa-regular fa-circle-check" aria-hidden="true"></i>
          <span>End-to-end support from screening to visa and arrival</span>
        </li>
        <li>
          <i class="fa-regular fa-circle-check" aria-hidden="true"></i>
          <span>Verified candidates with work videos and CVs</span>
        </li>
        <li>
          <i class="fa-regular fa-circle-check" aria-hidden="true"></i>
          <span>Work permit and residency documentation handled for you</span>
        </li>
        <li>
          <i class="fa-regular fa-circle-check" aria-hidden="true"></i>
          <span>Licensed by the Romanian Government Employment Agency</span>
        </li>
      </ul>

      <div class="rg-aside__contact">
        Need help registering? Call
        <a href="tel:+8801711924102">+8801711924102</a>
      </div>
    </aside>

    <!-- RIGHT: form -->
    <section class="rg-panel">

      <div id="rgFormArea">
        <header class="rg-head">
          <h2 class="rg-head__title">{{ ($adminRegistration ?? false) ? 'Create Administrator Account' : 'Create Your Account' }}</h2>
          <p class="rg-head__sub">{{ ($adminRegistration ?? false) ? 'Only administrators can create another administrator account.' : 'Register as a candidate or employer. All displayed fields are required.' }}</p>
        </header>

        @if ($errors->any())
          <div class="rg-validation-alert" role="alert">
            @foreach ($errors->all() as $error)
              <div>{{ $error }}</div>
            @endforeach
          </div>
        @endif

        @if (session('status'))
          <div class="rg-notice" role="status">{{ session('status') }}</div>
        @endif

        @if ($adminRegistration ?? false)
        <form class="rg-form" id="registerForm" method="POST" action="{{ route('admin.register.store') }}">
          @csrf
          <div class="rg-field rg-field--full">
            <label class="rg-label" for="rgName">Administrator Name</label>
            <input class="rg-input @error('name') is-invalid @enderror" type="text" id="rgName" name="name"
                   value="{{ old('name') }}" autocomplete="name" required />
            @error('name')<p class="rg-error">{{ $message }}</p>@enderror
          </div>
          <div class="rg-field rg-field--full">
            <label class="rg-label" for="rgEmail">Administrator Email</label>
            <input class="rg-input @error('email') is-invalid @enderror" type="email" id="rgEmail" name="email"
                   value="{{ old('email') }}" autocomplete="email" required />
            @error('email')<p class="rg-error">{{ $message }}</p>@enderror
          </div>
          <div class="rg-field">
            <label class="rg-label" for="rgPassword">Password</label>
            <input class="rg-input @error('password') is-invalid @enderror" type="password" id="rgPassword" name="password"
                   autocomplete="new-password" required />
            @error('password')<p class="rg-error">{{ $message }}</p>@enderror
          </div>
          <div class="rg-field">
            <label class="rg-label" for="rgConfirm">Confirm Password</label>
            <input class="rg-input" type="password" id="rgConfirm" name="password_confirmation"
                   autocomplete="new-password" required />
          </div>
          <div class="rg-field rg-field--full">
            <button type="submit" class="rg-submit" id="rgSubmit">Create Admin Account</button>
          </div>
        </form>
        @else
        <form class="rg-form" id="registerForm" method="POST" action="{{ route('register.store') }}">
          @csrf

          <!-- Account type -->
          <div class="rg-field rg-field--full">
            <span class="rg-label" id="rgTypeLabel">I am registering as</span>
            <div class="rg-types" role="radiogroup" aria-labelledby="rgTypeLabel">
              <label class="rg-type">
                <input type="radio" name="account_type" value="candidate" {{ old('account_type', 'candidate') === 'candidate' ? 'checked' : '' }} />
                <span class="rg-type__box">
                  <i class="fa-solid fa-user-tie" aria-hidden="true"></i>
                  <span>
                    <span class="rg-type__name">Candidate</span>
                    <span class="rg-type__hint">Looking for work</span>
                  </span>
                </span>
              </label>
              <label class="rg-type">
                <input type="radio" name="account_type" value="employer" {{ old('account_type') === 'employer' ? 'checked' : '' }} />
                <span class="rg-type__box">
                  <i class="fa-solid fa-building" aria-hidden="true"></i>
                  <span>
                    <span class="rg-type__name">Employer</span>
                    <span class="rg-type__hint">Hiring workers</span>
                  </span>
                </span>
              </label>
            </div>
            @error('account_type')<p class="rg-error">{{ $message }}</p>@enderror
          </div>

          <!-- Full name -->
          <div class="rg-field rg-field--full">
            <label class="rg-label" for="rgName" id="rgNameLabel">Full Name</label>
            <div class="rg-input-wrap">
              <i class="fa-regular fa-user rg-icon" aria-hidden="true"></i>
              <input class="rg-input" type="text" id="rgName" name="name"
                     value="{{ old('name') }}" placeholder="Enter your full name" autocomplete="name" required />
            </div>
            @error('name')<p class="rg-error" role="alert">{{ $message }}</p>@enderror
          </div>

          <!-- Company (employer only) -->
          <div class="rg-field rg-field--full" id="rgCompanyField" @if (old('account_type', 'candidate') !== 'employer') hidden @endif>
            <label class="rg-label" for="rgCompany">Company Name</label>
            <div class="rg-input-wrap">
              <i class="fa-regular fa-building rg-icon" aria-hidden="true"></i>
              <input class="rg-input" type="text" id="rgCompany" name="company_name"
                     value="{{ old('company_name') }}" placeholder="Enter your company name" autocomplete="organization"
                     @if (old('account_type', 'candidate') !== 'employer') disabled @else required @endif />
            </div>
            @error('company_name')<p class="rg-error" role="alert">{{ $message }}</p>@enderror
          </div>

          <!-- Email -->
          <div class="rg-field">
            <label class="rg-label" for="rgEmail">Email Address</label>
            <div class="rg-input-wrap">
              <i class="fa-regular fa-envelope rg-icon" aria-hidden="true"></i>
              <input class="rg-input" type="email" id="rgEmail" name="email"
                     value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required />
            </div>
            @error('email')<p class="rg-error" role="alert">{{ $message }}</p>@enderror
          </div>

          <!-- Mobile number (candidates) -->
          <div class="rg-field" id="rgPhoneField" @if (old('account_type', 'candidate') === 'employer') hidden @endif>
            <label class="rg-label" for="rgPhone">Mobile Number</label>
            <div class="rg-input-wrap">
              <i class="fa-solid fa-phone rg-icon" aria-hidden="true"></i>
              <input class="rg-input" type="tel" id="rgPhone" name="phone"
                     value="{{ old('phone') }}" placeholder="+880 1XXX XXXXXX" autocomplete="tel"
                     @if (old('account_type', 'candidate') === 'employer') disabled @else required @endif />
            </div>
            @error('phone')<p class="rg-error" role="alert">{{ $message }}</p>@enderror
          </div>

          <!-- Country -->
          <div class="rg-field rg-field--full" id="rgCountryField" @if (old('account_type', 'candidate') === 'employer') hidden @endif>
            <label class="rg-label" for="rgCountry" id="rgCountryLabel">Country of Residence</label>
            <div class="rg-input-wrap">
              <i class="fa-solid fa-earth-asia rg-icon" aria-hidden="true"></i>
              <select class="rg-select" id="rgCountry" name="country"
                @if (old('account_type', 'candidate') === 'employer') disabled @else required @endif>
                <option value="">Select your country</option>
                @foreach (['Bangladesh', 'India', 'Sri Lanka', 'Nepal', 'Philippines', 'Vietnam', 'Egypt', 'Serbia', 'Romania', 'North Macedonia', 'Other'] as $countryName)
                  <option value="{{ $countryName }}" @selected(old('country') === $countryName)>{{ $countryName }}</option>
                @endforeach
              </select>
            </div>
            @error('country')<p class="rg-error" role="alert">{{ $message }}</p>@enderror
          </div>

          <!-- Password -->
          <div class="rg-field">
            <label class="rg-label" for="rgPassword">Password</label>
            <div class="rg-input-wrap">
              <i class="fa-solid fa-lock rg-icon" aria-hidden="true"></i>
              <input class="rg-input rg-input--pw" type="password" id="rgPassword" name="password"
                     placeholder="Min. 8 characters" autocomplete="new-password" required />
              <button type="button" class="rg-toggle-pw" data-target="rgPassword" aria-label="Show password">
                <i class="fa-regular fa-eye" aria-hidden="true"></i>
              </button>
            </div>
            <div class="rg-meter" aria-hidden="true"><span class="rg-meter__bar" id="rgMeterBar"></span></div>
            <span class="rg-meter__text" id="rgMeterText"></span>
            <p class="rg-error" id="rgPasswordError" role="alert"></p>
          </div>

          <!-- Confirm password -->
          <div class="rg-field">
            <label class="rg-label" for="rgConfirm">Confirm Password</label>
            <div class="rg-input-wrap">
              <i class="fa-solid fa-lock rg-icon" aria-hidden="true"></i>
              <input class="rg-input rg-input--pw" type="password" id="rgConfirm" name="password_confirmation"
                     placeholder="Re-enter password" autocomplete="new-password" required />
              <button type="button" class="rg-toggle-pw" data-target="rgConfirm" aria-label="Show password">
                <i class="fa-regular fa-eye" aria-hidden="true"></i>
              </button>
            </div>
            <p class="rg-error" id="rgConfirmError" role="alert"></p>
          </div>

          <!-- Terms -->
          <div class="rg-field rg-field--full">
            <label class="rg-check">
              <input type="checkbox" id="rgTerms" name="terms" value="1" />
              <span>I agree to the <a href="#" class="rg-link">Terms &amp; Conditions</a> and <a href="#" class="rg-link">Privacy &amp; Policy</a>.</span>
            </label>
            <p class="rg-error" id="rgTermsError" role="alert"></p>
          </div>

          <!-- Submit -->
          <div class="rg-field rg-field--full">
            <button type="submit" class="rg-submit" id="rgSubmit">Create Account</button>
          </div>

          <p class="rg-foot">
            Already registered? <a href="{{ route('login') }}" class="rg-link">Login here</a>
          </p>

        </form>
        @endif
      </div>

    </section>
  </div>
</main>


<script>
(function () {
  'use strict';

  var form     = document.getElementById('registerForm');
  if (!form) return;

  var accountTypes = form.querySelectorAll('input[name="account_type"]');
  var company = document.getElementById('rgCompany');
  var companyField = document.getElementById('rgCompanyField');
  var phone = document.getElementById('rgPhone');
  var phoneField = document.getElementById('rgPhoneField');
  var country = document.getElementById('rgCountry');
  var countryField = document.getElementById('rgCountryField');

  function updateAccountFields() {
    if (!accountTypes.length) return;

    var selectedType = form.querySelector('input[name="account_type"]:checked');
    var isEmployer = selectedType && selectedType.value === 'employer';

    companyField.hidden = !isEmployer;
    company.disabled = !isEmployer;
    company.required = isEmployer;
    phoneField.hidden = isEmployer;
    phone.disabled = isEmployer;
    phone.required = !isEmployer;
    countryField.hidden = isEmployer;
    country.disabled = isEmployer;
    country.required = !isEmployer;
  }

  accountTypes.forEach(function (input) {
    input.addEventListener('change', updateAccountFields);
  });
  updateAccountFields();

  document.querySelectorAll('.rg-toggle-pw').forEach(function (button) {
    button.addEventListener('click', function () {
      var input = document.getElementById(button.getAttribute('data-target'));
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      button.firstElementChild.className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
    });
  });

  form.addEventListener('submit', function () {
    var submit = document.getElementById('rgSubmit');
    submit.disabled = true;
    submit.textContent = 'Creating account…';
  });
})();
</script>

</body>
</html>
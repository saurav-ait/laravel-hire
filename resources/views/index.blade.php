@include('template.header')
<!-- ============================================================
     SEARCH STRIP  (orange bar — separate from hero image)
     CSS:  .hero-search-strip, .hero-search-strip__inner,
           .hero-search-strip__field, .hero-search-strip__btn

     KEY: This is NOT inside the hero image — it is its OWN
     full-width orange band that sits between the header and the
     hero background photo. This is the correct Home2 layout.
============================================================ -->
<div class="hero-search-strip" role="search" aria-label="Job search">
  <div class="hero-search-strip__inner">

    <!-- Field 1: Keywords -->
    <input
      type="text"
      class="hero-search-strip__field"
      placeholder="Keywords (e.g. Job Title)"
      aria-label="Job title or keywords"
    />

    <!-- Field 2: Locations -->
    <input
      type="text"
      class="hero-search-strip__field"
      placeholder="Locations (e.g. City, Country)"
      aria-label="Job location"
    />

    <!-- Field 3: Industry -->
    <input
      type="text"
      class="hero-search-strip__field"
      placeholder="Industry (e.g. Design, Art)"
      aria-label="Job industry or category"
    />

    <!-- Find Job button -->
    <button type="button" class="hero-search-strip__btn">
      Find Job
    </button>

  </div>
</div>
<!-- /SEARCH STRIP -->


<!-- ============================================================
     HERO SECTION  (background photo + centred text)
     CSS:  .hero, .hero::before (overlay), .hero__content,
           .hero__tagline, .hero__title, .hero__desc, .hero__cta

     KEY DETAILS from screenshot:
       • Full-width office/interview background photo
       • Subtle dark overlay (~35% opacity) — photo still clearly visible
       • ALL content centre-aligned
       • Tagline in italic white above the H1
       • H1 is very large bold white
       • Description is smaller white text, 2 lines
       • One orange "Find Your Dream Job!" CTA button
       • NO search bar inside the hero
       • NO stats bar
============================================================ -->
<section class="hero" id="home">
  <div class="hero__content">

    <!-- Italic tagline — "Empowering, Inspiring, Rising." -->
    <span class="hero__tagline">Empowering, Inspiring, Rising.</span>

    <!-- Main H1 — "Staffing & Job Consultancy" -->
    <h1 class="hero__title">Recruitement &amp; Staffing Agency</h1>

    <!-- Description -->
    <!-- <p class="hero__desc">
      We have over 30 years experience of job consultancy in field of Financial, Marketing &amp;<br>
      Solutions expertise, Our goal is to become Serbia's foremost agency <br>
      for foreign workers by ensuring companies gain access to skilled employees <br>
      while workers receive fair treatment and security. <br>
      As trusted partners, we handle every aspect of the process, from recruitment through <br>
      our agency to their seamless arrival and integration.
    </p> -->
    <p class="hero__desc">
      Our goal is to become <strong>Serbia's foremost agency</strong> for foreign workers<br>
      by ensuring companies gain access to skilled employees while <strong>workers receive fair treatment and security</strong>. 
      As trusted partners, we handle every aspect of the process, from recruitment through 
      our agency to their seamless arrival and integration.
    </p>

    <!-- CTA button -->
    <a href="#" class="hero__cta">Find Your Dream Job!</a>

  </div>
</section>
<!-- /HERO SECTION -->


<!-- ============================================================
     HOW IT WORKS SECTION
     CSS:  how-it-works.css
     Classes: .how-it-works · .hiw-header · .hiw-eyebrow ·
              .hiw-title · .hiw-desc · .steps-grid · .step-card ·
              .step-icon.step-icon--1/2/3 · .step-badge ·
              .step-number · .step-title · .step-text · .step-link
              .revealed  (added by IntersectionObserver JS below)
============================================================ -->
<section class="how-it-works" id="how-it-works">
  <div class="container">

    <!-- Section header -->
    <header class="hiw-header">
      <span class="hiw-eyebrow">Simple Process</span>
      <h2 class="hiw-title">How It Works</h2>
      <p class="hiw-desc">Three easy steps to connect employers with the right talent.</p>
    </header>

    <!-- 3-column step cards grid -->
    <div class="steps-grid">

      <!-- Step 01 — orange icon -->
      <div class="step-card">
        <div class="step-icon step-icon--1" aria-hidden="true">
          <!--
            Replace with Flaticon class if you have the template's icon font.
            e.g.: <i class="flaticon-user"></i>
          -->
          <i class="fa-solid fa-user-plus"></i>
          <span class="step-badge">01</span>
        </div>
        <div class="step-number" aria-hidden="true">01</div>
        <h3 class="step-title">Create an Account</h3>
        <p class="step-text">
          Sign up as a job seeker or employer. Build your profile in minutes
          and get discovered by the right employers and recruiters.
        </p>
        <a href="#" class="step-link">
          Read More <i class="fa-solid fa-arrow-right link-arrow" aria-hidden="true"></i>
        </a>
      </div>

      <!-- Step 02 — navy icon -->
      <div class="step-card">
        <div class="step-icon step-icon--2" aria-hidden="true">
          <i class="fa-solid fa-magnifying-glass"></i>
          <span class="step-badge">02</span>
        </div>
        <div class="step-number" aria-hidden="true">02</div>
        <h3 class="step-title">Search &amp; Apply</h3>
        <p class="step-text">
          Browse thousands of curated jobs. Use smart filters to find roles
          matching your skills, salary expectations, and preferred location.
        </p>
        <a href="#" class="step-link">
          Read More <i class="fa-solid fa-arrow-right link-arrow" aria-hidden="true"></i>
        </a>
      </div>

      <!-- Step 03 — green icon -->
      <div class="step-card">
        <div class="step-icon step-icon--3" aria-hidden="true">
          <i class="fa-solid fa-circle-check"></i>
          <span class="step-badge">03</span>
        </div>
        <div class="step-number" aria-hidden="true">03</div>
        <h3 class="step-title">Get Hired</h3>
        <p class="step-text">
          Connect with employers, schedule interviews, and land your dream
          role with support from our dedicated recruiter team.
        </p>
        <a href="#" class="step-link">
          Read More <i class="fa-solid fa-arrow-right link-arrow" aria-hidden="true"></i>
        </a>
      </div>

    </div><!-- /steps-grid -->
  </div><!-- /container -->
</section>
<!-- /HOW IT WORKS SECTION -->


<section class="who-we-are" id="who-we-are">
  <div class="who-we-are__container">
    <div class="who-we-are__inner">

      <!-- ══════════════════════════════════════
           LEFT COLUMN — Content
      ══════════════════════════════════════ -->
      <div class="wwa-content">

        <!-- Eyebrow: "Who We Are!" — "Who" dark, "We Are!" orange -->
        <span class="wwa-eyebrow">
          Who <span class="highlight">We Are!</span>
        </span>

        <!-- Section heading — 2 lines at desktop width -->
        <h2 class="wwa-title">
          Premier Recruitment Solutions<br>
          for Global Staffing Needs
        </h2>

        <!-- Description paragraph -->
        <p class="wwa-desc">
          We connect talented professionals with leading employers worldwide. Our team
          of recruitment experts specializes in finding the perfect match between
          candidates and organizations across all industries and skill levels.
        </p>

        <!-- Bullet list — 6 items with orange circle-check icons -->
        <ul class="wwa-list" aria-label="Our key strengths">

          <li class="wwa-list__item">
            <i class="fa-regular fa-circle-check wwa-list__icon" aria-hidden="true"></i>
            <span>Global network of vetted professionals across multiple industries</span>
          </li>

          <li class="wwa-list__item">
            <i class="fa-regular fa-circle-check wwa-list__icon" aria-hidden="true"></i>
            <span>Expert visa and documentation support for international placements</span>
          </li>

          <li class="wwa-list__item">
            <i class="fa-regular fa-circle-check wwa-list__icon" aria-hidden="true"></i>
            <span>End-to-end recruitment process from screening to onboarding</span>
          </li>

          <li class="wwa-list__item">
            <i class="fa-regular fa-circle-check wwa-list__icon" aria-hidden="true"></i>
            <span>90%+ placement success rate with long-term retention focus</span>
          </li>

          <li class="wwa-list__item">
            <i class="fa-regular fa-circle-check wwa-list__icon" aria-hidden="true"></i>
            <span>Dedicated account management and 24/7 candidate support</span>
          </li>

          <li class="wwa-list__item">
            <i class="fa-regular fa-circle-check wwa-list__icon" aria-hidden="true"></i>
            <span>Transparent pricing with no hidden fees or commitments</span>
          </li>

        </ul>

        <!-- "View More" — outlined button, dark border, white bg -->
        <a href="#" class="wwa-btn">View More</a>

      </div>
      <!-- /LEFT COLUMN -->


      <!-- ══════════════════════════════════════
           RIGHT COLUMN — Image Mosaic
           ┌──────────────┬──────────┐
           │ img-top-left │ img-top- │◀ play btn
           │   (wider)    │  right   │  (bottom-right)
           ├──────────────┴──────────┤
           │     img-bottom (full)   │
           └─────────────────────────┘
      ══════════════════════════════════════ -->
      <div class="wwa-images" aria-label="Photo collage">

        <!-- Top-left photo (wider) -->
        <img
          class="wwa-img--top-left"
          src="{{ asset('public/images/workers.webp') }}"
          alt="Professional male worker on job site"
          loading="lazy"
        />

        <!-- Top-right photo + orange play button overlay -->
        <div class="wwa-img-wrap">
          <img
            src="{{ asset('public/images/recruitment.webp') }}"
            alt="professional in interview setting"
            loading="lazy"
          />

          <!--
            Orange play button — sits at bottom-right corner of
            the top-right photo, overlapping the bottom photo.
            Links to a video modal or YouTube URL.
          -->
          <a
            href="#"
            class="wwa-play-btn"
            aria-label="Watch our company video"
            role="button"
          >
            <span class="play-icon" aria-hidden="true"></span>
          </a>
        </div>

        <!-- Bottom photo — spans full grid width -->
        <img
          class="wwa-img--bottom"
          src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=900&q=80"
          alt="Male accountant working with spreadsheet and financial data"
          loading="lazy"
        />

      </div>
      <!-- /RIGHT COLUMN -->

    </div>
    <!-- /who-we-are__inner -->
  </div>
  <!-- /container -->
</section>
<!-- /WHO WE ARE SECTION -->

<!-- ============================================================
     WHAT WE SERVE — RECRUITMENT SERVICES SECTION
     ─────────────────────────────────────────────────────────
     CSS classes:
       .what-we-serve            section (light grey #f5f5f5 bg)
       .what-we-serve__container centred max-width container
       .wws-header               centre-aligned header block
         .wws-eyebrow            "What We Serve!" small label
           .highlight            orange span ("We Serve!")
         .wws-title              H2 "Recruitment Services"
       .wws-grid                 3×2 CSS grid of service cards
       .wws-card                 individual white service card
         .wws-card__header       flex row: icon + title
           .wws-card__icon       orange icon wrapper
           .wws-card__title      service name H3
         .wws-card__divider      <hr> thin separator line
         .wws-card__desc         grey description paragraph
     ─────────────────────────────────────────────────────────
     To add/remove cards: duplicate or delete a .wws-card block.
     The grid auto-fills columns (3 per row on desktop).
============================================================ -->
<section class="what-we-serve" id="what-we-serve">
  <div class="what-we-serve__container">

    <!-- Section header -->
    <header class="wws-header">
      <!-- Eyebrow: "What" dark + "We Serve!" orange -->
      <span class="wws-eyebrow">
        What <span class="highlight">We Serve!</span>
      </span>
      <h2 class="wws-title">Recruitment Services</h2>
    </header>

    <!-- 3 × 2 service cards grid -->
    <div class="wws-grid">

      <!-- ── Card 1: Human Resource ── -->
      <div class="wws-card">
        <div class="wws-card__header">
          <div class="wws-card__icon" aria-hidden="true">
            <!--
              Original: Flaticon outline icon — people/worker group
              FA fallback: fa-regular fa-users (closest match)
              Replace with: <i class="flaticon-worker"></i>
            -->
            <i class="fa-regular fa-users"></i>
          </div>
          <h3 class="wws-card__title">Human Resource</h3>
        </div>
        <hr class="wws-card__divider" />
        <p class="wws-card__desc">
          Make up the workforce of an organization,
          business firm, industry, or economy
        </p>
      </div>

      <!-- ── Card 2: Executive Search ── -->
      <div class="wws-card">
        <div class="wws-card__header">
          <div class="wws-card__icon" aria-hidden="true">
            <!--
              Original: Flaticon — magnifier with lightbulb/atom outline
              FA fallback: fa-magnifying-glass with custom look
              Replace with: <i class="flaticon-search-1"></i>
            -->
            <i class="fa-regular fa-lightbulb"></i>
          </div>
          <h3 class="wws-card__title">Executive Search</h3>
        </div>
        <hr class="wws-card__divider" />
        <p class="wws-card__desc">
          Specializes in recruiting executives and other
          personnel for their client company
        </p>
      </div>

      <!-- ── Card 3: Retained Search ── -->
      <div class="wws-card">
        <div class="wws-card__header">
          <div class="wws-card__icon" aria-hidden="true">
            <!--
              Original: Flaticon — magnifier with gear/settings outline
              Replace with: <i class="flaticon-loupe"></i>
            -->
            <i class="fa-solid fa-magnifying-glass-chart"></i>
          </div>
          <h3 class="wws-card__title">Retained Search</h3>
        </div>
        <hr class="wws-card__divider" />
        <p class="wws-card__desc">
          HireAisa Workforce tens to accelerate innovation current
          and future based solutions to support
        </p>
      </div>

      <!-- ── Card 4: Forte Acquisition ── -->
      <div class="wws-card">
        <div class="wws-card__header">
          <div class="wws-card__icon" aria-hidden="true">
            <!--
              Original: Flaticon — target/bullseye with person outline
              Replace with: <i class="flaticon-target"></i>
            -->
            <i class="fa-regular fa-circle-dot"></i>
          </div>
          <h3 class="wws-card__title">Forte Acquisition</h3>
        </div>
        <hr class="wws-card__divider" />
        <p class="wws-card__desc">
          To accelerate innovation current and future
          based solutions to support clients!
        </p>
      </div>

      <!-- ── Card 5: Manpower Supply ── -->
      <div class="wws-card">
        <div class="wws-card__header">
          <div class="wws-card__icon" aria-hidden="true">
            <!--
              Original: Flaticon — robotic arm / tools outline
              Replace with: <i class="flaticon-robot-arm"></i>
            -->
            <i class="fa-solid fa-person-digging"></i>
          </div>
          <h3 class="wws-card__title">Manpower Supply</h3>
        </div>
        <hr class="wws-card__divider" />
        <p class="wws-card__desc">
          A quality personnel to the fields of expertise
          that needed for all kind of projects
        </p>
      </div>

      <!-- ── Card 6: Technical Services ── -->
      <div class="wws-card">
        <div class="wws-card__header">
          <div class="wws-card__icon" aria-hidden="true">
            <!--
              Original: Flaticon — engineer/technician with gear outline
              Replace with: <i class="flaticon-engineer"></i>
            -->
            <i class="fa-solid fa-user-gear"></i>
          </div>
          <h3 class="wws-card__title">Technical Services</h3>
        </div>
        <hr class="wws-card__divider" />
        <p class="wws-card__desc">
          We do supply variety of services including
          fabrication, design, commissioning.
        </p>
      </div>

    </div>
    <!-- /wws-grid -->

  </div>
  <!-- /container -->
</section>
<!-- /WHAT WE SERVE SECTION -->

<!-- ============================================================
     WE SERVE OVERSEAS SECTION
============================================================ -->
<section class="overseas" id="overseas" tabindex="0">
  <div class="overseas__container">

    <!-- Header -->
    <header class="overseas__header">
      <span class="overseas__eyebrow">Where we <span class="hl">Serve</span></span>
      <h2 class="overseas__title">We Are Service Worldwide</h2>
      <span class="overseas__eyebrow">
        We Provide <span class="hl">Recruitment Services</span> to Following Countries
      </span>
    </header>

    

    <!-- Slider -->
    <div class="slider-outer" id="sliderOuter">

      <!-- Prev arrow -->
      <button class="slider-arrow slider-arrow--prev" id="prevBtn" aria-label="Previous slide">
        <svg class="arrow-icon" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      </button>

      <!-- Viewport clips the track -->
      <div class="slider-viewport">
        <div class="slider-track" id="sliderTrack">

          <!-- ── North Macedonia ── -->
          <div class="country-card">
            <img class="country-card__img"
              src="https://images.unsplash.com/photo-1548013146-72479768bada?w=600&q=80"
              alt="Macedonian mountain landscape" loading="lazy" />
            <div class="country-card__body">
              <div class="country-card__name-row">
                <img class="country-card__flag" src="https://flagcdn.com/w40/mk.png" alt="North Macedonia flag" loading="lazy" />
                <h3 class="country-card__name">North Macedonia</h3>
              </div>
              <p class="country-card__desc">A millions of decision about who has a right to settle.</p>
            </div>
          </div>

          <!-- ── Serbia ── -->
          <div class="country-card">
            <img class="country-card__img"
              src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=600&q=80"
              alt="Belgrade skyline and river" loading="lazy" />
            <div class="country-card__body">
              <div class="country-card__name-row">
                <img class="country-card__flag" src="https://flagcdn.com/w40/rs.png" alt="Serbia flag" loading="lazy" />
                <h3 class="country-card__name">Serbia</h3>
              </div>
              <p class="country-card__desc">We will help in every step of the application process.</p>
            </div>
          </div>

          <!-- ── Romania ── -->
          <div class="country-card">
            <img class="country-card__img"
              src="https://images.unsplash.com/photo-1518391846015-55a9cc003b25?w=600&q=80"
              alt="Romanian countryside and castles" loading="lazy" />
            <div class="country-card__body">
              <div class="country-card__name-row">
                <img class="country-card__flag" src="https://flagcdn.com/w40/ro.png" alt="Romania flag" loading="lazy" />
                <h3 class="country-card__name">Romania</h3>
              </div>
              <p class="country-card__desc">Our head quarters is in Romania, help throughout process.</p>
            </div>
          </div>

          <!-- ── Bulgaria ── -->
          <div class="country-card">
            <img class="country-card__img"
              src="https://images.unsplash.com/photo-1500375592092-40eb2168fd21?w=600&q=80"
              alt="Bulgarian mountain landscape" loading="lazy" />
            <div class="country-card__body">
              <div class="country-card__name-row">
                <img class="country-card__flag" src="https://flagcdn.com/w40/bg.png" alt="Bulgaria flag" loading="lazy" />
                <h3 class="country-card__name">Bulgaria</h3>
              </div>
              <p class="country-card__desc">Connecting top talent with leading Bulgarian employers across sectors.</p>
            </div>
          </div>

          <!-- ── Bosnia ── -->
          <div class="country-card">
            <img class="country-card__img"
              src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=600&q=80"
              alt="Mostar bridge and river" loading="lazy" />
            <div class="country-card__body">
              <div class="country-card__name-row">
                <img class="country-card__flag" src="https://flagcdn.com/w40/ba.png" alt="Bosnia and Herzegovina flag" loading="lazy" />
                <h3 class="country-card__name">Bosnia</h3>
              </div>
              <p class="country-card__desc">Supporting skilled professionals relocate and thrive in Bosnia and Herzegovina.</p>
            </div>
          </div>

          <!-- ── Montenegro ── -->
          <div class="country-card">
            <img class="country-card__img"
              src="https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=600&q=80"
              alt="Montenegro coastline" loading="lazy" />
            <div class="country-card__body">
              <div class="country-card__name-row">
                <img class="country-card__flag" src="https://flagcdn.com/w40/me.png" alt="Montenegro flag" loading="lazy" />
                <h3 class="country-card__name">Montenegro</h3>
              </div>
              <p class="country-card__desc">Supporting skilled professionals relocate and thrive in Montenegro.</p>
            </div>
          </div>

          <!-- ── Greece ── -->
          <div class="country-card">
            <img class="country-card__img"
              src="https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?w=600&q=80"
              alt="Santorini sunset over the sea" loading="lazy" />
            <div class="country-card__body">
              <div class="country-card__name-row">
                <img class="country-card__flag" src="https://flagcdn.com/w40/gr.png" alt="Greece flag" loading="lazy" />
                <h3 class="country-card__name">Greece</h3>
              </div>
              <p class="country-card__desc">Guiding professionals through the Greece work visa and placement process.</p>
            </div>
          </div>

          <!-- ── Cyprus ── -->
          <div class="country-card">
            <img class="country-card__img"
              src="https://images.unsplash.com/photo-1533105079780-92b9be482077?w=600&q=80"
              alt="Cyprus beach and coastline" loading="lazy" />
            <div class="country-card__body">
              <div class="country-card__name-row">
                <img class="country-card__flag" src="https://flagcdn.com/w40/cy.png" alt="Cyprus flag" loading="lazy" />
                <h3 class="country-card__name">Cyprus</h3>
              </div>
              <p class="country-card__desc">Supporting immigration and skilled work placements across Cyprus.</p>
            </div>
          </div>

          <!-- ── Moldova ── -->
          <div class="country-card">
            <img class="country-card__img"
              src="https://images.unsplash.com/photo-1500534623283-312aade485b7?w=600&q=80"
              alt="Moldovan countryside landscape" loading="lazy" />
            <div class="country-card__body">
              <div class="country-card__name-row">
                <img class="country-card__flag" src="https://flagcdn.com/w40/md.png" alt="Moldova flag" loading="lazy" />
                <h3 class="country-card__name">Moldova</h3>
              </div>
              <p class="country-card__desc">Supporting skilled professionals relocate and thrive in Moldova.</p>
            </div>
          </div>

          <!-- ── Portugal  ── -->
          <div class="country-card">
            <img class="country-card__img"
              src="https://images.unsplash.com/photo-1511739001486-6bfe10ce785f?w=600&q=80"
              alt="Lisbon skyline and tram" loading="lazy" />
            <div class="country-card__body">
              <div class="country-card__name-row">
                <img class="country-card__flag" src="https://flagcdn.com/w40/pt.png" alt="Portugal flag" loading="lazy" />
                <h3 class="country-card__name">Portugal</h3>
              </div>
              <p class="country-card__desc">Connecting top talent with leading Portugal employers across sectors.</p>
            </div>
          </div>

          <!-- ── Belarus ── -->
          <div class="country-card">
            <img class="country-card__img"
              src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=600&q=80"
              alt="Belarusian lake and forest" loading="lazy" />
            <div class="country-card__body">
              <div class="country-card__name-row">
                <img class="country-card__flag" src="https://flagcdn.com/w40/by.png" alt="Belarus flag" loading="lazy" />
                <h3 class="country-card__name">Belarus</h3>
              </div>
              <p class="country-card__desc">Our head quarters is in Canberra, help throughout process.</p>
            </div>
          </div>

        </div>
        <!-- /slider-track -->
      </div>
      <!-- /slider-viewport -->

      <!-- Next arrow -->
      <button class="slider-arrow slider-arrow--next" id="nextBtn" aria-label="Next slide">
        <svg class="arrow-icon" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
      </button>

    </div>
    <!-- /slider-outer -->

    <!-- Dot indicators -->
    <div class="slider-dots" id="sliderDots" aria-label="Slider navigation"></div>

  </div>
  <!-- /container -->
</section>


<!-- ============================================================
     RECRUITMENT PROCESS SECTION
============================================================ -->
<!--<section class="rp-section" id="recruitment-process">-->
<!--  <div class="rp-container">-->

    <!-- ── Header row: eyebrow + title (left) | Get Started btn (right) ── -->
<!--    <div class="rp-header">-->
<!--      <div class="rp-header__left">-->
<!--        <span class="rp-eyebrow">How <span class="hl">We Do!</span></span>-->
<!--        <h2 class="rp-title">Recruitment Process</h2>-->
<!--      </div>-->
<!--      <a href="#" class="rp-btn">Get Started</a>-->
<!--    </div>-->

    <!-- ── Two-column body ── -->
<!--    <div class="rp-body">-->

      <!-- LEFT: vertical timeline with step cards -->
<!--      <div class="rp-timeline" id="rpTimeline">-->

        <!-- Step 01 -->
<!--        <div class="rp-step is-active" data-step="0">-->
<!--          <div class="rp-step__num">01</div>-->
<!--          <div class="rp-step__card">-->
<!--            <h3 class="rp-step__title">We Identify Your Needs</h3>-->
<!--            <p class="rp-step__desc">-->
<!--              Create a list of needs before you create a job posting.-->
<!--              It may seem easy to identify a hiring need-->
<!--            </p>-->
<!--          </div>-->
<!--        </div>-->

        <!-- Step 02 -->
<!--        <div class="rp-step" data-step="1">-->
<!--          <div class="rp-step__num">02</div>-->
<!--          <div class="rp-step__card">-->
<!--            <h3 class="rp-step__title">Create Recruitment Plan</h3>-->
<!--            <p class="rp-step__desc">-->
<!--              Save time and energy by creating the best recruitment-->
<!--              plan. To get the word out about the job-->
<!--            </p>-->
<!--          </div>-->
<!--        </div>-->

        <!-- Step 03 -->
<!--        <div class="rp-step" data-step="2">-->
<!--          <div class="rp-step__num">03</div>-->
<!--          <div class="rp-step__card">-->
<!--            <h3 class="rp-step__title">Recruit Top Candidates</h3>-->
<!--            <p class="rp-step__desc">-->
<!--              You will need to maintain timely communication or-->
<!--              they will quickly move on to other opportunities-->
<!--            </p>-->
<!--          </div>-->
<!--        </div>-->

        <!-- Step 04 -->
<!--        <div class="rp-step" data-step="3">-->
<!--          <div class="rp-step__num">04</div>-->
<!--          <div class="rp-step__card">-->
<!--            <h3 class="rp-step__title">The Brand Job Offering</h3>-->
<!--            <p class="rp-step__desc">-->
<!--              Create a list of needs before you create a job posting.-->
<!--              It may seem easy to identify a hiring need-->
<!--            </p>-->
<!--          </div>-->
<!--        </div>-->

        <!-- Step 05 -->
<!--        <div class="rp-step" data-step="4">-->
<!--          <div class="rp-step__num">05</div>-->
<!--          <div class="rp-step__card">-->
<!--            <h3 class="rp-step__title">Review & Select Candidates</h3>-->
<!--            <p class="rp-step__desc">-->
<!--              Carefully evaluate applications, shortlist qualified-->
<!--              candidates and schedule structured interviews-->
<!--            </p>-->
<!--          </div>-->
<!--        </div>-->

        <!-- Step 06 -->
<!--        <div class="rp-step" data-step="5">-->
<!--          <div class="rp-step__num">06</div>-->
<!--          <div class="rp-step__card">-->
<!--            <h3 class="rp-step__title">Onboarding & Integration</h3>-->
<!--            <p class="rp-step__desc">-->
<!--              Welcome new hires with a structured onboarding program-->
<!--              that sets them up for long-term success-->
<!--            </p>-->
<!--          </div>-->
<!--        </div>-->

<!--      </div>-->
      <!-- /timeline -->

      <!-- RIGHT: photo -->
<!--      <div class="rp-photo">-->
<!--        <img-->
<!--          id="rpPhoto"-->
<!--          src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=700&q=80"-->
<!--          alt="Recruitment meeting — professional consultation"-->
<!--          loading="lazy"-->
<!--        />-->
<!--      </div>-->

<!--    </div>-->
    <!-- /rp-body -->

<!--  </div>-->
  <!-- /container -->
<!--</section>-->

<!-- ============================================================
     OPERATION PROCESS SECTION
============================================================ -->
<section class="cp">

  <!-- Section header -->
  <header class="cp-hdr">
    <span class="cp-ey">Recruitment Process — <span>Agency-Based Recruitment Process for Hiring Foreign Workers</span></span>
    <h2 class="cp-h2">How We Work With You</h2>
  </header>

  <div class="cp-grid">

    <!-- ── Card 01 ── -->
    <div class="cp-card">
      <div class="cp-card-head">
        <div class="cp-badge"><span>01</span></div>
        <h3 class="cp-card-title">Pre-selection</h3>
      </div>
      <div class="cp-card-body">
        <p><span class="hl">At First, HireAisa Workforce will finish pre-selection of Finest Asian Workers as per the Requirements of Hiring Company.</span> Candidates are shortlisted based on:</p>
        <ul>
            <li>Previous Work Experience</li>
            <li>Working Experience Videos</li>
            <li>CV Screening & Live Interviews</li>

        </ul>
      </div>
    </div>

    <!-- ── Card 02 ── -->
    <div class="cp-card">
      <div class="cp-card-head">
        <div class="cp-badge"><span>02</span></div>
        <h3 class="cp-card-title">Drafting Documentations for Visa</h3>
      </div>
      <div class="cp-card-body">
        <p>HireAsia Workforce will prepare following Documentations for the Selected Foreign Workers and send to Employer for Conformation :</p>
        <ul>
          <li>employment contracts,</li>
          <li>invitation and guarantee letters,</li>
          <li>statements and authorizations,</li>
          <li>statements and necessary certificates.</li>
        </ul>
        <p>The documentation is submitted to the employer for review and approval.</p>
      </div>
    </div>

    <!-- ── Card 03 ── -->
    <div class="cp-card">
      <div class="cp-card-head">
        <div class="cp-badge"><span>03</span></div>
        <h3 class="cp-card-title">Signing Invitations and Contracts</h3>
      </div>
      <div class="cp-card-body">
        <p>After Conformation from Employer Side, HireAsia Workforce will collect signatures of Selected workers and Employer to <span class="hl">ensure that all documents ready</span> to <strong>Start Visa Application Process</strong>.</p>
      </div>
    </div>

    <!-- ── Card 04 ── -->
    <div class="cp-card">
      <div class="cp-card-head">
        <div class="cp-badge"><span>04</span></div>
        <h3 class="cp-card-title">Applying Work Visas on Evisa Portal</h3>
      </div>
      <div class="cp-card-body">
        <p><span class="hl">HireAisa Workforce will submit applications</span> for work visas and work permits on <strong>evisa.welcometoserbia.gov.rs</strong> for the Selected Candidates and pays all Administrative Fees.</p>
      </div>
    </div>

    <!-- ── Card 05 ── -->
    <div class="cp-card">
      <div class="cp-card-head">
        <div class="cp-badge"><span>05</span></div>
        <h3 class="cp-card-title">Monitoring for Visa Approval Process</h3>
      </div>
      <div class="cp-card-body">
        <p>HireAsia Workforce will regularly monitors the Submitted visa requests on the application portal. If in case any additional Docuements are requested by state authorities, HireAsia Workforce will Cooperate with competent authorities to ensure all Visas gets Approved.</p>
      </div>
    </div>

    <!-- ── Card 06 ── -->
    <div class="cp-card">
      <div class="cp-card-head">
        <div class="cp-badge"><span>06</span></div>
        <h3 class="cp-card-title">Finishing Visa Sticker and Arranging Flights for arriving workers</h3>
      </div>
      <div class="cp-card-body">
        <p>After Visas are Approved, <span class="hl">HireAisa Workforce will contact Nearest Embassy</span> to get visa Stickers and Prepare flight reservations. After Workers arrival in the Airport, HireAisa Workforce will cooperate with the employer in welcoming the workers and transports them to the accommodation.</p>
      </div>
    </div>

  </div>
</section>


<!-- ============================================================
     WAY OF PRESENTING THE CANDIDATE SECTION
     ─────────────────────────────────────────────────────────
     Layout: centred H2 + 3-per-row video grid
     Videos: lazy-load thumbnail → iframe on click
             Uses youtube-nocookie.com (privacy-enhanced)
     To add a video: copy a .wop-card block and update
       data-videoid  = YouTube video ID (e.g. "dQw4w9WgXcQ")
       data-title    = overlay title text
       label text    = job role + country
============================================================ -->
<section class="wop-section" id="way-of-presenting">
  <div class="wop-container">

    <!-- Section heading -->
    <header class="wop-header">
      <!-- <h2 class="wop-title">Way of presenting the candidate</h2> -->
      <h2 class="wop-title">Available Candidates</h2>
    </header>

    <!-- 3-column video grid -->
    <div class="wop-grid" id="wopGrid">

      <!-- ── VIDEO CARD 1: ZIDAR - SUMON AHMED ── -->
      <div class="wop-card">
        <span class="wop-card__label">ZIDAR - SUMON AHMED</span>
        <div class="wop-video-wrap">
          <!-- Thumbnail lazy-load layer -->
          <div class="wop-thumb" data-videoid="MQiQvxac_BU" data-title="ZIDAR - SUMON AHMED" role="button" aria-label="Play ZIDAR - SUMON AHMED video" tabindex="0">
            <img src="https://i.ytimg.com/vi/MQiQvxac_BU/hqdefault.jpg" alt="ZIDAR - SUMON AHMED video" loading="lazy" data-fallback="https://via.placeholder.com/640x360/333/fff?text=ZIDAR+SUMON+AHMED"/>
            <!-- Channel overlay -->
            <div class="wop-overlay-info" aria-hidden="true">
              <div class="wop-avatar">BS</div>
              <div class="wop-overlay-text">
                <span class="wop-overlay-title">ZIDAR - SUMON AHMED</span>
                <span class="wop-overlay-channel">Balkan Staffing</span>
              </div>
            </div>
            <!-- Play button -->
            <div class="wop-play-btn" aria-hidden="true">
              <svg viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg>
            </div>
            <!-- Watch on YouTube bar -->
            <div class="wop-watch-bar" aria-hidden="true">
              <span class="wop-watch-symbol">↗</span>
              <span class="wop-watch-symbol wop-watch-symbol--time">⏱</span>
              <span class="yt-icon">
                Watch on
                <span class="yt-logo">▶ YouTube</span>
              </span>
            </div>
          </div>
          <!-- iframe inserted here on click -->
        </div>
      </div>

      <!-- ── VIDEO CARD 2: MOLER - ABUL HASAN ── -->
      <div class="wop-card">
        <span class="wop-card__label">MOLER - ABUL HASAN</span>
        <div class="wop-video-wrap">
          <div class="wop-thumb" data-videoid="xnZNsZppxKg" data-title="MOLER - ABUL HASAN" role="button" aria-label="Play MOLER - ABUL HASAN video" tabindex="0">
            <img src="https://i.ytimg.com/vi/xnZNsZppxKg/hqdefault.jpg" alt="MOLER ABUL HASAN candidate video" loading="lazy" data-fallback="https://via.placeholder.com/640x360/334455/fff?text=MOLER+ABUL+HASAN"/>
            <div class="wop-overlay-info" aria-hidden="true">
              <div class="wop-avatar">BS</div>
              <div class="wop-overlay-text">
                <span class="wop-overlay-title">MOLER - ABUL HASAN</span>
                <span class="wop-overlay-channel">Balkan Staffing</span>
              </div>
            </div>
            <div class="wop-play-btn" aria-hidden="true">
              <svg viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg>
            </div>
            <div class="wop-watch-bar" aria-hidden="true">
              <span class="wop-watch-symbol">↗</span>
              <span class="wop-watch-symbol wop-watch-symbol--time">⏱</span>
              <span class="yt-icon">Watch on <span class="yt-logo">▶ YouTube</span></span>
            </div>
          </div>
        </div>
      </div>

      <!-- ── VIDEO CARD 3: ARMIRAČ- ABUL KALAM ── -->
      <div class="wop-card">
        <span class="wop-card__label">ARMIRAČ- ABUL KALAM</span>
        <div class="wop-video-wrap">
          <div class="wop-thumb" data-videoid="VNdsXlwwzUA" data-title="ARMIRAČ- ABUL KALAM" role="button" aria-label="Play ARMIRAČ- ABUL KALAM video" tabindex="0">
            <img src="https://i.ytimg.com/vi/VNdsXlwwzUA/hqdefault.jpg" alt="ARMIRAČ- ABUL KALAM candidate video" loading="lazy" data-fallback="https://via.placeholder.com/640x360/2d4a2d/fff?text=ARMIRAČ+ABUL+KALAM"/>
            <div class="wop-overlay-info" aria-hidden="true">
              <div class="wop-avatar">BS</div>
              <div class="wop-overlay-text">
                <span class="wop-overlay-title">ARMIRAČ- ABUL KALAM</span>
                <span class="wop-overlay-channel">Balkan Staffing</span>
              </div>
            </div>
            <div class="wop-play-btn" aria-hidden="true">
              <svg viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg>
            </div>
            <div class="wop-watch-bar" aria-hidden="true">
              <span class="wop-watch-symbol">↗</span>
              <span class="wop-watch-symbol wop-watch-symbol--time">⏱</span>
              <span class="yt-icon">Watch on <span class="yt-logo">▶ YouTube</span></span>
            </div>
          </div>
        </div>
      </div>

      <!-- ── VIDEO CARD 4: KERAMIČAR - TOUHIDUL ISLAM ── -->
      <div class="wop-card">
        <span class="wop-card__label">KERAMIČAR - TOUHIDUL ISLAM</span>
        <div class="wop-video-wrap">
          <div class="wop-thumb" data-videoid="uWSjfezNI74" data-title="KERAMIČAR - TOUHIDUL ISLAM" role="button" aria-label="Play KERAMIČAR - TOUHIDUL ISLAM video" tabindex="0">
            <img src="https://i.ytimg.com/vi/uWSjfezNI74/hqdefault.jpg" alt="KERAMIČAR - TOUHIDUL ISLAM candidate video" loading="lazy" data-fallback="https://via.placeholder.com/640x360/4a2a1a/fff?text=KERAMIČAR+TOUHIDUL+ISLAM"/>
            <div class="wop-overlay-info" aria-hidden="true">
              <div class="wop-avatar">BS</div>
              <div class="wop-overlay-text">
                <span class="wop-overlay-title">KERAMIČAR - TOUHIDUL ISLAM</span>
                <span class="wop-overlay-channel">Balkan Staffing</span>
              </div>
            </div>
            <div class="wop-play-btn" aria-hidden="true">
              <svg viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg>
            </div>
            <div class="wop-watch-bar" aria-hidden="true">
              <span class="wop-watch-symbol">↗</span>
              <span class="wop-watch-symbol wop-watch-symbol--time">⏱</span>
              <span class="yt-icon">Watch on <span class="yt-logo">▶ YouTube</span></span>
            </div>
          </div>
        </div>
      </div>

      <!-- ── VIDEO CARD 5: MAJSTOR ZA MAŠINSKO MALTERISANJE - SUMON AHMED ── -->
      <div class="wop-card">
        <span class="wop-card__label">MAJSTOR ZA MAŠINSKO MALTERISANJE - SUMON AHMED</span>
        <div class="wop-video-wrap">
          <div class="wop-thumb" data-videoid="XKDohh8xAUk" data-title="MAJSTOR ZA MAŠINSKO MALTERISANJE - SUMON AHMED" role="button" aria-label="Play MAJSTOR ZA MAŠINSKO MALTERISANJE - SUMON AHMED video" tabindex="0">
            <img src="https://i.ytimg.com/vi/XKDohh8xAUk/hqdefault.jpg" alt="MAJSTOR ZA MAŠINSKO MALTERISANJE - SUMON AHMED candidate video" loading="lazy" data-fallback="https://via.placeholder.com/640x360/1a2a4a/fff?text=MAJSTOR+ZA+MAŠINSKO+MALTERISANJE+SUMON+AHMED"/>
            <div class="wop-overlay-info" aria-hidden="true">
              <div class="wop-avatar">BS</div>
              <div class="wop-overlay-text">
                <span class="wop-overlay-title">MAJSTOR ZA MAŠINSKO MALTERISANJE - SUMON AHMED</span>
                <span class="wop-overlay-channel">Balkan Staffing</span>
              </div>
            </div>
            <div class="wop-play-btn" aria-hidden="true">
              <svg viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg>
            </div>
            <div class="wop-watch-bar" aria-hidden="true">
              <span class="wop-watch-symbol">↗</span>
              <span class="wop-watch-symbol wop-watch-symbol--time">⏱</span>
              <span class="yt-icon">Watch on <span class="yt-logo">▶ YouTube</span></span>
            </div>
          </div>
        </div>
      </div>

      <!-- ── VIDEO CARD 6: TIG zavarivač - MD DULAL ── -->
      <div class="wop-card">
        <span class="wop-card__label">TIG zavarivač - MD DULAL</span>
        <div class="wop-video-wrap">
          <div class="wop-thumb" data-videoid="wULi6XG0EE0" data-title="TIG zavarivač - MD DULAL" role="button" aria-label="Play TIG zavarivač - MD DULAL video" tabindex="0">
            <img src="https://i.ytimg.com/vi/wULi6XG0EE0/hqdefault.jpg" alt="TIG zavarivač - MD DULAL candidate video" loading="lazy" data-fallback="https://via.placeholder.com/640x360/2a1a3a/fff?text=TIG+zavarivač+MD+DULAL"/>
            <div class="wop-overlay-info" aria-hidden="true">
              <div class="wop-avatar">BS</div>
              <div class="wop-overlay-text">
                <span class="wop-overlay-title">TIG zavarivač - MD DULAL</span>
                <span class="wop-overlay-channel">Balkan Staffing</span>
              </div>
            </div>
            <div class="wop-play-btn" aria-hidden="true">
              <svg viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg>
            </div>
            <div class="wop-watch-bar" aria-hidden="true">
              <span class="wop-watch-symbol">↗</span>
              <span class="wop-watch-symbol wop-watch-symbol--time">⏱</span>
              <span class="yt-icon">Watch on <span class="yt-logo">▶ YouTube</span></span>
            </div>
          </div>
        </div>
      </div>

      <!-- ── VIDEO CARD 7: VOZAČ KAMIONA - SHOPNIL KHAN SHANTO ── -->
      <div class="wop-card">
        <span class="wop-card__label">VOZAČ KAMIONA - SHOPNIL KHAN SHANTO</span>
        <div class="wop-video-wrap">
          <div class="wop-thumb" data-videoid="czVp6Xp32pw" data-title="VOZAČ KAMIONA - SHOPNIL KHAN SHANTO" role="button" aria-label="Play VOZAČ KAMIONA - SHOPNIL KHAN SHANTO video" tabindex="0">
            <img src="https://i.ytimg.com/vi/czVp6Xp32pw/hqdefault.jpg" alt="VOZAČ KAMIONA - SHOPNIL KHAN SHANTO candidate video" loading="lazy" data-fallback="https://via.placeholder.com/640x360/2d4a2d/fff?text=VOZAČ+KAMIONA+SHOPNIL+KHAN+SHANTO"/>
            <div class="wop-overlay-info" aria-hidden="true">
              <div class="wop-avatar">BS</div>
              <div class="wop-overlay-text">
                <span class="wop-overlay-title">VOZAČ KAMIONA - SHOPNIL KHAN SHANTO</span>
                <span class="wop-overlay-channel">Balkan Staffing</span>
              </div>
            </div>
            <div class="wop-play-btn" aria-hidden="true">
              <svg viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg>
            </div>
            <div class="wop-watch-bar" aria-hidden="true">
              <span class="wop-watch-symbol">↗</span>
              <span class="wop-watch-symbol wop-watch-symbol--time">⏱</span>
              <span class="yt-icon">Watch on <span class="yt-logo">▶ YouTube</span></span>
            </div>
          </div>
        </div>
      </div>

      <!-- ── VIDEO CARD 8: MIG ZAVARIVAČ - MD EMON HOSSAIN ── -->
      <div class="wop-card">
        <span class="wop-card__label">MIG ZAVARIVAČ - MD EMON HOSSAIN</span>
        <div class="wop-video-wrap">
          <div class="wop-thumb" data-videoid="VSrvydI2Wg0" data-title="MIG ZAVARIVAČ - MD EMON HOSSAIN" role="button" aria-label="Play MIG ZAVARIVAČ - MD EMON HOSSAIN video" tabindex="0">
            <img src="https://i.ytimg.com/vi/VSrvydI2Wg0/hqdefault.jpg" alt="MIG ZAVARIVAČ - MD EMON HOSSAIN video" loading="lazy" data-fallback="https://via.placeholder.com/640x360/2a1a3a/fff?text=MIG+ZAVARIVAČ+MD+EMON+HOSSAIN"/>
            <div class="wop-overlay-info" aria-hidden="true">
              <div class="wop-avatar">BS</div>
              <div class="wop-overlay-text">
                <span class="wop-overlay-title">MIG ZAVARIVAČ - MD EMON HOSSAIN</span>
                <span class="wop-overlay-channel">Balkan Staffing</span>
              </div>
            </div>
            <div class="wop-play-btn" aria-hidden="true">
              <svg viewBox="0 0 24 24"><polygon points="5,3 19,12 5,21"/></svg>
            </div>
            <div class="wop-watch-bar" aria-hidden="true">
              <span class="wop-watch-symbol">↗</span>
              <span class="wop-watch-symbol wop-watch-symbol--time">⏱</span>
              <span class="yt-icon">Watch on <span class="yt-logo">▶ YouTube</span></span>
            </div>
          </div>
        </div>
      </div>

      <!-- ── CTA CARD: View More ── -->
      <div class="wop-card wop-card--cta">
        <div class="wop-cta-content">
          <div class="wop-cta-icon" aria-hidden="true">▶</div>
          <h3 class="wop-cta-title">View More Candidates</h3>
          <p class="wop-cta-text">Explore additional success stories, interviews, and verified worker presentations.</p>
          <a class="wop-cta-btn" href="{{ route('candidates.index') }}">View More</a>
        </div>
      </div>

    </div>
    <!-- /wop-grid -->

  </div>
  <!-- /wop-container -->
</section>


<!-- ============================================================
     CONTACT-US-FOREIGN SECTION
     "Foreign Workers Ready to Start Immediately"
============================================================ -->
<section class="cf-section" id="contact-foreign">

  <!-- ── Full-width headline ── -->
  <div class="cf-headline-band">
    <h3 class="cf-headline">
      Asian Workers Ready for<br/>Employment in Serbia
    </h3>
  </div>

  <!-- ── Two-column body ── -->
  <div class="cf-container">
    <div class="cf-body">

      <!-- LEFT: Lottie animated globe -->
      <div class="cf-globe-wrap">
        <!--
          Lottie renders here.
          The globe animation (network/wireframe sphere with animated nodes)
          is loaded from LottieFiles public CDN via JS below.
          To use your own: change the `path` in lottie.loadAnimation().
        -->
        <div id="lottieGlobe" role="img" aria-label="Animated globe showing global network connections"></div>
      </div>

      <!-- RIGHT: Content -->
      <div class="cf-content">

        <!-- Subtitle -->
        <h2 class="cf-subtitle">
          Agency for Employment of Foreign Workers<br/>in Serbia
        </h2>

        <!-- Body paragraphs — exact text from screenshot -->
        <p class="cf-body-text cf-body-text--justified" >
          HireAisa Workforce Solution is a trusted employment Placement Service Provided by 
          <strong>EURO IMMIGRATION CONSULTING S.R.L</strong>, facilitates hiring foreign workers for 
          <strong>Serbian, Romanian, Macedonian Companies</strong>, serving as a dependable partner 
          for Local businesses seeking international employees.
        </p>

        <p class="cf-body-text cf-body-text--justified" >
          We recruit professionals from countries such as 
          <strong>Bangladesh, India, Sri Lanka, Nepal, Philippines, Vietnam, Egypt and beyond</strong>, 
          with expertise in helping foreign nationals secure employment in Serbia.
        </p>

        <p class="cf-body-text cf-body-text--justified" >
          Our comprehensive services include guiding employers through the process of 
          obtaining <strong>work permits and temporary residency</strong> for their international hires, 
          ensuring a smooth and efficient experience. Specializing in foreign workforce 
          employment, we provide end-to-end mediation services encompassing administrative 
          and legal procedures, making hiring foreign workers in Serbia straightforward and 
          hassle-free.
        </p>

        <p class="cf-body-text cf-body-text--justified" >
          <strong>HireAisa Workforce</strong> offers a secure approach along 
          with comprehensive legal assistance throughout the entire process.
        </p>

        <!-- CTA row -->
        <div class="cf-cta-row">

          <!-- "Contact us now" pill button -->
          <a href="https://wa.me/+8801711924102?text=I'm%20inquiring%20about%20foreign%20workers" class="cf-cta-btn">
            <span class="arrow-circle" aria-hidden="true">
              <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </span>
            Contact us now
          </a>

          <!-- Phone block -->
          <div class="cf-phone-block">
            <span class="cf-phone-label">Or call us directly by clicking on the number</span>
            <a href="https://call.whatsapp.com/voice/g5Kd1MY0oqA6KjxQjylOqg" class="cf-phone-link">+8801711924102</a>
          </div>

        </div>
        <!-- /cf-cta-row -->

      </div>
      <!-- /cf-content -->

    </div>
    <!-- /cf-body -->
  </div>
  <!-- /cf-container -->

</section>
<!-- /contact-foreign section -->

<!-- /Sector Section Starts -->
<section class="sectors">
  <div class="sectors__container">

    <header class="sectors__header">
      <p class="sectors__eyebrow">Labor market in <span>Serbia</span></p>
      <h2 class="sectors__title">Sectors with the highest demand for foreign workers</h2>
      <p class="sectors__intro">Ranked by current hiring volume, these are the ten fields where employers across Serbia are most actively recruiting foreign talent.</p>
    </header>

    <ol class="sectors__grid">

      <li class="sector-card">
        <span class="sector-card__rank">01</span>
        <h3 class="sector-card__title">Construction Workers</h3>
        <span class="sector-card__divider"></span>
        <p class="sector-card__desc">Bricklayers, plumbers and ceramicists</p>
      </li>

      <li class="sector-card">
        <span class="sector-card__rank">02</span>
        <h3 class="sector-card__title">Transport Industry</h3>
        <span class="sector-card__divider"></span>
        <p class="sector-card__desc">Truck drivers and construction machinery operators</p>
      </li>

      <li class="sector-card">
        <span class="sector-card__rank">03</span>
        <h3 class="sector-card__title">Production Workers</h3>
        <span class="sector-card__divider"></span>
        <p class="sector-card__desc">Line operators and general support workers</p>
      </li>

      <li class="sector-card">
        <span class="sector-card__rank">04</span>
        <h3 class="sector-card__title">Cleaning Company Staff</h3>
        <span class="sector-card__divider"></span>
        <p class="sector-card__desc">Industrial and residential floor &amp; window cleaners</p>
      </li>

      <li class="sector-card">
        <span class="sector-card__rank">05</span>
        <h3 class="sector-card__title">Warehouse Workers</h3>
        <span class="sector-card__divider"></span>
        <p class="sector-card__desc">Logistics staff and goods sorters</p>
      </li>

      <li class="sector-card">
        <span class="sector-card__rank">06</span>
        <h3 class="sector-card__title">Courier Workers</h3>
        <span class="sector-card__divider"></span>
        <p class="sector-card__desc">Food delivery riders and drivers</p>
      </li>

      <li class="sector-card">
        <span class="sector-card__rank">07</span>
        <h3 class="sector-card__title">Hotel &amp; Restaurant Workers</h3>
        <span class="sector-card__divider"></span>
        <p class="sector-card__desc">Cooks, kitchen staff and maids</p>
      </li>

      <li class="sector-card">
        <span class="sector-card__rank">08</span>
        <h3 class="sector-card__title">Bakery &amp; Pastry Shop Workers</h3>
        <span class="sector-card__divider"></span>
        <p class="sector-card__desc">Bakers and pastry chefs</p>
      </li>

      <li class="sector-card">
        <span class="sector-card__rank">09</span>
        <h3 class="sector-card__title">Fast Food Workers</h3>
        <span class="sector-card__divider"></span>
        <p class="sector-card__desc">Grill masters and line workers</p>
      </li>

      <li class="sector-card">
        <span class="sector-card__rank">10</span>
        <h3 class="sector-card__title">Textile Industry Workers</h3>
        <span class="sector-card__divider"></span>
        <p class="sector-card__desc">Seamstresses and auxiliary workers</p>
      </li>

    </ol>

  </div>
</section>
<!-- Ends Sector Section -->
@include('template.footer')
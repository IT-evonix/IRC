<!-- ============ HEADER (Figma: 1440x80, inner bar 1280x62 r8) ============ -->
{{-- The #home / #overview / #schedules anchors only exist on the home page,
     so from an inner page (/speakers) they'd be dead links. Prefix them with
     the home URL when we're not already on it — on the home page they stay
     plain same-page anchors. --}}
@php
    $homePrefix = request()->routeIs('home') ? '' : route('home');
@endphp
<header class="site-header">
  <div class="container header-bar">
    <a href="{{ $homePrefix }}#home" class="brand">
      <img src="{{ asset('assets/logo-header.png') }}" alt="Symbiosis School of International Studies" width="301" height="62">
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu"><i class="fa-solid fa-bars"></i></button>
    <nav class="main-nav" id="mainNav">
      <a href="{{ $homePrefix }}#home" class="nav-link active" data-nav="home">Home</a>
      <a href="{{ $homePrefix }}#overview" class="nav-link" data-nav="overview">About</a>
      <a href="{{ $homePrefix }}#schedules" class="nav-link" data-nav="schedules">Schedules</a>
      <a href="{{ route('speakers') }}" class="nav-link" data-nav="speakers">Speakers</a>
      <!-- <a href="#contact" class="nav-link">Venue</a> -->
      <!-- Register dropdown — HOVER opens it on desktop -->
      <div class="nav-dd">
        <a href="#" class="btn-register" aria-haspopup="true" aria-expanded="false">Register Now
          <i class="fa-solid fa-chevron-down"></i></a>
        <div class="dd-menu">
          <a href="https://forms.gle/vkzHRY5cqhwUzh8m9" class="dd-item" target="_blank">SIU Participants</a>
          <a href="https://forms.easebuzz.in/register/SymbiosisUlxg2/International_Relations_Conference_2027" class="dd-item" target="_blank">Non SIU Participants</a>
        </div>
      </div>
    </nav>
  </div>
</header>

<!-- ============ MOBILE REGISTER BUTTON (floats below the header, click opens menu) ============ -->
<div class="reg-float nav-dd" id="regFloat">
  <a href="#" class="btn-register" aria-haspopup="true" aria-expanded="false">Register Now
    <i class="fa-solid fa-chevron-down"></i></a>
  <div class="dd-menu">
    <a href="https://forms.gle/vkzHRY5cqhwUzh8m9" class="dd-item" target="_blank">SIU Participants</a>
    <a href="https://forms.easebuzz.in/register/SymbiosisUlxg2/International_Relations_Conference_2027" class="dd-item" target="_blank">Non SIU Participants</a>
  </div>
</div>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
  <title>@yield('title', 'International Relations Conference 2027 | Global Order, Technology, and Security')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Work+Sans:wght@400;500&family=Outfit:wght@400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

  {{-- Page-specific <head> additions (meta, extra CSS) --}}
  @stack('head')
</head>
<body>

  {{-- Header component: site header + mobile floating register button --}}
  <x-header />

  {{-- Page content --}}
  @yield('content')

  {{-- Footer component --}}
  <x-footer />

  <!-- ============ GO TO TOP BUTTON (fixed, bottom right) ============ -->
  <button class="go-top" id="goTop" aria-label="Back to top">
    <i class="fa-solid fa-arrow-up"></i>
  </button>

  <!-- GSAP (local copy — works offline) + ScrollTrigger for scroll animations -->
  <script src="{{ asset('assets/vendor/gsap.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/ScrollTrigger.min.js') }}"></script>
  <script src="{{ asset('assets/js/script.js') }}"></script>

  {{-- Page-specific scripts --}}
  @stack('scripts')
</body>
</html>

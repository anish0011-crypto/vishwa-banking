<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="@yield('meta_description', 'Vishwajeet Banking Point - banking guidance built on experience and trust. Led by Vishwajeet Raj, a banking and fintech professional.')">
  <meta name="theme-color" content="#0a2540">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
  <title>@yield('title', 'Vishwajeet Banking Point')</title>

  <!-- Bootstrap 5, Bootstrap Icons, Google Fonts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">
  <noscript><style>#pageLoader{display:none!important;}</style></noscript>
</head>
<body>

  <!-- Page Loader -->
  <div class="page-loader" id="pageLoader" role="status" aria-live="polite" aria-label="Loading page">
    <div class="loader-inner">
      <div class="loader-emblem">
        <span class="loader-ring loader-ring-outer"></span>
        <span class="loader-ring loader-ring-inner"></span>
        <div class="loader-logo">
          <img src="{{ asset('images/logo.png') }}" alt="Vishwajeet Banking Point">
        </div>
      </div>
      <div class="loader-brand">Vishwajeet <span>Banking Point</span></div>
      <div class="loader-progress"><span class="loader-progress-bar"></span></div>
    </div>
  </div>

  <!-- Top info bar (scrolls normally) -->
  <div class="topbar d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">
      <div><i class="bi bi-bank me-1"></i> Banking Guidance Built on Experience and Trust</div>
      <div class="d-flex gap-4">
        <a href="tel:+919506562637"><i class="bi bi-telephone me-1"></i> +91 95065 62637</a>
        <a href="mailto:vishwajeetbankingpoint@gmail.com"><i class="bi bi-envelope me-1"></i> vishwajeetbankingpoint@gmail.com</a>
      </div>
    </div>
  </div>

  <!-- Navbar (frozen at top on scroll) -->
  <nav class="navbar navbar-expand-lg navbar-dark" id="mainNav">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="{{ request()->routeIs('home') ? '#home' : route('home') }}">
        <span class="brand-logo"><img src="{{ asset('images/logo.png') }}" alt="Vishwajeet Banking Point logo"></span>
        <span class="brand-text">Vishwajeet <small>Banking Point</small></span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('services*') ? 'active' : '' }}" href="{{ route('services') }}">Services</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('calculator') ? 'active' : '' }}" href="{{ route('calculator') }}">Calculator</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('testimonials') ? 'active' : '' }}" href="{{ route('testimonials') }}">Reviews</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('faq') ? 'active' : '' }}" href="{{ route('faq') }}">FAQ</a></li>
          @if(request()->routeIs('home'))
            <li class="nav-item"><a class="nav-link" href="#join">Careers</a></li>
          @endif
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
          <li class="nav-item nav-cta-item ms-lg-3 mt-2 mt-lg-0"><a class="btn btn-accent" href="tel:+919506562637"><i class="bi bi-telephone me-1"></i> Call Now</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main id="mainContent">
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-5">
          <a class="navbar-brand d-flex align-items-center mb-3" href="{{ request()->routeIs('home') ? '#home' : route('home') }}">
            <span class="brand-logo"><img src="{{ asset('images/logo.png') }}" alt="Vishwajeet Banking Point logo"></span>
            <span class="brand-text">Vishwajeet <small>Banking Point</small></span>
          </a>
          <p class="footer-text">Banking guidance built on experience and trust. Led by Vishwajeet Raj, Banking &amp; Fintech Professional.</p>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
          <h6>Quick links</h6>
          <ul class="list-unstyled footer-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('about') }}">About</a></li>
            @if(request()->routeIs('home'))
              <li><a href="{{ route('home') }}#team">Our Team</a></li>
            @endif
            <li><a href="{{ route('services') }}">Services</a></li>
            <li><a href="{{ route('calculator') }}">EMI Calculator</a></li>
            <li><a href="{{ route('testimonials') }}">Reviews</a></li>
            <li><a href="{{ route('faq') }}">FAQ</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
          </ul>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
          <h6>Contact</h6>
          <ul class="list-unstyled footer-links">
            <li><i class="bi bi-telephone me-2"></i><a href="tel:+919506562637">9506562637</a></li>
            <li><i class="bi bi-envelope me-2"></i><a href="mailto:vishwajeetbankingpoint@gmail.com">vishwajeetbankingpoint@gmail.com</a></li>
            <li class="footer-text"><i class="bi bi-file-earmark-text me-2"></i>GST: 09EMHPR1060Q1ZD</li>
          </ul>
        </div>
      </div>
      <hr>
      <div class="footer-bottom small footer-text d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start gap-2">
        <div>&copy; 2023 Vishwajeet Banking Point Private Limited.</div>
        <div class="text-md-end">Designed and Developed by <strong>Ancha Tech</strong>.</div>
      </div>
    </div>
  </footer>

  <button class="back-to-top" id="backToTop" aria-label="Back to top"><i class="bi bi-arrow-up"></i></button>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/main.js') }}?v={{ filemtime(public_path('js/main.js')) }}"></script>
</body>
</html>

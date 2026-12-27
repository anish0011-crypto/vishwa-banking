@extends('layouts.app')

@section('title', 'About Us | Vishwajeet Banking Point')
@section('meta_description', 'About Vishwajeet Banking Point - banking guidance built on experience and trust. Meet Vishwajeet Raj, banking and fintech professional.')

@section('content')
  <!-- Page banner -->
  <header class="page-banner">
    <div class="hero-shape shape-1"></div>
    <div class="container position-relative">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">About Us</li>
        </ol>
      </nav>
      <h1>About Vishwajeet Banking Point</h1>
      <p class="banner-lead">Banking Guidance Built on Experience and Trust.</p>
    </div>
  </header>

  <!-- Profile: Meet Vishwajeet Raj -->
  <section class="section section-alt" id="profile">
    <div class="container">
      <div class="section-head text-center">
        <span class="eyebrow eyebrow-dark">Our leadership</span>
        <h2>Meet Vishwajeet Raj</h2>
        <p>Banking &amp; Fintech Professional | Business Development | Financial Services</p>
      </div>
      <div class="row g-5">
        <div class="col-lg-4">
          <div class="profile-card">
            <div class="profile-photo"><img src="{{ asset('images/profile.png') }}" alt="Vishwajeet Raj"></div>
            <h3>Vishwajeet Raj</h3>
            <span class="team-role">Banking &amp; Fintech Professional</span>
            <ul class="profile-contact list-unstyled">
              <li><i class="bi bi-telephone-fill"></i> <a href="tel:+919506562637">9506562637</a></li>
              <li><i class="bi bi-envelope-fill"></i> <a href="mailto:vishwajeetbankingpoint@gmail.com">vishwajeetbankingpoint@gmail.com</a></li>
              <li><i class="bi bi-file-earmark-text-fill"></i> GST: 09EMHPR1060Q1ZD</li>
            </ul>
          </div>
        </div>
        <div class="col-lg-8">
          <p class="text-muted">Vishwajeet Banking Point is led by Vishwajeet Raj, a professional with experience in banking, digital payment solutions, fintech distribution and business development.</p>
          <p class="text-muted">With experience across leading financial technology platforms, he has developed knowledge of consultative selling, customer relationship management, marketing campaign development and training program implementation.</p>
          <p class="text-muted">His professional approach focuses on building strong customer relationships, understanding financial service requirements and providing convenient banking-related assistance.</p>

          <h4 class="mt-4 mb-3">Professional Experience</h4>
          <div class="timeline">
            @foreach($experiences as $experience)
              <div class="timeline-item">
                <h5>{{ $experience->title }}</h5>
                <p>{{ $experience->description }}</p>
              </div>
            @endforeach
          </div>

          <h4 class="mt-4 mb-3">Our Expertise</h4>
          <div class="chips">
            @foreach($expertises as $expertise)
              <span class="chip"><i class="bi bi-check-lg"></i> {{ $expertise->name }}</span>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Who we are -->
  <section class="section" id="about">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <span class="eyebrow eyebrow-dark">Who we are</span>
          <h2 class="mb-3">Banking Guidance Built on Experience and Trust</h2>
          <p class="text-muted">Vishwajeet Banking Point is led by Vishwajeet Raj, a professional with experience across banking, digital payments and fintech services.</p>
          <p class="text-muted">With professional associations and experience in the financial services industry, he focuses on providing accessible banking assistance, customer support and convenient financial service solutions.</p>
          <p class="text-muted mb-0">Our aim is to make everyday banking simpler through reliable assistance, customer relationships and service-oriented support.</p>
        </div>
        <div class="col-lg-5">
          <div class="commit-card">
            <div class="commit-icon"><i class="bi bi-hand-thumbs-up"></i></div>
            <h3>Our Commitment</h3>
            <p>At Vishwajeet Banking Point, our focus is on providing customer-oriented assistance, clear communication and convenient access to available banking-related services.</p>
            <p class="mb-0">We believe in building lasting relationships through responsible service and professional support.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Why Choose Us -->
  <section class="section section-alt" id="why-us">
    <div class="container">
      <div class="section-head text-center">
        <span class="eyebrow eyebrow-dark">Why choose us</span>
        <h2>Why Choose Us?</h2>
        <p>Experience, clear communication and a customer-first approach.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="why-item">
            <i class="bi bi-award"></i>
            <h4>Professional Industry Experience</h4>
            <p>Experience across banking, digital payments and fintech services.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="why-item">
            <i class="bi bi-people"></i>
            <h4>Customer-Focused Assistance</h4>
            <p>Strong customer relationships and service-oriented support.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="why-item">
            <i class="bi bi-bank"></i>
            <h4>Banking &amp; Digital Payment Knowledge</h4>
            <p>Practical understanding of banking and digital payment solutions.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="why-item">
            <i class="bi bi-check2-circle"></i>
            <h4>Convenient Financial Services Support</h4>
            <p>Convenient access to available banking-related services.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-band', ['showEnquiryButton' => true])

  <!-- Contact Information -->
  <section class="section section-alt">
    <div class="container">
      <div class="section-head text-center">
        <span class="eyebrow eyebrow-dark">Get in touch</span>
        <h2>Contact Information</h2>
      </div>
      <div class="row g-4 justify-content-center">
        <div class="col-md-6 col-lg-3">
          <div class="why-item">
            <i class="bi bi-person-fill"></i>
            <h4>Contact person</h4>
            <p>Vishwajeet Raj</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="why-item">
            <i class="bi bi-telephone-fill"></i>
            <h4>Mobile</h4>
            <p><a href="tel:+919506562637">9506562637</a></p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="why-item">
            <i class="bi bi-envelope-fill"></i>
            <h4>Email</h4>
            <p class="contact-email"><a href="mailto:vishwajeetbankingpoint@gmail.com">vishwajeetbankingpoint@gmail.com</a></p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="why-item">
            <i class="bi bi-file-earmark-text-fill"></i>
            <h4>GST Number</h4>
            <p>09EMHPR1060Q1ZD</p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

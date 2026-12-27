@extends('layouts.app')

@section('title', 'Services | Vishwajeet Banking Point')
@section('meta_description', 'Banking guidance, digital payment solutions, business support and more from Vishwajeet Banking Point.')

@section('content')
  <header class="page-banner">
    <div class="hero-shape shape-1"></div>
    <div class="container position-relative">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Services</li>
        </ol>
      </nav>
      <h1>Our Services</h1>
      <p class="banner-lead">Everyday banking assistance, explained clearly.</p>
    </div>
  </header>

  <section class="section">
    <div class="container">
      <div class="section-head text-center">
        <span class="eyebrow eyebrow-dark">What we help with</span>
        <h2>Our Services</h2>
        <p>Everyday banking assistance, explained clearly and handled with care.</p>
      </div>
      @include('partials.services-grid', ['services' => $services])
    </div>
  </section>

  @include('partials.partners-section', ['partners' => $partners])

  <section class="section section-alt">
    <div class="container">
      <div class="section-head text-center">
        <span class="eyebrow eyebrow-dark">Simple process</span>
        <h2>How It Works</h2>
      </div>
      <div class="row g-4">
        <div class="col-md-4"><div class="step-card"><div class="step-num">1</div><h4>Get in touch</h4><p>Call, email or use the contact form to reach us.</p></div></div>
        <div class="col-md-4"><div class="step-card"><div class="step-num">2</div><h4>Share your requirement</h4><p>Tell us what you need help with, in simple words.</p></div></div>
        <div class="col-md-4"><div class="step-card"><div class="step-num">3</div><h4>Get guidance</h4><p>We explain the options, documents and next steps clearly.</p></div></div>
      </div>
    </div>
  </section>

  @include('partials.cta-band', ['showEnquiryButton' => true])
@endsection

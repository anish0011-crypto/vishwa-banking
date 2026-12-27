@extends('layouts.app')

@section('title', $partner->name . ' | Vishwajeet Banking Point')
@section('meta_description', $partner->name . ' - ' . $partner->services)

@section('content')
  <header class="page-banner">
    <div class="hero-shape shape-1"></div>
    <div class="container position-relative">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('services') }}#offer">Services</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $partner->name }}</li>
        </ol>
      </nav>
      <h1>{{ $partner->name }}</h1>
      <p class="banner-lead">{{ $partner->services }}</p>
    </div>
  </header>

  <section class="section">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-8">
          <div class="offer-logo-badge mb-3">
            @if($partner->logo)
              <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}">
            @else
              <div class="icon-box"><i class="bi {{ $partner->icon }}"></i></div>
            @endif
          </div>
          <h2 class="mb-3">{{ $partner->name }}</h2>
          <p class="text-muted lead-text">{{ $details['lead_text'] }}</p>

          <h4 class="mt-4 mb-3">What is included</h4>
          <ul class="tick-list">
            @foreach($details['highlights'] as $item)
              <li><i class="bi bi-check-circle-fill"></i><span>{{ $item }}</span></li>
            @endforeach
          </ul>

          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="{{ route('contact', ['service' => $partner->name]) }}" class="btn btn-accent">
              <i class="bi bi-chat-dots me-1"></i> Contact Us for {{ $partner->name }}
            </a>
            <a href="tel:+919506562637" class="btn btn-outline-dark">
              <i class="bi bi-telephone me-1"></i> Call Now
            </a>
          </div>

          <div class="note-box mt-4">
            <i class="bi bi-info-circle-fill"></i>
            <div><strong>Good to know</strong><br>{{ $details['note_text'] }}</div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="side-card">
            <h5>Interested in {{ $partner->name }}?</h5>
            <p class="text-muted small">Get complete onboarding details, required documents and support from Vishwajeet Raj.</p>
            <a href="{{ route('contact', ['service' => $partner->name]) }}" class="btn btn-accent w-100 mb-2">
              <i class="bi bi-envelope me-1"></i> Contact for This Service
            </a>
            <a href="tel:+919506562637" class="btn btn-outline-dark w-100">
              <i class="bi bi-telephone me-1"></i> 9506562637
            </a>
          </div>

          @if($otherPartners->isNotEmpty())
            <div class="side-card mt-4">
              <h5>Other offerings</h5>
              <ul class="side-links list-unstyled mb-0">
                @foreach($otherPartners as $other)
                  <li><a href="{{ route('offers.show', $other->slug) }}"><i class="bi {{ $other->icon }}"></i> {{ $other->name }}</a></li>
                @endforeach
              </ul>
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-band', ['showEnquiryButton' => true, 'contactService' => $partner->name])
@endsection

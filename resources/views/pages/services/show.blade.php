@extends('layouts.app')

@section('title', $service->title . ' | Vishwajeet Banking Point')
@section('meta_description', $service->short_description)

@section('content')
  <header class="page-banner">
    <div class="hero-shape shape-1"></div>
    <div class="container position-relative">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('services') }}">Services</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $service->title }}</li>
        </ol>
      </nav>
      <h1>{{ $service->title }}</h1>
      <p class="banner-lead">{{ $service->short_description }}</p>
    </div>
  </header>

  <section class="section">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-8">
          <div class="icon-box mb-3"><i class="bi {{ $service->icon }}"></i></div>
          <h2 class="mb-3">{{ $service->title }}</h2>
          <p class="text-muted lead-text">{{ $service->lead_text }}</p>
          <h4 class="mt-4 mb-3">How we can help</h4>
          <ul class="tick-list">
            @foreach($service->highlights ?? [] as $item)
              <li><i class="bi bi-check-circle-fill"></i><span>{{ $item }}</span></li>
            @endforeach
          </ul>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="{{ route('contact', ['service' => $service->title]) }}" class="btn btn-accent">
              <i class="bi bi-chat-dots me-1"></i> Contact Us for {{ $service->title }}
            </a>
            @if($service->extra_cta_label && $service->extra_cta_route)
              <a href="{{ route($service->extra_cta_route) }}" class="btn btn-outline-dark">
                <i class="bi bi-calculator me-1"></i> {{ $service->extra_cta_label }}
              </a>
            @endif
          </div>
          <div class="note-box mt-4">
            <i class="bi bi-info-circle-fill"></i>
            <div><strong>Good to know</strong><br>{{ $service->note_text }}</div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="side-card">
            <h5>Talk to us</h5>
            <p class="text-muted small">Have a question about this service? Reach out to Vishwajeet Raj.</p>
            <a href="tel:+919506562637" class="btn btn-accent w-100 mb-2"><i class="bi bi-telephone me-1"></i> 9506562637</a>
            <a href="{{ route('contact', ['service' => $service->title]) }}" class="btn btn-outline-dark w-100">Send an Enquiry</a>
          </div>
          <div class="side-card mt-4">
            <h5>Other services</h5>
            <ul class="side-links list-unstyled mb-0">
              @foreach($otherServices as $other)
                <li><a href="{{ route('services.show', $other->slug) }}"><i class="bi {{ $other->icon }}"></i> {{ $other->title }}</a></li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-band', ['showEnquiryButton' => true, 'contactService' => $service->title])
@endsection

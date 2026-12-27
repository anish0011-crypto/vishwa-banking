@extends('layouts.app')

@section('title', 'FAQ | Vishwajeet Banking Point')
@section('meta_description', 'Frequently asked questions about banking guidance, documents, safety and loans.')

@section('content')
  <header class="page-banner">
    <div class="hero-shape shape-1"></div>
    <div class="container position-relative">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">FAQ</li>
        </ol>
      </nav>
      <h1>Frequently Asked Questions</h1>
      <p class="banner-lead">Clear answers to common banking questions.</p>
    </div>
  </header>

  <section class="section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="section-head text-center">
            <span class="eyebrow eyebrow-dark">Got questions?</span>
            <h2>Frequently Asked Questions</h2>
            <p>Can't find your answer? Call us or send an enquiry.</p>
          </div>
          <div class="accordion" id="faqAccordion">
            @foreach($faqs as $index => $faq)
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $index + 1 }}">{{ $faq->question }}</button>
                </h2>
                <div id="faq{{ $index + 1 }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">{!! $faq->answer_html !!}</div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-band', ['showEnquiryButton' => true])
@endsection

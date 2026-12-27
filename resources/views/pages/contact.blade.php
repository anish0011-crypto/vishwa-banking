@extends('layouts.app')

@section('title', 'Contact Us | Vishwajeet Banking Point')
@section('meta_description', 'Contact Vishwajeet Raj at Vishwajeet Banking Point for banking guidance and support.')

@section('content')
  <header class="page-banner">
    <div class="hero-shape shape-1"></div>
    <div class="container position-relative">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Contact</li>
        </ol>
      </nav>
      <h1>Contact Us</h1>
      <p class="banner-lead">We are happy to help with your banking questions.</p>
    </div>
  </header>

  <section class="section">
    <div class="container">
      <div class="section-head text-center">
        <span class="eyebrow eyebrow-dark">Get in touch</span>
        <h2>Contact Information</h2>
        <p>Send us a message or give us a call. We are happy to help.</p>
      </div>
      @include('partials.contact-section', ['includeCustomerSupport' => true])
    </div>
  </section>
@endsection

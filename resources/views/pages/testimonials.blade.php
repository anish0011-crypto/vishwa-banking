@extends('layouts.app')

@section('title', 'Customer Reviews | Vishwajeet Banking Point')
@section('meta_description', 'What customers say about Vishwajeet Banking Point.')

@section('content')
  <header class="page-banner">
    <div class="hero-shape shape-1"></div>
    <div class="container position-relative">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Reviews</li>
        </ol>
      </nav>
      <h1>Customer Reviews</h1>
      <p class="banner-lead">Feedback from the people we serve.</p>
    </div>
  </header>

  <section class="section" id="testimonials">
    <div class="container">
      <div class="section-head text-center">
        <span class="eyebrow eyebrow-dark">Testimonials</span>
        <h2>Customer<span class="text-accent-red">'s</span> Feed<span class="text-accent-red">back</span></h2>
        <p>Some valuable feedback from some of our valuable customers</p>
      </div>
      @include('partials.testimonials-carousel', ['testimonials' => $testimonials])
      <div class="text-center mt-5">
        <p class="text-muted mb-3">Used our services? We would love to hear from you.</p>
        <a href="{{ route('contact') }}" class="btn btn-accent btn-lg">Share Your Experience</a>
      </div>
    </div>
  </section>
@endsection

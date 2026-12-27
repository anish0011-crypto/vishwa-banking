@extends('layouts.app')

@section('title', 'Loan EMI Calculator | Vishwajeet Banking Point')
@section('meta_description', 'Estimate your monthly loan EMI, total interest and total payable amount.')

@section('content')
  <header class="page-banner">
    <div class="hero-shape shape-1"></div>
    <div class="container position-relative">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">EMI Calculator</li>
        </ol>
      </nav>
      <h1>Loan EMI Calculator</h1>
      <p class="banner-lead">Plan your repayments before you apply.</p>
    </div>
  </header>

  <section class="section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5">
          <span class="eyebrow eyebrow-dark">Plan ahead</span>
          <h2 class="mb-3">Estimate Your Monthly EMI</h2>
          <p class="text-muted">Adjust the sliders to see how loan amount, interest rate and tenure change your monthly instalment before you apply.</p>
          <ul class="check-list mt-4">
            <li><i class="bi bi-check-circle-fill"></i> Instant results as you slide</li>
            <li><i class="bi bi-check-circle-fill"></i> See total interest and total payable</li>
            <li><i class="bi bi-check-circle-fill"></i> Figures are an estimate only</li>
          </ul>
          <div class="note-box mt-4">
            <i class="bi bi-info-circle-fill"></i>
            <div><strong>Please note</strong><br>Actual EMI may differ because of processing fees, rounding and the lender's own terms. Confirm details with your lender.</div>
          </div>
        </div>
        <div class="col-lg-7">
          @include('partials.emi-calculator')
        </div>
      </div>
    </div>
  </section>

  @include('partials.cta-band', ['showEnquiryButton' => true])
@endsection

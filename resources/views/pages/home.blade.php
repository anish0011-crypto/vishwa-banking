@extends('layouts.app')

@section('title', 'Vishwajeet Banking Point')
@section('meta_description', 'Vishwajeet Banking Point - banking guidance built on experience and trust. Led by Vishwajeet Raj, a banking and fintech professional.')

@section('content')
  <!-- Hero -->
  <header class="hero" id="home">
    <div class="hero-shape shape-1"></div>
    <div class="hero-shape shape-2"></div>
    <div class="container position-relative">
      <div class="row align-items-center gy-5">
        <div class="col-lg-7">
          <span class="eyebrow"><i class="bi bi-shield-check me-1"></i> Vishwajeet Banking Point</span>
          <h1 class="hero-title">Banking Guidance Built on <span class="text-gradient">Experience and Trust.</span></h1>
          <p class="hero-lead">Our aim is to make everyday banking simpler through reliable assistance, customer relationships and service-oriented support.</p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="{{ route('about') }}" class="btn btn-accent btn-lg">Read More About Us</a>
            <a href="#contact" class="btn btn-outline-light btn-lg">Contact Us</a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="image-head">
            <img src="{{ asset('images/h1.png') }}" alt="image-header" class="animate-image">
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- About -->
  <section class="section" id="about">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <span class="eyebrow eyebrow-dark">About Vishwajeet Banking Point</span>
          <h2 class="mb-3">Banking Guidance Built on Experience and Trust</h2>
          <p class="text-muted">Vishwajeet Banking Point is led by Vishwajeet Raj, a professional with experience across banking, digital payments and fintech services.</p>
          <p class="text-muted">With professional associations and experience in the financial services industry, he focuses on providing accessible banking assistance, customer support and convenient financial service solutions.</p>
          <p class="text-muted">Our aim is to make everyday banking simpler through reliable assistance, customer relationships and service-oriented support.</p>
          <a href="{{ route('about') }}" class="btn btn-accent mt-2">Read More About Us <i class="bi bi-arrow-right ms-1"></i></a>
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

  <!-- Services -->
  <section class="section section-alt" id="services">
    <div class="container">
      <div class="section-head text-center">
        <span class="eyebrow eyebrow-dark">What we help with</span>
        <h2>Our Services</h2>
        <p>Everyday banking assistance, explained clearly and handled with care.</p>
      </div>
      @include('partials.services-grid', ['services' => $services])
    </div>
  </section>

  <!-- What we offer -->
  @include('partials.partners-section', ['partners' => $partners])

  <!-- Why Choose Us -->
  <section class="section" id="why-us">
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

  <!-- Our Team -->
  @if($teamMembers->isNotEmpty())
    <section class="section section-alt" id="team">
      <div class="container">
        <div class="section-head text-center">
          <span class="eyebrow eyebrow-dark">Our Team</span>
          <h2>A Family of <span class="text-accent-red">10+</span> Members</h2>
          <p>Friendly, experienced and always ready to help.</p>
        </div>
        <div class="row g-4 justify-content-center" id="teamGrid">
          @foreach($teamMembers as $member)
            <div class="col-sm-6 col-lg-4 col-xl-3">
              <div class="team-card">
                <div class="team-avatar" data-initials="{{ $member->initials }}">
                  @if($member->photo)
                    <img src="{{ asset($member->photo) }}" alt="{{ $member->name }}" loading="lazy">
                  @else
                    {{ $member->initials }}
                  @endif
                </div>
                <h4>{{ $member->name }}</h4>
                @if($member->experience)
                  <div class="team-exp">{{ $member->experience }} years of experience</div>
                @endif
                <span class="team-role">{{ $member->role }}</span>
                @if($member->phone || $member->email)
                  <div class="team-social">
                    @if($member->phone)
                      <a href="tel:+91{{ $member->phone }}" aria-label="Call {{ $member->name }}"><i class="bi bi-telephone-fill"></i></a>
                    @endif
                    @if($member->email)
                      <a href="mailto:{{ $member->email }}" aria-label="Email {{ $member->name }}"><i class="bi bi-envelope-fill"></i></a>
                    @endif
                  </div>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <!-- Join our team -->
  <section class="section" id="join">
    <div class="container">
      <div class="section-head text-center">
        <span class="eyebrow eyebrow-dark">We are Hiring</span>
        <h2>Join our team</h2>
        <p>Apply for BDE (Business Development Executive), Freelancer, Promoter.</p>
      </div>
      <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">
          <form class="join-form needs-validation" id="joinForm" action="{{ route('careers.store') }}" method="POST" enctype="multipart/form-data" data-otp-purpose="career" data-otp-send-url="{{ route('email-otp.send') }}" data-otp-verify-url="{{ route('email-otp.verify') }}" novalidate>
            @csrf
            <input type="hidden" name="_form" value="career">
            <input type="hidden" name="_form_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
            <div class="hp-field" aria-hidden="true">
              <label for="jWebsite">Website</label>
              <input type="text" id="jWebsite" name="website" tabindex="-1" autocomplete="off">
            </div>
            <div class="mb-3">
              <input type="text" class="form-control" id="jName" name="name" value="{{ old('name') }}" placeholder="Full name *" aria-label="Full name" required minlength="3" autocomplete="name">
              <div class="invalid-feedback">Please enter your full name (at least 3 characters).</div>
            </div>
            <div class="mb-3">
              <div class="d-flex justify-content-end mb-1">
                <span class="otp-verified-badge d-none" data-otp-badge><i class="bi bi-patch-check-fill me-1"></i>Email Verified</span>
              </div>
              <div class="input-group has-validation">
                <input type="email" class="form-control" id="jEmail" name="email" value="{{ old('email') }}" placeholder="Email address *" aria-label="Email address" required autocomplete="email" data-otp-email>
                <button type="button" class="btn btn-outline-success fw-semibold" data-otp-send>Send OTP</button>
                <div class="invalid-feedback">Please enter a valid, real email address.</div>
              </div>
              <div class="otp-box d-none mt-2" data-otp-box>
                <div class="d-flex flex-wrap align-items-center gap-2">
                  <input type="text" class="form-control form-control-sm otp-input" inputmode="numeric" maxlength="6" placeholder="Enter 6-digit OTP" aria-label="Email verification OTP" data-otp-code>
                  <button type="button" class="btn btn-accent btn-sm" data-otp-verify>Verify OTP</button>
                </div>
                <div class="small mt-1" data-otp-status></div>
              </div>
            </div>
            <div class="mb-3">
              <input type="tel" class="form-control" id="jPhone" name="phone" value="{{ old('phone') }}" placeholder="Contact number *" aria-label="Contact number" required pattern="[6-9][0-9]{9}" inputmode="numeric" maxlength="10" autocomplete="tel-national">
              <div class="invalid-feedback">Enter a valid 10-digit mobile number.</div>
            </div>
            <div class="mb-3">
              <input type="text" class="form-control" id="jAddress" name="address" value="{{ old('address') }}" placeholder="Full address *" aria-label="Full address" required minlength="5" autocomplete="street-address">
              <div class="invalid-feedback">Please enter your full address (at least 5 characters).</div>
            </div>
            <div class="mb-3">
              <input type="text" class="form-control" id="jPin" name="pin_code" value="{{ old('pin_code') }}" placeholder="Area pin code *" aria-label="Area pin code" required pattern="[0-9]{6}" inputmode="numeric" maxlength="6" autocomplete="postal-code">
              <div class="invalid-feedback">Enter a valid 6-digit pin code.</div>
            </div>
            <div class="mb-3">
              <textarea class="form-control" id="jAbout" name="about" rows="5" placeholder="Details about yourself... *" aria-label="Details about yourself" required minlength="10">{{ old('about') }}</textarea>
              <div class="invalid-feedback">Please write at least 10 characters about yourself.</div>
            </div>
            <div class="mb-3">
              <div class="resume-upload-box">
                <label for="jResume" class="form-label d-flex justify-content-between align-items-center mb-2">
                  <span><i class="bi bi-file-earmark-arrow-up me-1 text-green"></i> Upload Resume <span class="text-accent-red">*</span></span>
                  <small class="text-muted">Max 10 MB</small>
                </label>
                <input
                  type="file"
                  class="form-control"
                  id="jResume"
                  name="resume"
                  accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                  required
                >
                <div class="form-text" id="jResumeHelp">Accepted formats: PDF, DOC, DOCX (required, up to 10 MB).</div>
                <div class="invalid-feedback" id="jResumeFeedback">Please upload your resume (PDF, DOC, or DOCX, up to 10 MB).</div>
              </div>
            </div>
            <button type="submit" class="btn btn-accent btn-lg w-100">Apply</button>
            <div class="alert alert-success {{ session('career_success') ? '' : 'd-none' }} mt-3 mb-0" id="joinSuccess" role="alert">
              <i class="bi bi-check-circle me-1"></i> WhatsApp should open with your application ready to send. Please press send to complete it.
              @if(session('whatsapp_url'))
                <div class="mt-2">
                  <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener" class="btn btn-sm btn-success">Open WhatsApp</a>
                </div>
              @endif
            </div>
            @php
              $hasCareerError = $errors->any() && old('_form') === 'career';
            @endphp
            <div class="alert alert-danger {{ $hasCareerError ? '' : 'd-none' }} mt-3 mb-0" id="joinError" role="alert">
              <i class="bi bi-exclamation-triangle me-1"></i> <span id="joinErrorText">{{ $hasCareerError ? $errors->first() : '' }}</span>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- EMI Calculator -->
  <section class="section" id="calculator">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5">
          <span class="eyebrow eyebrow-dark">Plan ahead</span>
          <h2 class="mb-3">Loan EMI Calculator</h2>
          <p class="text-muted">Estimate your monthly instalment before you apply. Adjust the sliders to see how amount, rate and tenure change your EMI.</p>
          <ul class="check-list mt-4">
            <li><i class="bi bi-check-circle-fill"></i> Instant results as you slide</li>
            <li><i class="bi bi-check-circle-fill"></i> See total interest and total payable</li>
            <li><i class="bi bi-check-circle-fill"></i> Figures are an estimate only</li>
          </ul>
        </div>
        <div class="col-lg-7">
          @include('partials.emi-calculator')
        </div>
      </div>
    </div>
  </section>

  <!-- Customer's Feedback -->
  @if($testimonials->isNotEmpty())
    <section class="section section-alt" id="testimonials">
      <div class="container">
        <div class="section-head text-center">
          <span class="eyebrow eyebrow-dark">Testimonials</span>
          <h2>Customer<span class="text-accent-red">'s</span> Feed<span class="text-accent-red">back</span></h2>
          <p>Some valuable feedback from some of our valuable customers</p>
        </div>
        @include('partials.testimonials-carousel', ['testimonials' => $testimonials])
      </div>
    </section>
  @endif

  <!-- CTA band -->
  @include('partials.cta-band', ['showEnquiryButton' => false])

  <!-- FAQ -->
  <section class="section" id="faq">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="section-head text-center">
            <span class="eyebrow eyebrow-dark">Got questions?</span>
            <h2>Frequently Asked Questions</h2>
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

  <!-- Contact -->
  <section class="section section-alt" id="contact">
    <div class="container">
      <div class="section-head text-center">
        <span class="eyebrow eyebrow-dark">Get in touch</span>
        <h2>Contact Information</h2>
        <p>Send us a message or give us a call. We are happy to help.</p>
      </div>
      @include('partials.contact-section', ['includeCustomerSupport' => false])
    </div>
  </section>
@endsection

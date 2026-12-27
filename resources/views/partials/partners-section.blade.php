<section class="section" id="offer">
  <div class="container">
    <div class="section-head text-center">
      <span class="eyebrow eyebrow-dark">Services</span>
      <h2>What Do <span class="text-accent-red">We</span> Offer?</h2>
      <p>Our company offers all types of banking services and work opportunities in marketing. We also hire trainees and freelancers.</p>
    </div>
    <div class="row g-4" id="partnerGrid">
      @foreach($partners as $partner)
        <div class="col-md-6 col-lg-4">
          <div class="partner-card position-relative">
            <div class="partner-logo" data-icon="{{ $partner->icon }}">
              @if($partner->logo)
                <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" loading="lazy">
              @else
                <i class="bi {{ $partner->icon }}"></i>
              @endif
            </div>
            <h3>{{ $partner->name }}</h3>
            <p><strong>Services:</strong> {{ $partner->services }}</p>
            <a href="{{ route('offers.show', $partner->slug) }}" class="know-more stretched-link">View details <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
    <div>
      <h3 class="mb-1">Need banking assistance?</h3>
      <p class="mb-0">Call or message Vishwajeet Raj and we will get back to you.</p>
    </div>
    @if($showEnquiryButton ?? true)
      <div class="d-flex flex-wrap gap-2">
        <a href="tel:+919506562637" class="btn btn-light btn-lg fw-semibold"><i class="bi bi-telephone me-1"></i> 9506562637</a>
        <a href="{{ isset($contactService) ? route('contact', ['service' => $contactService]) : route('contact') }}" class="btn btn-outline-light btn-lg fw-semibold">Send Enquiry</a>
      </div>
    @else
      <a href="tel:+919506562637" class="btn btn-light btn-lg fw-semibold"><i class="bi bi-telephone me-1"></i> 9506562637</a>
    @endif
  </div>
</section>

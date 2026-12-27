<div class="row g-4">
  <div class="col-lg-5">
    <div class="contact-info">
      <div class="contact-row">
        <i class="bi bi-person-fill"></i>
        <div><strong>Contact person</strong><br>Vishwajeet Raj</div>
      </div>
      <div class="contact-row">
        <i class="bi bi-telephone-fill"></i>
        <div><strong>Mobile</strong><br><a href="tel:+919506562637">9506562637</a></div>
      </div>
      <div class="contact-row">
        <i class="bi bi-envelope-fill"></i>
        <div><strong>Email</strong><br><a href="mailto:vishwajeetbankingpoint@gmail.com">vishwajeetbankingpoint@gmail.com</a></div>
      </div>
      <div class="contact-row mb-0">
        <i class="bi bi-file-earmark-text-fill"></i>
        <div><strong>GST Number</strong><br>09EMHPR1060Q1ZD</div>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <form class="contact-form needs-validation" id="contactForm" action="{{ route('contact.store') }}" method="POST" data-otp-purpose="contact" data-otp-send-url="{{ route('email-otp.send') }}" data-otp-verify-url="{{ route('email-otp.verify') }}" novalidate>
      @csrf
      <input type="hidden" name="_form" value="contact">
      <input type="hidden" name="_form_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
      <div class="hp-field" aria-hidden="true">
        <label for="cWebsite">Website</label>
        <input type="text" id="cWebsite" name="website" tabindex="-1" autocomplete="off">
      </div>
      <div class="row g-3">
        <div class="col-md-6">
          <label for="cName" class="form-label">Full name <span class="text-accent-red">*</span></label>
          <input type="text" class="form-control" id="cName" name="name" value="{{ old('name') }}" required minlength="3" autocomplete="name" placeholder="Enter your full name">
          <div class="invalid-feedback">Please enter your full name (at least 3 characters).</div>
        </div>
        <div class="col-md-6">
          <label for="cPhone" class="form-label">Mobile number <span class="text-accent-red">*</span></label>
          <input type="tel" class="form-control" id="cPhone" name="phone" value="{{ old('phone') }}" required pattern="[6-9][0-9]{9}" maxlength="10" inputmode="numeric" autocomplete="tel-national" placeholder="10-digit number">
          <div class="invalid-feedback">Enter a valid 10-digit mobile number.</div>
        </div>
        <div class="col-12">
          <label for="cEmail" class="form-label d-flex justify-content-between align-items-center">
            <span>Email address <span class="text-accent-red">*</span></span>
            <span class="otp-verified-badge d-none" data-otp-badge><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
          </label>
          <div class="input-group has-validation">
            <input type="email" class="form-control" id="cEmail" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@example.com" data-otp-email>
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
        <div class="col-12">
          <label for="cService" class="form-label">I need help with <span class="text-accent-red">*</span></label>
          @php
            $serviceOptions = [
              'Account assistance',
              'Digital payment solutions',
              'Mobile / internet banking',
              'Business support',
              'Loan guidance',
            ];
            if ($includeCustomerSupport ?? false) {
              $serviceOptions[] = 'Customer support';
            }
            $selectedService = trim((string) old('service', request('service', '')));
            if (strcasecmp($selectedService, 'Mobile & Internet Banking') === 0) {
              $selectedService = 'Mobile / internet banking';
            }
            $matchedOption = collect($serviceOptions)->first(
              fn (string $opt) => strcasecmp($opt, $selectedService) === 0
            );
            if ($selectedService !== '' && ! $matchedOption && strcasecmp($selectedService, 'Other') !== 0) {
              $serviceOptions[] = $selectedService;
              $matchedOption = $selectedService;
            } elseif (strcasecmp($selectedService, 'Other') === 0) {
              $matchedOption = 'Other';
            }
          @endphp
          <select class="form-select" id="cService" name="service" required>
            <option value="" {{ $matchedOption ? '' : 'selected' }} disabled>Choose a service</option>
            @foreach($serviceOptions as $option)
              <option value="{{ $option }}" {{ $matchedOption === $option ? 'selected' : '' }}>{{ $option }}</option>
            @endforeach
            <option value="Other" {{ $matchedOption === 'Other' ? 'selected' : '' }}>Other</option>
          </select>
          <div class="invalid-feedback">Please choose a service.</div>
        </div>
        <div class="col-12">
          <label for="cMessage" class="form-label">Message <span class="text-accent-red">*</span></label>
          <textarea class="form-control" id="cMessage" name="message" rows="4" required minlength="10" placeholder="Write your enquiry details...">{{ old('message') }}</textarea>
          <div class="invalid-feedback">Please write at least 10 characters.</div>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-accent btn-lg w-100">Send Message</button>
        </div>
        <div class="col-12">
          <div class="alert alert-success {{ session('contact_success') ? '' : 'd-none' }} mb-0" id="formSuccess" role="alert">
            <i class="bi bi-check-circle me-1"></i> <span id="formSuccessText">{{ session('contact_success', 'Thank you! Your enquiry has been saved. Vishwajeet Banking Point will contact you soon.') }}</span>
          </div>
          @php
            $hasContactError = $errors->any() && old('_form', 'contact') === 'contact';
          @endphp
          <div class="alert alert-danger {{ $hasContactError ? '' : 'd-none' }} mb-0" id="formError" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> <span id="formErrorText">{{ $hasContactError ? $errors->first() : '' }}</span>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

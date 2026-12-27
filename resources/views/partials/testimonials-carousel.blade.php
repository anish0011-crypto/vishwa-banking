@if($testimonials->isNotEmpty())
  <div id="testiCarousel" class="carousel slide carousel-fade testi-slider" data-bs-ride="carousel" data-bs-interval="4500" data-bs-pause="hover" aria-label="Customer reviews">
    <div class="carousel-inner" id="testiInner">
      @foreach($testimonials as $index => $testimonial)
        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
          <div class="testi-card">
            <i class="bi bi-quote quote-icon"></i>
            <div class="testi-photo" data-initials="{{ $testimonial->initials }}">
              @if($testimonial->photo)
                <img src="{{ asset($testimonial->photo) }}" alt="{{ $testimonial->name }}">
              @else
                {{ $testimonial->initials }}
              @endif
            </div>
            <div class="stars" aria-label="{{ $testimonial->stars }} out of 5 stars">
              @for($s = 0; $s < max(0, min(5, $testimonial->stars)); $s++)
                <i class="bi bi-star-fill"></i>
              @endfor
            </div>
            <p>{{ $testimonial->text }}</p>
            <div class="testi-name">
              {{ $testimonial->name }}
              @if($testimonial->place)
                <small>{{ $testimonial->place }}</small>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
    <div class="carousel-indicators {{ $testimonials->count() < 2 ? 'd-none' : '' }}" id="testiIndicators">
      @foreach($testimonials as $index => $testimonial)
        <button type="button" data-bs-target="#testiCarousel" data-bs-slide-to="{{ $index }}"
          @if($index === 0) class="active" aria-current="true" @endif
          aria-label="Review {{ $index + 1 }}"></button>
      @endforeach
    </div>
    <button class="carousel-control-prev {{ $testimonials->count() < 2 ? 'd-none' : '' }}" type="button" data-bs-target="#testiCarousel" data-bs-slide="prev" aria-label="Previous review"><i class="bi bi-chevron-left"></i></button>
    <button class="carousel-control-next {{ $testimonials->count() < 2 ? 'd-none' : '' }}" type="button" data-bs-target="#testiCarousel" data-bs-slide="next" aria-label="Next review"><i class="bi bi-chevron-right"></i></button>
  </div>
@endif

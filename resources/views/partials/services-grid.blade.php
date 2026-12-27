<div class="row g-4">
  @foreach($services as $service)
    <div class="col-md-6 col-lg-4">
      <div class="service-card position-relative">
        <div class="icon-box"><i class="bi {{ $service->icon }}"></i></div>
        <h3>{{ $service->title }}</h3>
        <p>{{ $service->short_description }}</p>
        <a class="learn-more stretched-link" href="{{ route('services.show', $service->slug) }}">Learn more <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  @endforeach
</div>

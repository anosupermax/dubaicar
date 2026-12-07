@extends('layouts.public')
@section('title', $car->make.' '.$car->model.' — Dubai Car Clinic Ltd')
@section('content')
@php($carImages = $car->display_images)
<section class="max-w-6xl mx-auto px-4 py-12 space-y-8">
  <div data-car-gallery tabindex="0" role="region" aria-label="Car photo gallery" aria-roledescription="carousel" class="relative mx-auto w-full overflow-hidden rounded-3xl border border-[#2F5BFF]/25 bg-black/40 focus:outline-none focus:ring-2 focus:ring-sky-400">
    @foreach($carImages as $image)
    <div data-gallery-slide role="group" aria-roledescription="slide" aria-label="Photo {{ $loop->iteration }} of {{ count($carImages) }}" @if(!$loop->first) hidden aria-hidden="true" @endif>
      <img src="{{ $image }}" alt="{{ $car->make }} {{ $car->model }} photo {{ $loop->iteration }}" class="block w-full h-auto object-contain" style="max-height: 75vh">
    </div>
    @endforeach
    @if(count($carImages) > 1)
    <button type="button" data-gallery-previous aria-label="Previous photo" class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full bg-black/70 p-3 text-white hover:bg-black">
      <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>
    </button>
    <button type="button" data-gallery-next aria-label="Next photo" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-black/70 p-3 text-white hover:bg-black">
      <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
    </button>
    <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-3 rounded-full bg-black/70 px-4 py-2">
      <p data-gallery-counter aria-live="polite" class="text-sm font-semibold text-white">Photo 1 of {{ count($carImages) }}</p>
      <div class="flex gap-1">
        @foreach($carImages as $image)
        <button type="button" data-gallery-dot aria-label="Show photo {{ $loop->iteration }}" aria-current="{{ $loop->first ? 'true' : 'false' }}" class="h-2.5 w-2.5 rounded-full {{ $loop->first ? 'bg-white' : 'bg-white/40' }}"></button>
        @endforeach
      </div>
    </div>
    @endif
  </div>
  <div>
    <p class="text-sky2 font-bold tracking-[.25em] text-xs">{{ $car->sale_status }}</p>
    <h1 class="font-display font-black text-4xl mt-2">{{ $car->make }} {{ $car->model }}</h1>
    <p class="font-display font-black text-3xl text-sky2 mt-4">₦{{ number_format($car->price_kobo/100,2) }}</p>
    <section class="mt-6">
      <h2 class="font-display font-bold text-xl mb-3">Car Details</h2>
      <dl class="grid sm:grid-cols-2 gap-3 text-sm">
        @foreach([
          ['Make', $car->make],
          ['Model', $car->model],
          ['Year', $car->year],
          ['Color', $car->color],
          ['Mileage', $car->mileage],
          ['VIN', $car->vin],
          ['Plate Number', $car->plate_number],
          ['Availability', $car->sale_status],
        ] as [$label, $value])
        <div class="card-dark p-3">
          <dt class="text-xs text-slate-400">{{ $label }}</dt>
          <dd class="mt-1 font-semibold">{{ filled($value) ? $value : 'Not provided' }}</dd>
        </div>
        @endforeach
      </dl>
    </section>
    <section class="mt-6">
      <h2 class="font-display font-bold text-xl">Description</h2>
      <p class="text-slate-300 mt-2 text-sm leading-relaxed">{{ $car->description ?: 'No additional description provided.' }}</p>
    </section>
    <div class="grid grid-cols-2 gap-3 mt-6 text-sm">
      @foreach([['✓ Inspected','Full multi-point check'],['✓ Verified','Clean documentation'],['✓ Warranty talk','Ask about cover'],['✓ Delivery','Nationwide available']] as $b)
      <div class="card-dark p-3"><p class="font-bold">{{ $b[0] }}</p><p class="text-xs text-slate-400">{{ $b[1] }}</p></div>
      @endforeach
    </div>
    <div class="flex flex-wrap gap-3 mt-6">
      <a href="{{ route('public.contact', ['car' => $car->id]) }}" class="btn-royal">Enquire About This Car →</a>
      <a href="{{ route('public.car-loan', ['car' => 1]) }}#apply" class="btn-royal">Car Financing →</a>
      <a href="{{ route('public.cars') }}" class="btn-ghost">← All cars</a>
    </div>
  </div>
</section>
@endsection
@push('scripts')
<script>
(() => {
  const gallery = document.querySelector('[data-car-gallery]');
  if (!gallery) return;

  const slides = Array.from(gallery.querySelectorAll('[data-gallery-slide]'));
  const dots = Array.from(gallery.querySelectorAll('[data-gallery-dot]'));
  const counter = gallery.querySelector('[data-gallery-counter]');
  if (slides.length < 2) return;

  let activeIndex = 0;
  const showSlide = (index) => {
    activeIndex = (index + slides.length) % slides.length;
    slides.forEach((slide, slideIndex) => {
      slide.hidden = slideIndex !== activeIndex;
      slide.setAttribute('aria-hidden', String(slide.hidden));
    });
    dots.forEach((dot, dotIndex) => {
      const active = dotIndex === activeIndex;
      dot.setAttribute('aria-current', String(active));
      dot.classList.toggle('bg-white', active);
      dot.classList.toggle('bg-white/40', !active);
    });
    counter.textContent = `Photo ${activeIndex + 1} of ${slides.length}`;
  };

  gallery.querySelector('[data-gallery-previous]').addEventListener('click', () => showSlide(activeIndex - 1));
  gallery.querySelector('[data-gallery-next]').addEventListener('click', () => showSlide(activeIndex + 1));
  dots.forEach((dot, index) => dot.addEventListener('click', () => showSlide(index)));
  gallery.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowLeft') {
      event.preventDefault();
      showSlide(activeIndex - 1);
    } else if (event.key === 'ArrowRight') {
      event.preventDefault();
      showSlide(activeIndex + 1);
    }
  });

  let touchStartX = null;
  gallery.addEventListener('touchstart', (event) => {
    touchStartX = event.changedTouches[0].clientX;
  }, { passive: true });
  gallery.addEventListener('touchend', (event) => {
    if (touchStartX === null) return;
    const distance = event.changedTouches[0].clientX - touchStartX;
    touchStartX = null;
    if (Math.abs(distance) < 40) return;
    showSlide(activeIndex + (distance < 0 ? 1 : -1));
  }, { passive: true });
})();
</script>
@endpush

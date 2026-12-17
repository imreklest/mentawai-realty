@extends('layouts.app')

@section('content')

  <main class="mx-auto max-w-6xl px-4 py-8">

    <!-- Back Button -->
    <a href="{{ route('home', ['locale' => $locale]) }}#properti" class="text-sm font-semibold text-brand hover:underline">
      &larr; {{ __('detail.back') }}
    </a>

    <div class="mt-4 grid gap-8 lg:grid-cols-5">

      <!-- Property Images -->
      <div class="lg:col-span-3">

        <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-slate-100">

          {{-- Gambar utama --}}
          <img id="photo-current" src="{{ asset($images->first()) }}" alt="{{ $p->title }}"
            class="absolute inset-0 h-full w-full object-cover opacity-100 transition-opacity duration-[2000ms] ease-in-out">

          <img id="photo-next" src="{{ asset($images->first()) }}" alt="{{ $p->title }}"
            class="absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-[2000ms] ease-in-out">

          @if ($images->count() > 1)
            <button type="button" id="prev-photo"
              class="absolute left-3 top-1/2 z-10 -translate-y-1/2 rounded-full bg-white/50 p-3 shadow">
              &#10094;
            </button>

            <button type="button" id="next-photo"
              class="absolute right-3 top-1/2 z-10 -translate-y-1/2 rounded-full bg-white/50 p-3 shadow">
              &#10095;
            </button>

            <span id="photo-counter"
              class="absolute bottom-3 right-3 z-10 rounded-full bg-black/60 px-3 py-1 text-sm text-white">
              1 / {{ $images->count() }}
            </span>
          @endif
        </div>

        {{-- Thumbnail --}}
        @if ($images->count() > 1)
          <div class="mt-3 grid grid-cols-5 gap-2">
            @foreach ($images as $i => $path)
              <button type="button" data-thumb="{{ asset($path) }}" data-index="{{ $i }}"
                class="slider-thumb aspect-square overflow-hidden rounded-lg bg-slate-100
                    {{ $i === 0 ? 'ring-2 ring-brand' : '' }}">

                <img src="{{ asset($path) }}" alt="{{ __('detail.photo', ['number' => $i + 1]) }}" loading="lazy"
                  class="h-full w-full object-cover">
              </button>
            @endforeach
          </div>
        @endif

      </div>

      <!-- Property Information -->
      <div class="lg:col-span-2">

        <span class="rounded-full bg-brand-light px-3 py-1 text-xs font-bold text-brand-dark">
          {{ $p->certificate }}
        </span>

        <h1 class="mt-3 text-2xl font-extrabold leading-snug">
          {{ $p->title }}
        </h1>


        <p class="mt-1 text-slate-500">
          {{ $p->location }}
        </p>

        <p class="mt-4 text-3xl font-extrabold text-brand">
          Rp {{ number_format($p->price, 0, ',', '.') }}
        </p>

        <!-- WhatsApp Button -->
        @if ($p->availability === 'available')
          <a href="{{ route('property.click-wa', ['id' => $p->id]) }}" target="_blank" rel="noopener noreferrer" data-wa
            data-property="{{ $p->id }}"
            class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-[#25D366] px-5 py-4 text-base font-bold text-white shadow-lg transition hover:brightness-95">

            {{-- SVG WhatsApp --}}
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
              <path
                d="M20.52 3.48A11.87 11.87 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.96L0 24l6.3-1.65a11.9 11.9 0 0 0 5.74 1.46h.01c6.55 0 11.89-5.34 11.9-11.9a11.83 11.83 0 0 0-3.43-8.43ZM12.05 21.8a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.74.98.99-3.65-.24-.37a9.85 9.85 0 0 1-1.52-5.27c0-5.47 4.45-9.92 9.92-9.92a9.85 9.85 0 0 1 7.01 2.91 9.85 9.85 0 0 1 2.9 7.01c0 5.47-4.45 9.92-9.92 9.92Z" />
            </svg>

            {{ __('detail.contact_whatsapp') }}
          </a>
        @else
          <button type="button" disabled
            class="mt-6 flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-slate-300 px-5 py-4 text-base font-bold text-slate-500 shadow-none">

            {{ $p->availability === 'sold' ? __('detail.sold') : __('detail.rented') }}

          </button>
        @endif

        <!-- Property Specification -->
        <table class="mt-6 w-full text-sm">

          <tbody class="divide-y divide-slate-100">

            <tr>
              <td class="py-2.5 text-slate-500">
                {{ __('detail.land_area') }}
              </td>

              <td class="py-2.5 text-right font-semibold">
                {{ number_format((int) $p->land_area, 0, ',', '.') }} m²
              </td>
            </tr>

            @if ($p->building_area)
              <tr>
                <td class="py-2.5 text-slate-500">
                  {{ __('detail.building_area') }}
                </td>

                <td class="py-2.5 text-right font-semibold">
                  {{ number_format((int) $p->building_area, 0, ',', '.') }} m²
                </td>
              </tr>
            @endif

            <tr>
              <td class="py-2.5 text-slate-500">
                {{ __('detail.certificate') }}
              </td>

              <td class="py-2.5 text-right font-semibold">
                {{ $p->certificate }}
              </td>
            </tr>

            <tr>
              <td class="py-2.5 text-slate-500">
                {{ __('detail.location') }}
              </td>

              <td class="py-2.5 text-right font-semibold">
                {{ $p->location }}
              </td>
            </tr>

          </tbody>

        </table>

      </div>

    </div>

    <!-- Description -->
    @if (trim((string) $p->description) !== '')
      <section class="mt-10 max-w-3xl">

        <h2 class="text-lg font-extrabold">
          {{ __('detail.description') }}
        </h2>

        <div class="mt-2 whitespace-pre-line leading-relaxed text-slate-600">{{ $p->description }}</div>

      </section>
    @endif


    {{-- REKOMENDASI PROPERTI --}}
    @if (in_array($p->availability, ['sold', 'rented']) && $recommendations->isNotEmpty())
      <section class="mt-12 border-t border-slate-200 pt-10">

        <div class="mb-6">
          <span class="text-sm font-bold uppercase tracking-wider text-brand">
            {{ __('detail.other_properties') }}
          </span>

          <h2 class="mt-2 text-2xl font-bold text-slate-900">
            {{ __('detail.available_same_area') }}
          </h2>

          <p class="mt-2 text-sm text-slate-500">
            {{ __('detail.recommendation_description') }}
          </p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

          @foreach ($recommendations as $item)
            <a href="{{ route('property.detail', [
                'locale' => $locale,
                'slug' => $item->slug,
            ]) }}"
              class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-lg">

              <div class="p-5">

                <div class="aspect-4/3 overflow-hidden bg-slate-100">
                  <img src="{{ $item->image_path ? asset($item->image_path) : asset('assets/placeholder.svg') }}"
                    alt="{{ $item->title }}" loading="lazy"
                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                </div>

                <span class="mt-2 inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">
                  {{ __('detail.available') }}
                </span>

                <h3 class="mt-4 line-clamp-2 font-bold text-slate-900 transition group-hover:text-brand">
                  {{ $item->title }}
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                  {{ $item->location }}
                </p>

                <p class="mt-4 text-lg font-bold text-brand">
                  Rp {{ number_format($item->price, 0, ',', '.') }}
                </p>

                <span class="mt-4 inline-block text-sm font-semibold text-brand">
                  {{ __('detail.view_property') }} →
                </span>

              </div>

            </a>
          @endforeach

        </div>

      </section>
    @elseif (in_array($p->availability, ['sold', 'rented']))
      <section class="mt-12 border-t border-slate-200 pt-10">
        <h2 class="text-xl font-bold text-slate-900">
          {{ __('detail.other_properties') }}
        </h2>

        <p class="mt-2 text-sm text-slate-500">
          {{ __('detail.no_recommendations') }}
          {{ __('detail.contact_for_other') }}
        </p>
      </section>
    @endif


  </main>

@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function() {

      const photoA = document.getElementById('photo-current');
      const photoB = document.getElementById('photo-next');

      const thumbnails = document.querySelectorAll('[data-thumb]');
      const prev = document.getElementById('prev-photo');
      const next = document.getElementById('next-photo');
      const counter = document.getElementById('photo-counter');

      if (!photoA || thumbnails.length <= 1) return;

      let current = 0;
      let activePhoto = photoA;
      let inactivePhoto = photoB;
      let isAnimating = false;
      let autoSlide;

      const total = thumbnails.length;
      const transitionDuration = 2000;
      const slideInterval = 8000;

      function showPhoto(index) {

        if (isAnimating) return;

        index = (index + total) % total;

        if (index === current) return;

        isAnimating = true;
        current = index;

        const imageUrl = thumbnails[current].dataset.thumb;

        // Siapkan gambar berikutnya
        inactivePhoto.style.transition = 'none';
        inactivePhoto.style.opacity = '0';
        inactivePhoto.src = imageUrl;

        inactivePhoto.onload = function() {

          inactivePhoto.style.transition =
            `opacity ${transitionDuration}ms ease-in-out`;

          activePhoto.style.transition =
            `opacity ${transitionDuration}ms ease-in-out`;

          // Mulai crossfade
          requestAnimationFrame(() => {
            requestAnimationFrame(() => {
              inactivePhoto.style.opacity = '1';
              activePhoto.style.opacity = '0';
            });
          });

          setTimeout(() => {

            // Tukar layer tanpa mengganti src gambar aktif
            const temp = activePhoto;
            activePhoto = inactivePhoto;
            inactivePhoto = temp;

            isAnimating = false;

          }, transitionDuration + 50);
        };

        thumbnails.forEach((item, i) => {
          item.classList.toggle('ring-2', i === current);
          item.classList.toggle('ring-brand', i === current);
        });

        if (counter) {
          counter.textContent = `${current + 1} / ${total}`;
        }
      }

      function startAutoSlide() {
        clearInterval(autoSlide);

        autoSlide = setInterval(() => {
          if (!isAnimating) {
            showPhoto(current + 1);
          }
        }, slideInterval);
      }

      function changePhoto(index) {
        showPhoto(index);
        startAutoSlide();
      }

      thumbnails.forEach((thumbnail, index) => {
        thumbnail.addEventListener('click', () => {
          changePhoto(index);
        });
      });

      prev?.addEventListener('click', () => {
        changePhoto(current - 1);
      });

      next?.addEventListener('click', () => {
        changePhoto(current + 1);
      });

      // Swipe HP
      let startX = 0;

      activePhoto.parentElement.addEventListener('touchstart', e => {
        startX = e.touches[0].clientX;
      }, {
        passive: true
      });

      activePhoto.parentElement.addEventListener('touchend', e => {
        const distance = e.changedTouches[0].clientX - startX;

        if (distance > 50) changePhoto(current - 1);
        if (distance < -50) changePhoto(current + 1);
      }, {
        passive: true
      });

      startAutoSlide();

    });
  </script>
@endpush

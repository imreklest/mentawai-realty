@extends('layouts.app')

@section('content')

  <!-- Hero Section -->
  <section class="bg-linear-to-br from-navy to-[#12408f] text-white">
    <div class="mx-auto max-w-6xl px-4 py-14 sm:py-20">
      <p class="text-sm font-semibold uppercase tracking-widest text-brand">
        Real Estate Agency &amp; Property Consultant
      </p>

      <h1 class="mt-3 max-w-2xl text-3xl font-extrabold leading-tight sm:text-5xl">
        Temukan tanah dan properti impian di Kepulauan Mentawai
      </h1>

      <p class="mt-4 max-w-xl text-white/80">
        Kavling, rumah, lahan, hingga tanah untuk resort.
        Konsultasi gratis dengan tim {{ $settings->site_name }}.
      </p>
    </div>
  </section>

  <!-- Search Filter -->
  <section class="mx-auto -mt-8 max-w-6xl px-4">
    <form method="GET" action="{{ url('/') }}#properti"
      class="grid gap-3 rounded-2xl bg-white p-4 shadow-xl ring-1 ring-slate-100 sm:grid-cols-4">

      <input type="text" name="lokasi" value="{{ request('lokasi') }}" placeholder="Lokasi atau nama properti"
        class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand">

      <select name="harga"
        class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-brand focus:outline-none">
        <option value="">Semua Harga</option>

        @foreach ($ranges as $key => $range)
          <option value="{{ $key }}" {{ $key == request('harga') ? 'selected' : '' }}>
            {{ $range[0] }}
          </option>
        @endforeach
      </select>

      <select name="sertifikat"
        class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-brand focus:outline-none">
        <option value="">Semua sertifikat</option>

        @foreach ($certificates as $certificate)
          <option value="{{ $certificate }}" {{ $certificate == request('sertifikat') ? 'selected' : '' }}>
            {{ $certificate }}
          </option>
        @endforeach
      </select>

      <button type="submit"
        class="rounded-lg bg-brand px-4 py-2.5 text-sm font-bold text-white transition hover:bg-brand-dark">
        Cari Properti
      </button>
    </form>
  </section>

  <!-- Property List -->
  <main id="properti" class="mx-auto max-w-6xl scroll-mt-20 px-4 pt-12">

    <div class="flex items-end justify-between">
      <h2 class="text-2xl font-extrabold">
        Properti Tersedia
      </h2>

      <p class="text-sm text-slate-500">
        {{ $items->count() }} properti
      </p>
    </div>

    @if ($items->isEmpty())
      <div class="mt-6 rounded-2xl border border-dashed border-slate-300 p-10 text-center text-slate-500">
        Belum ada properti yang cocok.

        <a href="{{ url('/') }}" class="font-semibold text-brand">
          Tampilkan semua
        </a>
      </div>
    @else
      <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

        @foreach ($items as $p)
          <a href="{{ route('property.detail', $p->slug) }}"
            class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100 transition hover:-translate-y-1 hover:shadow-lg">

            <div class="aspect-4/3 overflow-hidden bg-slate-100">
              <img src="{{ $p->cover ? asset($p->cover) : asset('assets/placeholder.svg') }}" alt="{{ $p->title }}"
                loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
            </div>

            <div class="p-4">

              <span class="rounded-full bg-brand-light px-2.5 py-1 text-xs font-bold text-brand-dark">
                {{ $p->certificate }}
              </span>

              <h3 class="mt-2 line-clamp-2 font-bold leading-snug">
                {{ $p->title }}
              </h3>

              <p class="mt-1 text-sm text-slate-500">
                {{ $p->location }}
              </p>

              <p class="mt-3 text-lg font-extrabold text-brand">
                {{ 'Rp ' . number_format($p->price, 0, ',', '.') }}
              </p>

              <p class="mt-1 text-xs text-slate-500">
                Tanah {{ number_format($p->land_area, 0, ',', '.') }} m²

                @if ($p->building_area)
                  &middot; Bangunan
                  {{ number_format($p->building_area, 0, ',', '.') }} m²
                @endif
              </p>

            </div>
          </a>
        @endforeach

      </div>
    @endif

  </main>

  <!-- About Section -->

  <section id="tentang" class="mx-auto mt-16 max-w-6xl scroll-mt-20 px-4">
    <div class="rounded-3xl bg-brand-light p-8 sm:p-12">

      <h2 class="text-2xl font-extrabold">
        {{ $aboutTitle }}
      </h2>

      <div class="mt-6 grid gap-6 sm:grid-cols-3">
        @foreach ($aboutFeatures as $feature)
          <div>
            <p class="font-bold text-brand-dark">
              {{ $feature['title'] }}
            </p>

            <p class="mt-1 text-sm text-slate-600">
              {{ $feature['description'] }}
            </p>
          </div>
        @endforeach
      </div>

    </div>
  </section>


@endsection

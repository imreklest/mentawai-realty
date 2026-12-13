<header class="sticky top-0 z-40 border-b border-slate-100 bg-white/95 backdrop-blur">

  <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">

    <a href="{{ route('home') }}" class="flex items-center">
      <img src="{{ asset('assets/logo.png') }}" alt="{{ $settings->site_name }}" class="h-11 w-auto">
    </a>

    <div class="flex items-center gap-5 text-sm font-semibold">

      <a href="{{ route('home') }}#properti" class="hidden hover:text-brand sm:inline">
        Properti
      </a>

      <a href="{{ route('home') }}#tentang" class="hidden hover:text-brand sm:inline">
        Tentang
      </a>

      <a href="" target="_blank" rel="noopener noreferrer"
        class="rounded-full bg-brand px-4 py-2 text-white transition hover:bg-brand-dark">
        Hubungi Kami
      </a>

    </div>

  </nav>

</header>

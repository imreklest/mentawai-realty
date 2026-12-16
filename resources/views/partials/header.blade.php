<header class="sticky top-0 z-40 border-b border-slate-100 bg-white/95 backdrop-blur">

  <nav class="relative mx-auto flex max-w-6xl items-center justify-between gap-2 px-3 py-3 sm:gap-4 sm:px-4">

    {{-- Logo --}}
    <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="flex shrink-0 items-center">
      <img src="{{ asset('assets/logo.png') }}" alt="{{ $settings->site_name }}" class="h-9 w-auto sm:h-11">
    </a>

    {{-- Desktop Navigation --}}
    <div class="hidden items-center gap-5 text-sm font-semibold md:flex">

      <a href="{{ route('home', ['locale' => app()->getLocale()]) }}#properti"
        class="whitespace-nowrap transition hover:text-brand">
        {{ __('home.nav.properties') }}
      </a>

      <a href="{{ route('home', ['locale' => app()->getLocale()]) }}#tentang"
        class="whitespace-nowrap transition hover:text-brand">
        {{ __('home.nav.about') }}
      </a>

    </div>

    {{-- Right Navigation --}}
    <div class="flex shrink-0 items-center gap-1.5 sm:gap-3">

      {{-- Language Toggle --}}
      @php
        $currentLocale = app()->getLocale();
        $segments = request()->segments();

        if (isset($segments[0]) && in_array($segments[0], ['id', 'en'])) {
            $segments[0] = ':locale';
        } else {
            array_unshift($segments, ':locale');
        }

        $localizedPath = implode('/', $segments);
        $query = request()->query();

        $idUrl = url(str_replace(':locale', 'id', $localizedPath));
        $enUrl = url(str_replace(':locale', 'en', $localizedPath));

        if (!empty($query)) {
            $idUrl .= '?' . http_build_query($query);
            $enUrl .= '?' . http_build_query($query);
        }
      @endphp

      <div class="inline-flex shrink-0 items-center rounded-full border border-slate-200 bg-slate-100 p-0.5">

        <a href="{{ $idUrl }}" aria-label="Bahasa Indonesia"
          @if ($currentLocale === 'id') aria-current="page" @endif
          class="flex min-w-8 items-center justify-center rounded-full px-2 py-1.5 text-[10px] font-bold transition-all duration-200 sm:min-w-10 sm:px-3 sm:py-2 sm:text-xs
                    {{ $currentLocale === 'id' ? 'bg-brand text-white shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
          ID
        </a>

        <a href="{{ $enUrl }}" aria-label="English" @if ($currentLocale === 'en') aria-current="page" @endif
          class="flex min-w-8 items-center justify-center rounded-full px-2 py-1.5 text-[10px] font-bold transition-all duration-200 sm:min-w-10 sm:px-3 sm:py-2 sm:text-xs
                    {{ $currentLocale === 'en' ? 'bg-brand text-white shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
          EN
        </a>

      </div>

      {{-- Contact Button --}}
      <a href="https://wa.me/628xxxxxxxxxx" target="_blank" rel="noopener noreferrer"
        class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-full bg-brand
                    px-2.5 py-2 text-[10px] font-semibold text-white
                    transition hover:bg-brand-dark
                    min-[390px]:px-3 min-[390px]:text-xs
                    sm:px-4 sm:py-2 sm:text-sm
                    md:px-5 md:py-2.5">

        <span class="sm:hidden">Kontak</span>
        <span class="hidden sm:inline">Hubungi Kami</span>

      </a>

      {{-- Hamburger Button --}}
      <button type="button" id="hamburger-button" aria-label="Buka menu navigasi" aria-expanded="false"
        aria-controls="mobile-menu"
        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-slate-700 transition hover:bg-slate-50 md:hidden">

        <svg id="hamburger-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
          stroke="currentColor" stroke-width="2">

          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />

        </svg>

      </button>

    </div>

    {{-- Mobile Dropdown Menu --}}
    <div id="mobile-menu"
      class="absolute left-0 right-0 top-full hidden border-b border-slate-100 bg-white px-4 py-5 shadow-lg md:hidden">

      <div class="flex flex-col gap-4 text-sm font-semibold">

        <a href="{{ route('home', ['locale' => app()->getLocale()]) }}#properti"
          class="mobile-menu-link transition hover:text-brand">
          {{ __('home.nav.properties') }}
        </a>

        <a href="{{ route('home', ['locale' => app()->getLocale()]) }}#tentang"
          class="mobile-menu-link transition hover:text-brand">
          {{ __('home.nav.about') }}
        </a>

      </div>

    </div>

  </nav>

</header>

<script>
  document.addEventListener('DOMContentLoaded', function() {

    const button = document.getElementById('hamburger-button');
    const menu = document.getElementById('mobile-menu');
    const icon = document.getElementById('hamburger-icon');
    const menuLinks = document.querySelectorAll('.mobile-menu-link');

    if (!button || !menu || !icon) return;

    function closeMenu() {
      menu.classList.add('hidden');
      button.setAttribute('aria-expanded', 'false');
      button.setAttribute('aria-label', 'Buka menu navigasi');

      icon.innerHTML =
        '<path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />';
    }

    button.addEventListener('click', function() {

      const isOpen = !menu.classList.contains('hidden');

      if (isOpen) {
        closeMenu();
      } else {
        menu.classList.remove('hidden');
        button.setAttribute('aria-expanded', 'true');
        button.setAttribute('aria-label', 'Tutup menu navigasi');

        icon.innerHTML =
          '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />';
      }

    });

    menuLinks.forEach(function(link) {
      link.addEventListener('click', closeMenu);
    });

    // Tutup menu ketika layar berubah ke desktop
    window.addEventListener('resize', function() {
      if (window.innerWidth >= 768) {
        closeMenu();
      }
    });

  });
</script>

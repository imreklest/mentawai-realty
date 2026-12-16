<header class="bg-navy text-white">
  <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">

    {{-- Logo / Nama website --}}
    <a href="{{ route('admin.dashboard') }}" class="font-extrabold">
      {{ $settings->site_name ?? 'Mentawai Realty' }}
      <span class="text-brand">Admin</span>
    </a>

    {{-- Navigation --}}
    <nav class="flex flex-wrap items-center gap-1 text-sm font-semibold">

      <a href="{{ route('admin.dashboard') }}"
        class="rounded-lg px-3 py-1.5 {{ request()->routeIs('admin.dashboard') ? 'bg-white/15' : 'hover:bg-white/10' }}">
        Dashboard
      </a>

      <a href="{{ route('admin.properties.index') }}"
        class="rounded-lg px-3 py-1.5 {{ request()->routeIs('admin.properties.*') ? 'bg-white/15' : 'hover:bg-white/10' }}">
        Properti
      </a>

      <a href="{{ route('admin.settings.index') }}"
        class="rounded-lg px-3 py-1.5 {{ request()->routeIs('admin.settings.*') ? 'bg-white/15' : 'hover:bg-white/10' }}">
        Pengaturan
      </a>

      <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" target="_blank"
        class="rounded-lg px-3 py-1.5 hover:bg-white/10">
        Lihat situs
      </a>

      <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit" class="rounded-lg px-3 py-1.5 text-brand hover:bg-white/10">
          Keluar
        </button>
      </form>

    </nav>
  </div>
</header>

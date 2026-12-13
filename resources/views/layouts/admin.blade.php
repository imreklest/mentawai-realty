<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">

  <title>
    @yield('title', 'Admin') - Admin {{ $settings->site_name ?? 'Mentawai Realty' }}
  </title>

  <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}?v=2">

  {{-- Google Fonts --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans text-navy">

  @include('partials.admin.header')

  <main class="mx-auto max-w-6xl px-4 py-8">

    {{-- Flash Message --}}
    @if (session('success'))
      <div class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">
        {{ session('success') }}
      </div>
    @endif

    @if (session('error'))
      <div class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ session('error') }}
      </div>
    @endif

    @yield('content')

  </main>

  @stack('scripts')

</body>

</html>

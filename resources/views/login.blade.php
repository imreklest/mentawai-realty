<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">

  <title>Masuk Admin - {{ $settings->site_name ?? 'Mentawai Realty' }}</title>

  <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-50 px-4 font-sans text-navy">

  <form method="POST" action="{{ route('login.process') }}"
    class="w-full max-w-sm rounded-2xl bg-white p-8 shadow-xl ring-1 ring-slate-100">

    @csrf

    <img src="{{ asset('assets/logo.png') }}" alt="Mentawai Realty" class="mx-auto h-14">

    <h1 class="mt-4 text-center text-lg font-extrabold">
      Masuk Admin
    </h1>

    @if (session('error'))
      <div class="mt-4 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700">
        {{ session('error') }}
      </div>
    @endif

    @if (session('success'))
      <div class="mt-4 rounded-lg bg-green-50 px-3 py-2 text-sm text-green-700">
        {{ session('success') }}
      </div>
    @endif

    <label class="mt-5 block text-sm font-semibold">
      Username

      <input type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username"
        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand">
    </label>

    <label class="mt-4 block text-sm font-semibold">
      Password

      <input type="password" name="password" required autocomplete="current-password"
        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand">
    </label>

    <button type="submit" class="mt-6 w-full rounded-lg bg-brand py-2.5 font-bold text-white hover:bg-brand-dark">
      Masuk
    </button>

  </form>

</body>

</html>

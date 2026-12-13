<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>@yield('title', 'Mentawai Realty' . ' - Real Estate Agency & Property Consultant')</title>

  <meta name="description" content="@yield('meta_description', 'Jual beli tanah, kavling, rumah, dan properti di Kepulauan Mentawai.')">

  <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-white font-sans text-navy antialiased">

  <!-- Header -->
  @include('partials.header')

  <!-- Main Content -->
  @yield('content')

  <!-- Footer -->
  @include('partials.footer')

  <!-- Additional Scripts -->
  @stack('scripts')

</body>

</html>

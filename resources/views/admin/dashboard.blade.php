@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

  <h1 class="text-2xl font-extrabold">Dashboard</h1>

  {{-- Statistik --}}
  <div class="mt-5 grid grid-cols-2 gap-4 lg:grid-cols-4">

    @foreach ([['label' => 'Properti tayang', 'value' => $published, 'subtitle' => $draft . ' draft'], ['label' => 'Total tayangan', 'value' => number_format($views, 0, ',', '.'), 'subtitle' => 'halaman detail'], ['label' => 'Klik WhatsApp', 'value' => number_format($clicks, 0, ',', '.'), 'subtitle' => 'semua properti'], ['label' => 'Rasio klik', 'value' => $clickRate, 'subtitle' => 'klik WA / tayangan']] as $stat)
      <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
          {{ $stat['label'] }}
        </p>

        <p class="mt-1 text-3xl font-extrabold text-brand">
          {{ $stat['value'] }}
        </p>

        <p class="text-xs text-slate-400">
          {{ $stat['subtitle'] }}
        </p>
      </div>
    @endforeach

  </div>

  {{-- Ranking dan aktivitas --}}
  <div class="mt-8 grid gap-6 lg:grid-cols-3">

    {{-- Ranking properti --}}
    <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100 lg:col-span-2">

      <h2 class="px-5 pt-5 font-extrabold">
        Peringkat properti: tayangan vs klik WhatsApp
      </h2>

      <div class="mt-3 max-h-400px overflow-auto">
        <table class="w-full text-left text-sm">
          <thead class="sticky top-0 z-10 bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
              <th class="px-5 py-2">#</th>
              <th class="px-2 py-2">Properti</th>
              <th class="px-2 py-2 text-right">Views</th>
              <th class="px-2 py-2 text-right">Klik WA</th>
              <th class="px-5 py-2 text-right">Rasio</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-slate-100">
            @forelse ($rank as $i => $r)
              <tr>
                <td class="px-5 py-2.5 text-slate-400">
                  {{ $i + 1 }}
                </td>

                <td class="px-2 py-2.5 font-semibold">
                  {{ $r->title }}

                  @if ($r->status === 'draft')
                    <span class="ml-1 rounded bg-slate-100 px-1.5 py-0.5 text-xs font-medium text-slate-500">
                      draft
                    </span>
                  @endif
                </td>

                <td class="px-2 py-2.5 text-right">
                  {{ number_format($r->views_count, 0, ',', '.') }}
                </td>

                <td class="px-2 py-2.5 text-right font-bold text-brand">
                  {{ number_format($r->wa_clicks_count, 0, ',', '.') }}
                </td>

                <td class="px-5 py-2.5 text-right text-slate-500">
                  {{ $r->views_count ? round(($r->wa_clicks_count / $r->views_count) * 100, 1) . '%' : '-' }}
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-5 py-6 text-center text-slate-400">
                  Belum ada data.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

    </section>

    {{-- Klik WhatsApp terbaru --}}
    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">

      <h2 class="font-extrabold">
        Klik WhatsApp terbaru
      </h2>

      <ul class="mt-3 space-y-3 text-sm">

        @forelse ($recent as $r)
          <li>
            <p class="font-semibold">
              {{ $r->title ?? 'Umum (tanpa properti)' }}
            </p>

            <p class="text-xs text-slate-400">
              {{ \Carbon\Carbon::parse($r->created_at)->format('d M Y H:i') }}
            </p>
          </li>

        @empty

          <li class="text-slate-400">
            Belum ada klik.
          </li>
        @endforelse

      </ul>

    </section>

  </div>

@endsection

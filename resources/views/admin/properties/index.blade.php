@extends('layouts.admin')

@section('title', 'Properti')

@section('content')

  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-extrabold">Properti</h1>

    <a href="{{ route('admin.properties.create') }}"
      class="rounded-lg bg-brand px-4 py-2 text-sm font-bold text-white hover:bg-brand-dark">
      + Tambah
    </a>
  </div>

  <div class="mt-5 overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">

    <table class="w-full text-left text-sm">

      <thead class="bg-slate-50 text-xs uppercase text-slate-500">
        <tr>
          <th class="px-4 py-3">Properti</th>
          <th class="px-2 py-3">Harga</th>
          <th class="px-2 py-3">Status</th>
          <th class="px-2 py-3 text-right">Views</th>
          <th class="px-2 py-3 text-right">Klik WA</th>
          <th class="px-2 py-3 text-right">Modify By</th>
          <th class="px-2 py-3 text-right">Tgl Update</th>
          <th class="px-4 py-3 text-right">Aksi</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-slate-100">

        @forelse ($properties as $property)
          <tr>
            {{-- Properti --}}
            <td class="px-4 py-3">
              <div class="flex items-center gap-3">

                @if ($property->cover)
                  <img src="{{ asset($property->cover) }}" alt="{{ $property->title }}"
                    class="h-12 w-16 rounded-lg object-cover">
                @else
                  <div class="flex h-12 w-16 items-center justify-center rounded-lg bg-slate-100 text-xs text-slate-400">
                    No Image
                  </div>
                @endif

                <div>
                  <p class="font-semibold">
                    {{ $property->title }}
                  </p>

                  <p class="text-xs text-slate-500">
                    {{ $property->location }}
                  </p>
                </div>

              </div>
            </td>

            {{-- Harga --}}
            <td class="whitespace-nowrap px-2 py-3">
              Rp {{ number_format($property->price, 0, ',', '.') }}
            </td>

            {{-- Status --}}
            <td class="px-2 py-3">

              <form action="{{ route('admin.properties.toggle', $property->id) }}" method="POST">

                @csrf

                <button type="submit"
                  class="whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold
                                {{ $property->status === 'published' ? 'bg-brand-light text-brand-dark' : 'bg-slate-100 text-slate-500' }}">

                  {{ $property->status === 'published' ? 'Tayang · Turunkan' : 'Draft · Naikkan' }}

                </button>

              </form>

            </td>

            {{-- Views --}}
            <td class="px-2 py-3 text-right">
              {{ number_format($property->views_count, 0, ',', '.') }}
            </td>

            {{-- Klik WhatsApp --}}
            <td class="px-2 py-3 text-right font-bold text-brand">
              {{ number_format($property->wa_clicks_count, 0, ',', '.') }}
            </td>

            <td class="px-2 py-3 text-right font-bold text-brand">
              {{ $property->admin_name }}
            </td>

            <td class="px-2 py-3 text-right font-bold text-brand">
              {{ $property->updated_at }}
            </td>

            {{-- Aksi --}}
            <td class="whitespace-nowrap px-4 py-3 text-right">

              <a href="{{ route('admin.properties.edit', $property->id) }}"
                class="font-semibold text-brand hover:underline">
                Edit
              </a>

              <form action="{{ route('admin.properties.destroy', $property->id) }}" method="POST" class="ml-3 inline"
                onsubmit="return confirm('Hapus properti ini beserta semua fotonya?')">

                @csrf
                @method('DELETE')

                <button type="submit" class="font-semibold text-red-600 hover:underline">
                  Hapus
                </button>

              </form>

            </td>
          </tr>

        @empty

          <tr>
            <td colspan="6" class="px-4 py-8 text-center text-slate-400">
              Belum ada properti.
            </td>
          </tr>
        @endforelse

      </tbody>

    </table>

  </div>

  {{-- Pagination --}}
  <div class="mt-5">
    {{ $properties->links() }}
  </div>

@endsection

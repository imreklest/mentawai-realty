@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')

  @php
    $inputClass =
        'mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-brand focus:ring-2 focus:ring-brand/10';

    $labelClass = 'block text-sm font-semibold text-slate-700';

    $cardClass = 'rounded-2xl border border-slate-200 bg-white shadow-sm';
  @endphp

  <div class="mx-auto max-w-5xl space-y-7">

    {{-- HEADER HALAMAN --}}
    <div>
      <div class="flex items-center gap-2 text-sm text-slate-400">
        <span>Dashboard</span>
        <icon name="chevron-right" size="xs" />
        <span class="text-brand font-medium">Pengaturan</span>
      </div>

      <div class="mt-3">
        <h1 class="text-2xl font-extrabold tracking-tight text-navy">
          Pengaturan Website
        </h1>

        <p class="mt-1 text-sm text-slate-500">
          Kelola informasi, filter pencarian, dan konten yang ditampilkan pada website.
        </p>
        <p class="mt-1 text-sm text-slate-500">Perubahan oleh: {{ $settings->admin_name }} <span
            class="text-slate-700">Tanggal: {{ $settings->updated_at }}
          </span></p>
      </div>
    </div>


    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
      <div class="rounded-xl border border-red-200 bg-red-50 p-4">
        <div class="flex gap-3">
          <icon name="alert-circle" color="danger" size="lg" />

          <div>
            <p class="font-bold text-red-700">
              Terdapat kesalahan pada pengisian form
            </p>

            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-600">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    @endif

    {{-- FORM PENGATURAN WEBSITE --}}
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
      @csrf

      {{-- INFORMASI WEBSITE --}}
      <section class="{{ $cardClass }} overflow-hidden">

        <div class="border-b border-slate-100 px-6 py-5">
          <div class="flex items-center gap-3">
            <div class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                <path d="M2 12h20" />
              </svg>
            </div>

            <div>
              <h2 class="font-bold text-navy">
                Informasi Website
              </h2>
              <p class="mt-0.5 text-xs text-slate-500">
                Identitas dan informasi kontak bisnis.
              </p>
            </div>
          </div>
        </div>

        <div class="grid gap-5 p-6">

          <div>
            <label class="{{ $labelClass }}">
              Nama Usaha
            </label>

            <input type="text" name="site_name" value="{{ old('site_name', $settings->site_name) }}" required
              placeholder="Nama usaha" class="{{ $inputClass }}">

            <p class="mt-1.5 text-xs text-slate-400">
              Nama ini digunakan pada judul dan informasi website.
            </p>
          </div>

          <div>
            <label class="{{ $labelClass }}">
              Nomor WhatsApp Admin
            </label>

            <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}"
              required placeholder="6281234567890" class="{{ $inputClass }}">

            <p class="mt-1.5 text-xs text-slate-400">
              Boleh diawali 0, 8, atau 62. Sistem akan mengubahnya ke format 62xxxxxxxxxx.
            </p>
          </div>

          <div>
            <label class="{{ $labelClass }}">
              Template Pesan WhatsApp
            </label>

            <textarea name="wa_message_template" rows="4" required placeholder="Masukkan format pesan WhatsApp..."
              class="{{ $inputClass }}">{{ old('wa_message_template', $settings->wa_message_template) }}</textarea>

            <div class="mt-2 rounded-xl bg-slate-50 p-3">
              <p class="text-xs font-semibold text-slate-600">
                Placeholder yang tersedia
              </p>

              <div class="mt-2 flex flex-wrap gap-2">
                @foreach (['{nama}', '{judul}', '{lokasi}', '{link}'] as $placeholder)
                  <span class="rounded-md bg-white px-2.5 py-1 text-xs font-medium text-brand ring-1 ring-slate-200">
                    {{ $placeholder }}
                  </span>
                @endforeach
              </div>
            </div>
          </div>

        </div>
      </section>

      {{-- FILTER RENTANG HARGA --}}
      <section class="{{ $cardClass }} overflow-hidden">

        <div class="border-b border-slate-100 px-6 py-5">
          <div class="flex items-center gap-3">
            <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.59 13.41 11 3.83V3H4v7h.83l9.58 9.59a2 2 0 0 0 2.83 0l3.35-3.35a2 2 0 0 0 0-2.83Z" />
                <circle cx="7.5" cy="7.5" r=".5" />
              </svg>
            </div>

            <div>
              <h2 class="font-bold text-navy">
                Rentang Harga Properti
              </h2>
              <p class="mt-0.5 text-xs text-slate-500">
                Atur pilihan harga pada filter pencarian halaman utama.
              </p>
            </div>
          </div>
        </div>

        <div class="p-6">

          <div id="price-range-container" class="space-y-4">
            @foreach ($priceRanges as $index => $range)
              <div class="price-range-item rounded-xl border border-slate-200 bg-slate-50/60 p-4">

                <div class="mb-4 flex items-center justify-between">
                  <span class="flex items-center gap-2 text-sm font-bold text-slate-700">
                    <span
                      class="price-range-number flex size-7 items-center justify-center rounded-lg bg-white text-xs font-bold text-brand ring-1 ring-slate-200">
                      {{ $index + 1 }}
                    </span>
                    Rentang Harga
                  </span>

                  <button type="button"
                    class="remove-price-range inline-flex items-center gap-1 rounded-lg px-3 py-2 text-xs font-semibold text-red-500 transition hover:bg-red-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                      stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M3 6h18" />
                      <path d="M8 6V4h8v2" />
                      <path d="m19 6-1 14H6L5 6" />
                      <path d="M10 11v5" />
                      <path d="M14 11v5" />
                    </svg>
                    Hapus
                  </button>
                </div>

                <div class="grid gap-4 md:grid-cols-3">

                  <div>
                    <label class="{{ $labelClass }}">
                      Label Indonesia
                    </label>

                    <input type="text" name="price_ranges[{{ $index }}][label]"
                      value="{{ old("price_ranges.$index.label", $range['label']) }}" required
                      placeholder="Contoh: Di bawah Rp500 juta" class="{{ $inputClass }}">
                  </div>

                  <div>
                    <label class="{{ $labelClass }}">
                      Label English
                    </label>

                    <input type="text" name="price_ranges[{{ $index }}][label_en]"
                      value="{{ old("price_ranges.$index.label_en", $range['label_en']) }}" required
                      placeholder="Example: Under IDR 500 million" class="{{ $inputClass }}">
                  </div>

                  <div>
                    <label class="{{ $labelClass }}">
                      Harga Minimum
                    </label>

                    <div class="relative">
                      <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-slate-400">
                        Rp
                      </span>

                      <input type="number" name="price_ranges[{{ $index }}][min]"
                        value="{{ old("price_ranges.$index.min", $range['min']) }}" min="0" required
                        class="{{ $inputClass }} pl-11">
                    </div>
                  </div>

                  <div>
                    <label class="{{ $labelClass }}">
                      Harga Maksimum
                    </label>

                    <div class="relative">
                      <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-slate-400">
                        Rp
                      </span>

                      <input type="number" name="price_ranges[{{ $index }}][max]"
                        value="{{ old("price_ranges.$index.max", $range['max']) }}" min="0"
                        placeholder="Tidak terbatas" class="{{ $inputClass }} pl-11">
                    </div>
                  </div>

                </div>

                <p class="mt-3 text-xs text-slate-400">
                  Kosongkan harga maksimum jika tidak memiliki batas atas.
                </p>

              </div>
            @endforeach
          </div>

          <button type="button" id="add-price-range"
            class="mt-5 inline-flex items-center gap-2 rounded-xl border border-dashed border-brand/50 bg-brand-light/40 px-4 py-3 text-sm font-semibold text-brand-dark transition hover:bg-brand-light">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 5v14" />
              <path d="M5 12h14" />
            </svg>
            Tambah Rentang Harga
          </button>

        </div>
      </section>

      {{-- FILTER SERTIFIKAT --}}
      <section class="{{ $cardClass }} overflow-hidden">

        <div class="border-b border-slate-100 px-6 py-5">
          <div class="flex items-center gap-3">
            <div class="flex size-11 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <path d="M14 2v6h6" />
                <path d="m9 15 2 2 4-4" />
              </svg>
            </div>

            <div>
              <h2 class="font-bold text-navy">
                Pilihan Sertifikat
              </h2>
              <p class="mt-0.5 text-xs text-slate-500">
                Kelola jenis sertifikat yang tersedia pada filter pencarian.
              </p>
            </div>
          </div>
        </div>

        <div class="p-6">

          <div id="certificate-container" class="grid gap-3 sm:grid-cols-2">
            @foreach ($certificates as $index => $certificate)
              <div
                class="certificate-item flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50/60 p-2">

                <div
                  class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-white text-violet-600 ring-1 ring-slate-200">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <path d="M14 2v6h6" />
                    <path d="m9 15 2 2 4-4" />
                  </svg>
                </div>

                <input type="text" name="certificates[]" value="{{ old("certificates.$index", $certificate) }}"
                  required placeholder="Contoh: SHM"
                  class="min-w-0 flex-1 border-0 bg-transparent px-1 py-2 text-sm font-medium text-slate-700 outline-none focus:ring-0">

                <button type="button"
                  class="remove-certificate flex size-9 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-500"
                  title="Hapus sertifikat">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18" />
                    <path d="M8 6V4h8v2" />
                    <path d="m19 6-1 14H6L5 6" />
                    <path d="M10 11v5" />
                    <path d="M14 11v5" />
                  </svg>
                </button>

              </div>
            @endforeach
          </div>

          <button type="button" id="add-certificate"
            class="mt-5 inline-flex items-center gap-2 rounded-xl border border-dashed border-brand/50 bg-brand-light/40 px-4 py-3 text-sm font-semibold text-brand-dark transition hover:bg-brand-light">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 5v14" />
              <path d="M5 12h14" />
            </svg>
            Tambah Sertifikat
          </button>

        </div>
      </section>

      {{-- TENTANG KAMI --}}
      <section class="{{ $cardClass }} overflow-hidden">

        <div class="border-b border-slate-100 px-6 py-5">
          <div class="flex items-center gap-3">
            <div class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="10" cy="7" r="4" />
                <path d="M20 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
              </svg>
            </div>

            <div>
              <h2 class="font-bold text-navy">
                Mengapa Memilih Kami?
              </h2>
              <p class="mt-0.5 text-xs text-slate-500">
                Kelola informasi keunggulan yang ditampilkan pada halaman utama.
              </p>
            </div>
          </div>
        </div>

        <div class="p-6">

          <div class="mb-6">
            <label class="{{ $labelClass }}">
              Judul Indonesia
            </label>

            <input type="text" name="about_title" value="{{ old('about_title', $aboutTitle) }}" required
              maxlength="150" placeholder="Contoh: Mengapa Mentawai Realty?" class="{{ $inputClass }}">
          </div>

          <div class="mb-6">
            <label class="{{ $labelClass }}">
              Judul English
            </label>

            <input type="text" name="about_title_en" value="{{ old('about_title_en', $aboutTitleEn) }}" required
              maxlength="150" placeholder="Example: Why Choose Mentawai Realty?" class="{{ $inputClass }}">
          </div>

          {{-- INDONESIA --}}
          <div id="about-feature-container" class="space-y-4">
            @foreach ($aboutFeatures as $index => $feature)
              <div class="about-feature-item rounded-xl border border-slate-200 bg-slate-50/60 p-4">

                <div class="mb-4 flex items-center justify-between">
                  <span class="flex items-center gap-2 text-sm font-bold text-slate-700">
                    <span
                      class="about-feature-number flex size-7 items-center justify-center rounded-lg bg-white text-xs font-bold text-amber-600 ring-1 ring-slate-200">
                      {{ $index + 1 }}
                    </span>
                    Keunggulan
                  </span>

                  <button type="button"
                    class="remove-about-feature inline-flex items-center gap-1 rounded-lg px-3 py-2 text-xs font-semibold text-red-500 transition hover:bg-red-50">
                    Hapus
                  </button>
                </div>

                <div class="space-y-4">
                  <div>
                    <label class="{{ $labelClass }}">Judul Keunggulan</label>
                    <input type="text" name="about_features[{{ $index }}][title]"
                      value="{{ old("about_features.$index.title", $feature['title']) }}" required maxlength="100"
                      placeholder="Contoh: Properti terverifikasi" class="{{ $inputClass }}">
                  </div>

                  <div>
                    <label class="{{ $labelClass }}">Deskripsi</label>
                    <textarea name="about_features[{{ $index }}][description]" rows="3" required maxlength="500"
                      placeholder="Jelaskan keunggulan tersebut..." class="{{ $inputClass }}">{{ old("about_features.$index.description", $feature['description']) }}</textarea>
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          {{-- ENGLISH --}}
          <div id="about-feature-en-container" class="space-y-4">
            @foreach ($aboutFeaturesEn as $index => $feature)
              <div class="about-feature-item-en rounded-xl border border-slate-200 bg-slate-50/60 p-4">

                <div class="mb-4 flex items-center justify-between">
                  <span class="text-sm font-bold text-slate-700">
                    Advantage {{ $index + 1 }}
                  </span>

                  <button type="button"
                    class="remove-about-feature-en rounded-lg px-3 py-2 text-xs font-semibold text-red-500 hover:bg-red-50">
                    Hapus
                  </button>
                </div>

                <div class="space-y-4">
                  <div>
                    <label class="{{ $labelClass }}">Advantage Title (English)</label>
                    <input type="text" name="about_features_en[{{ $index }}][title]"
                      value="{{ old("about_features_en.$index.title", $feature['title']) }}" required maxlength="100"
                      placeholder="Example: Verified Properties" class="{{ $inputClass }}">
                  </div>

                  <div>
                    <label class="{{ $labelClass }}">Description (English)</label>
                    <textarea name="about_features_en[{{ $index }}][description]" rows="3" required maxlength="500"
                      placeholder="Describe this advantage..." class="{{ $inputClass }}">{{ old("about_features_en.$index.description", $feature['description']) }}</textarea>
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          <button type="button" id="add-about-feature"
            class="mt-5 inline-flex items-center gap-2 rounded-xl border border-dashed border-brand/50 bg-brand-light/40 px-4 py-3 text-sm font-semibold text-brand-dark transition hover:bg-brand-light">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 5v14" />
              <path d="M5 12h14" />
            </svg>
            Tambah Keunggulan
          </button>

        </div>
      </section>

      {{-- TOMBOL SIMPAN --}}
      <div
        class="sticky bottom-4 z-20 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white/95 p-4 shadow-lg backdrop-blur sm:flex-row sm:items-center sm:justify-between">
        <div>
          <p class="text-sm font-bold text-navy">
            Simpan perubahan pengaturan
          </p>
          <p class="mt-0.5 text-xs text-slate-500">
            Perubahan akan diterapkan pada website.
          </p>
        </div>

        <button type="submit"
          class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand px-7 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-brand-dark">
          <icon name="save" size="sm" />
          Simpan Pengaturan
        </button>
      </div>

    </form>

    {{-- GANTI PASSWORD ADMIN --}}
    <section class="{{ $cardClass }} overflow-hidden">

      <div class="border-b border-slate-100 px-6 py-5">
        <div class="flex items-center gap-3">
          <div class="flex size-11 items-center justify-center rounded-xl bg-red-50 text-red-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="11" width="18" height="11" rx="2" />
              <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            </svg>
          </div>

          <div>
            <h2 class="font-bold text-navy">
              Keamanan Akun
            </h2>
            <p class="mt-0.5 text-xs text-slate-500">
              Ubah password untuk menjaga keamanan akun administrator.
            </p>
          </div>
        </div>
      </div>

      <form action="{{ route('admin.settings.password') }}" method="POST" class="grid gap-5 p-6">
        @csrf

        <div>
          <label class="{{ $labelClass }}">
            Password Saat Ini
          </label>

          <input type="password" name="current_password" required autocomplete="current-password"
            placeholder="Masukkan password saat ini" class="{{ $inputClass }}">
        </div>

        <div>
          <label class="{{ $labelClass }}">
            Password Baru
          </label>

          <input type="password" name="new_password" required minlength="8" autocomplete="new-password"
            placeholder="Minimal 8 karakter" class="{{ $inputClass }}">
        </div>

        <div>
          <label class="{{ $labelClass }}">
            Konfirmasi Password Baru
          </label>

          <input type="password" name="confirm_password" required minlength="8" autocomplete="new-password"
            placeholder="Ulangi password baru" class="{{ $inputClass }}">
        </div>

        <div>
          <button type="submit"
            class="inline-flex items-center gap-2 rounded-xl bg-navy px-6 py-3 text-sm font-bold text-white transition hover:bg-navy/90">
            <icon name="lock" size="sm" />
            Ganti Password
          </button>
        </div>
      </form>

    </section>

  </div>

@endsection


@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function() {

      const deleteIcon = `
        <svg xmlns="http://www.w3.org/2000/svg"
            class="w-4 h-4"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M3 6h18"/>
            <path d="M8 6V4h8v2"/>
            <path d="m19 6-1 14H6L5 6"/>
            <path d="M10 11v5"/>
            <path d="M14 11v5"/>
        </svg>
    `;

      const fileIcon = `
        <svg xmlns="http://www.w3.org/2000/svg"
            class="w-4 h-4"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <path d="M14 2v6h6"/>
            <path d="m9 15 2 2 4-4"/>
        </svg>
    `;

      const inputClass =
        'mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-brand focus:ring-2 focus:ring-brand/10';

      const labelClass = 'block text-sm font-semibold text-slate-700';


      // =====================================================
      // PRICE RANGE
      // =====================================================

      const priceContainer = document.getElementById('price-range-container');
      const addPriceButton = document.getElementById('add-price-range');

      if (priceContainer && addPriceButton) {

        function updatePriceNumbers() {

          priceContainer.querySelectorAll('.price-range-item').forEach((item, index) => {

            const number = item.querySelector('.price-range-number');

            if (number) {
              number.textContent = index + 1;
            }

            item.querySelectorAll('input[name]').forEach((field) => {

              field.name = field.name.replace(
                /^price_ranges\[\d+\]/,
                `price_ranges[${index}]`
              );

            });

          });

        }

        addPriceButton.addEventListener('click', function() {

          const priceIndex = priceContainer.querySelectorAll('.price-range-item').length;

          const item = document.createElement('div');

          item.className = 'price-range-item rounded-xl border border-slate-200 bg-slate-50/60 p-4';

          item.innerHTML = `
                <div class="mb-4 flex items-center justify-between">

                    <span class="flex items-center gap-2 text-sm font-bold text-slate-700">

                        <span class="price-range-number flex size-7 items-center justify-center rounded-lg bg-white text-xs font-bold text-brand ring-1 ring-slate-200">
                            ${priceIndex + 1}
                        </span>

                        Rentang Harga

                    </span>

                    <button type="button"
                        class="remove-price-range inline-flex items-center gap-1 rounded-lg px-3 py-2 text-xs font-semibold text-red-500 transition hover:bg-red-50">

                        ${deleteIcon}

                        Hapus
                    </button>

                </div>

                <div class="grid gap-4 md:grid-cols-4">

                    <div>
                        <label class="${labelClass}">
                            Label Indonesia
                        </label>

                        <input type="text"
                            name="price_ranges[${priceIndex}][label]"
                            required
                            placeholder="Contoh: Di bawah Rp500 juta"
                            class="${inputClass}">
                    </div>

                    <div>
                        <label class="${labelClass}">
                            Label English
                        </label>

                        <input type="text"
                            name="price_ranges[${priceIndex}][label_en]"
                            required
                            placeholder="Example: Under IDR 500 million"
                            class="${inputClass}">
                    </div>

                    <div>
                        <label class="${labelClass}">
                            Harga Minimum
                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-slate-400">
                                Rp
                            </span>

                            <input type="number"
                                name="price_ranges[${priceIndex}][min]"
                                min="0"
                                value="0"
                                required
                                class="${inputClass} pl-11">

                        </div>
                    </div>

                    <div>
                        <label class="${labelClass}">
                            Harga Maksimum
                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-slate-400">
                                Rp
                            </span>

                            <input type="number"
                                name="price_ranges[${priceIndex}][max]"
                                min="0"
                                placeholder="Tidak terbatas"
                                class="${inputClass} pl-11">

                        </div>
                    </div>

                </div>

                <p class="mt-3 text-xs text-slate-400">
                    Kosongkan harga maksimum jika tidak memiliki batas atas.
                </p>
            `;

          priceContainer.appendChild(item);

          updatePriceNumbers();

        });

        priceContainer.addEventListener('click', function(event) {

          const button = event.target.closest('.remove-price-range');

          if (!button) return;

          button.closest('.price-range-item').remove();

          updatePriceNumbers();

        });

        updatePriceNumbers();

      }


      const certificateContainer = document.getElementById('certificate-container');
      const addCertificateButton = document.getElementById('add-certificate');

      if (certificateContainer && addCertificateButton) {

        addCertificateButton.addEventListener('click', function() {

          const item = document.createElement('div');

          item.className =
            'certificate-item flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50/60 p-2';

          item.innerHTML = `

                <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-white text-violet-600 ring-1 ring-slate-200">
                    ${fileIcon}
                </div>

                <input type="text"
                    name="certificates[]"
                    required
                    placeholder="Contoh: SHM"
                    class="min-w-0 flex-1 border-0 bg-transparent px-1 py-2 text-sm font-medium text-slate-700 outline-none focus:ring-0">

                <button type="button"
                    class="remove-certificate flex size-9 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-500"
                    title="Hapus sertifikat">

                    ${deleteIcon}

                </button>

            `;

          certificateContainer.appendChild(item);

        });

        certificateContainer.addEventListener('click', function(event) {

          const button = event.target.closest('.remove-certificate');

          if (!button) return;

          button.closest('.certificate-item').remove();

        });

      }

      const featureContainer = document.getElementById('about-feature-container');
      const featureEnContainer = document.getElementById('about-feature-en-container');
      const addFeatureButton = document.getElementById('add-about-feature');

      if (featureContainer && featureEnContainer && addFeatureButton) {

        function updateFeatureNumbers() {

          const idItems = featureContainer.querySelectorAll('.about-feature-item');
          const enItems = featureEnContainer.querySelectorAll('.about-feature-item-en');

          idItems.forEach((item, index) => {

            item.dataset.featureIndex = index;

            const number = item.querySelector('.about-feature-number');

            if (number) {
              number.textContent = index + 1;
            }

            item.querySelectorAll('input[name], textarea[name]').forEach((field) => {

              field.name = field.name.replace(
                /^about_features\[\d+\]/,
                `about_features[${index}]`
              );

            });

          });

          enItems.forEach((item, index) => {

            item.dataset.featureIndex = index;

            const number = item.querySelector('.about-feature-number-en');

            if (number) {
              number.textContent = `Advantage ${index + 1}`;
            }

            item.querySelectorAll('input[name], textarea[name]').forEach((field) => {

              field.name = field.name.replace(
                /^about_features_en\[\d+\]/,
                `about_features_en[${index}]`
              );

            });

          });

        }


        // Tambah keunggulan kedua bahasa sekaligus
        addFeatureButton.addEventListener('click', function() {

          const featureIndex = featureContainer.querySelectorAll('.about-feature-item').length;

          // Indonesia
          const item = document.createElement('div');

          item.className = 'about-feature-item rounded-xl border border-slate-200 bg-slate-50/60 p-4';
          item.dataset.featureIndex = featureIndex;

          item.innerHTML = `

                <div class="mb-4 flex items-center justify-between">

                    <span class="flex items-center gap-2 text-sm font-bold text-slate-700">

                        <span class="about-feature-number flex size-7 items-center justify-center rounded-lg bg-white text-xs font-bold text-amber-600 ring-1 ring-slate-200">
                            ${featureIndex + 1}
                        </span>

                        Keunggulan

                    </span>

                    <button type="button"
                        class="remove-about-feature inline-flex items-center gap-1 rounded-lg px-3 py-2 text-xs font-semibold text-red-500 transition hover:bg-red-50">

                        ${deleteIcon}

                        Hapus

                    </button>

                </div>

                <div class="space-y-4">

                    <div>
                        <label class="${labelClass}">
                            Judul Keunggulan
                        </label>

                        <input type="text"
                            name="about_features[${featureIndex}][title]"
                            required
                            maxlength="100"
                            placeholder="Contoh: Properti terverifikasi"
                            class="${inputClass}">
                    </div>

                    <div>
                        <label class="${labelClass}">
                            Deskripsi
                        </label>

                        <textarea
                            name="about_features[${featureIndex}][description]"
                            rows="3"
                            required
                            maxlength="500"
                            placeholder="Jelaskan keunggulan tersebut..."
                            class="${inputClass}"></textarea>
                    </div>

                </div>

            `;


          // English
          const itemEn = document.createElement('div');

          itemEn.className = 'about-feature-item-en rounded-xl border border-slate-200 bg-slate-50/60 p-4';
          itemEn.dataset.featureIndex = featureIndex;

          itemEn.innerHTML = `

                <div class="mb-4 flex items-center justify-between">

                    <span class="about-feature-number-en text-sm font-bold text-slate-700">
                        Advantage ${featureIndex + 1}
                    </span>

                    <button type="button"
                        class="remove-about-feature-en inline-flex items-center gap-1 rounded-lg px-3 py-2 text-xs font-semibold text-red-500 transition hover:bg-red-50">

                        ${deleteIcon}

                        Remove

                    </button>

                </div>

                <div class="space-y-4">

                    <div>
                        <label class="${labelClass}">
                            Advantage Title (English)
                        </label>

                        <input type="text"
                            name="about_features_en[${featureIndex}][title]"
                            required
                            maxlength="100"
                            placeholder="Example: Verified Properties"
                            class="${inputClass}">
                    </div>

                    <div>
                        <label class="${labelClass}">
                            Description (English)
                        </label>

                        <textarea
                            name="about_features_en[${featureIndex}][description]"
                            rows="3"
                            required
                            maxlength="500"
                            placeholder="Describe this advantage..."
                            class="${inputClass}"></textarea>
                    </div>

                </div>

            `;


          featureContainer.appendChild(item);
          featureEnContainer.appendChild(itemEn);

          updateFeatureNumbers();

        });


        // Hapus keunggulan Indonesia beserta pasangan English
        featureContainer.addEventListener('click', function(event) {

          const button = event.target.closest('.remove-about-feature');

          if (!button) return;

          const item = button.closest('.about-feature-item');
          const index = Array.from(featureContainer.children).indexOf(item);

          item.remove();

          const pairedItem = featureEnContainer.querySelector(
            `.about-feature-item-en[data-feature-index="${index}"]`
          );

          if (pairedItem) {
            pairedItem.remove();
          }

          updateFeatureNumbers();

        });


        // Hapus keunggulan English beserta pasangan Indonesia
        featureEnContainer.addEventListener('click', function(event) {

          const button = event.target.closest('.remove-about-feature-en');

          if (!button) return;

          const item = button.closest('.about-feature-item-en');
          const index = Array.from(featureEnContainer.children).indexOf(item);

          item.remove();

          const pairedItem = featureContainer.querySelector(
            `.about-feature-item[data-feature-index="${index}"]`
          );

          if (pairedItem) {
            pairedItem.remove();
          }

          updateFeatureNumbers();

        });


        // Inisialisasi
        updateFeatureNumbers();

      }

    });
  </script>
@endpush

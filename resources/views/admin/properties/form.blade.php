@extends('layouts.admin')

@section('title', data_get($property, 'id') ? 'Edit Properti' : 'Tambah Properti')

@section('content')

  @php
    $isEdit = data_get($property, 'id') !== null;

    $inputClass =
        'mt-1 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand';
  @endphp

  <h1 class="text-2xl font-extrabold">
    {{ $isEdit ? 'Edit Properti' : 'Tambah Properti' }}
  </h1>

  {{-- Validation errors --}}
  @if ($errors->any())
    <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
      <ul class="list-inside list-disc">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ $isEdit ? route('admin.properties.update', $property->id) : route('admin.properties.store') }}"
    method="POST" enctype="multipart/form-data"
    class="mt-5 grid gap-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100 sm:grid-cols-2">

    @csrf

    @if ($isEdit)
      @method('PUT')
    @endif

    {{-- Judul --}}
    <label class="text-sm font-semibold sm:col-span-2">
      Judul

      <input type="text" name="title" value="{{ old('title', data_get($property, 'title')) }}" required
        class="{{ $inputClass }}">
    </label>

    {{-- Harga --}}
    <label class="text-sm font-semibold">
      Harga (Rp)

      <input type="text" name="price" inputmode="numeric" value="{{ old('price', data_get($property, 'price')) }}"
        required placeholder="mis. 350000000" class="{{ $inputClass }}">
    </label>

    {{-- Lokasi --}}
    <label class="text-sm font-semibold">
      Lokasi

      <input type="text" name="location" value="{{ old('location', data_get($property, 'location')) }}" required
        placeholder="Desa/Kecamatan, Pulau" class="{{ $inputClass }}">
    </label>

    {{-- Luas tanah --}}
    <label class="text-sm font-semibold">
      Luas tanah (m²)

      <input type="number" min="1" name="land_area"
        value="{{ old('land_area', data_get($property, 'land_area')) }}" required class="{{ $inputClass }}">
    </label>

    {{-- Luas bangunan --}}
    <label class="text-sm font-semibold">
      Luas bangunan (m²)
      <span class="font-normal text-slate-400">opsional</span>

      <input type="number" min="0" name="building_area"
        value="{{ old('building_area', data_get($property, 'building_area')) }}" class="{{ $inputClass }}">
    </label>

    {{-- Sertifikat --}}
    <label class="text-sm font-semibold">
      Sertifikat

      <select name="certificate" class="{{ $inputClass }}">

        @foreach ($certificates as $certificate)
          <option value="{{ $certificate }}" @selected(old('certificate', data_get($property, 'certificate')) === $certificate)>

            {{ $certificate }}

          </option>
        @endforeach

      </select>
    </label>

    {{-- Status --}}
    <label class="text-sm font-semibold">
      Status

      <select name="status" class="{{ $inputClass }}">

        <option value="draft" @selected(old('status', data_get($property, 'status')) === 'draft')>
          Draft (disembunyikan)
        </option>

        <option value="published" @selected(old('status', data_get($property, 'status')) === 'published')>
          Published (tayang)
        </option>

      </select>
    </label>


    {{-- KETERSEDIAAN PROPERTI --}}
    <label class="text-sm font-semibold">
      Ketersediaan Properti

      <select name="availability" required class="{{ $inputClass }}">

        <option value="available"
          {{ old('availability', data_get($property, 'availability', 'available')) === 'available' ? 'selected' : '' }}>
          Tersedia
        </option>

        <option value="sold"
          {{ old('availability', data_get($property, 'availability')) === 'sold' ? 'selected' : '' }}>
          Terjual
        </option>

        <option value="rented"
          {{ old('availability', data_get($property, 'availability')) === 'rented' ? 'selected' : '' }}>
          Disewa
        </option>

      </select>

      <p class="mt-1 text-xs font-normal text-slate-500">
        Pilih kondisi terkini dari properti ini.
      </p>
    </label>


    {{-- Deskripsi --}}
    <label class="text-sm font-semibold sm:col-span-2">
      Deskripsi

      <textarea name="description" rows="6" class="{{ $inputClass }}">{{ old('description', data_get($property, 'description')) }}</textarea>
    </label>

    {{-- Foto lama --}}
    @if ($images->isNotEmpty())
      <div class="space-y-3">
        <h3 class="text-sm font-bold">
          Gambar Saat Ini ({{ $images->count() }}/6)
        </h3>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
          @foreach ($images as $image)
            <div class="overflow-hidden rounded-xl border border-slate-200">
              <div class="aspect-4/3 overflow-hidden bg-slate-100">
                <img src="{{ asset($image->image_path) }}" class="h-full w-full object-cover" alt="Foto properti">
              </div>

              <label class="flex cursor-pointer items-center gap-2 p-3 text-xs">
                <input type="checkbox" name="delete_images[]" value="{{ $image->id }}"
                  class="rounded border-slate-300 text-red-600">

                <span class="text-red-600">
                  Hapus gambar ini
                </span>
              </label>
            </div>
          @endforeach
        </div>
      </div>

      <div id="image-preview" class="grid grid-cols-2 gap-4 sm:grid-cols-3"></div>
    @endif


    {{-- Upload foto baru --}}
    <div class="space-y-3">
      <label class="block text-sm font-bold">
        Foto Properti Baru
      </label>

      <label for="images"
        class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 p-8 text-center transition hover:border-brand hover:bg-brand-light">
        <svg class="mb-3 h-10 w-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M4 16.5V19a2 2 0 002 2h12a2 2 0 002-2v-2.5M12 3v12m-4-4l4 4 4-4" />
        </svg>

        <span class="font-semibold text-slate-700">
          Klik untuk memilih banyak gambar
        </span>

        <span class="mt-1 text-xs text-slate-500">
          JPG, PNG, WebP (Maksimal 6 gambar, 5 MB per gambar)
        </span>
      </label>

      <input type="file" name="images[]" id="images" accept="image/jpeg,image/png,image/webp" multiple
        class="hidden">

      <div id="image-preview" class="grid grid-cols-2 gap-3 sm:grid-cols-3"></div>

      <p id="image-count" class="text-xs text-slate-500">
        Belum ada gambar dipilih.
      </p>

      @error('images')
        <p class="text-sm text-red-500">{{ $message }}</p>
      @enderror

      @error('images.*')
        <p class="text-sm text-red-500">{{ $message }}</p>
      @enderror
    </div>

    {{-- Tombol --}}
    <div class="flex gap-3 sm:col-span-2">

      <button type="submit" class="rounded-lg bg-brand px-6 py-2.5 font-bold text-white hover:bg-brand-dark">

        Simpan

      </button>

      <a href="{{ route('admin.properties.index') }}"
        class="rounded-lg px-6 py-2.5 font-semibold text-slate-500 hover:bg-slate-100">

        Batal

      </a>

    </div>

  </form>


@endsection

@push('scripts')
  <script>
    const imageInput = document.getElementById('images');
    const preview = document.getElementById('image-preview');
    const imageCount = document.getElementById('image-count');

    let selectedFiles = [];

    imageInput.addEventListener('change', function() {
      const newFiles = Array.from(this.files);

      newFiles.forEach(file => {
        if (!file.type.match(/^image\/(jpeg|png|webp)$/)) {
          alert(`${file.name} bukan format gambar yang didukung.`);
          return;
        }

        if (file.size > 5 * 1024 * 1024) {
          alert(`${file.name} melebihi batas 5 MB.`);
          return;
        }

        if (selectedFiles.length >= 6) {
          alert('Maksimal hanya 6 gambar.');
          return;
        }

        selectedFiles.push(file);
      });

      updatePreview();
      syncInput();
    });

    function syncInput() {
      const dataTransfer = new DataTransfer();

      selectedFiles.forEach(file => {
        dataTransfer.items.add(file);
      });

      imageInput.files = dataTransfer.files;
    }

    function updatePreview() {
      preview.innerHTML = '';

      selectedFiles.forEach((file, index) => {
        const wrapper = document.createElement('div');
        wrapper.className = 'relative overflow-hidden rounded-xl border border-slate-200';

        const img = document.createElement('img');
        img.className = 'aspect-[4/3] w-full object-cover';

        const reader = new FileReader();

        reader.onload = event => {
          img.src = event.target.result;
        };

        reader.readAsDataURL(file);

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.textContent = '×';
        removeButton.className =
          'absolute right-2 top-2 flex h-7 w-7 items-center justify-center rounded-full bg-red-600 text-lg font-bold text-white shadow';

        removeButton.addEventListener('click', () => {
          selectedFiles.splice(index, 1);
          updatePreview();
          syncInput();
        });

        const filename = document.createElement('p');
        filename.className = 'truncate px-2 py-2 text-xs text-slate-600';
        filename.textContent = file.name;

        wrapper.appendChild(img);
        wrapper.appendChild(removeButton);
        wrapper.appendChild(filename);

        preview.appendChild(wrapper);
      });

      imageCount.textContent =
        `${selectedFiles.length} dari 6 gambar dipilih`;
    }
  </script>
@endpush

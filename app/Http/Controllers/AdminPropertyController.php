<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminPropertyController extends Controller
{
    private const CERTIFICATES = [
        'SHM',
        'SHGB',
        'HGB',
        'AJB',
        'Girik',
    ];

    /**
     * Menampilkan daftar properti.
     */
    public function index()
    {
        $properties = DB::table('properties as p')
            ->join('admins as a', 'p.updated_by', '=', 'a.id')
            ->select(
                'p.*',
                'username as admin_name'
            )
            ->selectSub(function ($query) {
                $query->from('property_images')
                    ->select('image_path')
                    ->whereColumn('property_id', 'p.id')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->limit(1);
            }, 'cover')
            ->orderByDesc('p.created_at')
            ->paginate(15);

        return view('admin.properties.index', compact('properties'));
    }

    /**
     * Form tambah properti.
     */
    public function create()
    {
        $property = [
            'title' => '',
            'price' => '',
            'location' => '',
            'land_area' => '',
            'building_area' => '',
            'certificate' => 'SHM',
            'description' => '',
            'status' => 'draft',
        ];

        $images = collect();
        $certificates = self::CERTIFICATES;

        return view('admin.properties.form', compact(
            'property',
            'images',
            'certificates'
        ));
    }

    /**
     * Simpan properti baru.
     */
    public function store(Request $request)
    {
        $data = $this->validateProperty($request);

        $this->validateImageLimit($request);

        $data['slug'] = $this->uniqueSlug($data['title']);

        unset($data['images']);

        $id = DB::table('properties')->insertGetId([
            ...$data,
            'updated_by' => session('admin_id'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $errors = $this->saveUploads($request, $id);

        if ($errors) {
            return redirect()
                ->route('admin.properties.edit', $id)
                ->with('error', 'Properti tersimpan, tetapi ada foto bermasalah: ' . implode(' ', $errors));
        }

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Properti berhasil ditambahkan.');
    }

    /**
     * Form edit properti.
     */
    public function edit(int $id)
    {
        $property = DB::table('properties')
            ->where('id', $id)
            ->first();

        if (!$property) {
            abort(404);
        }

        $images = DB::table('property_images')
            ->where('property_id', $id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $certificates = self::CERTIFICATES;

        return view('admin.properties.form', compact(
            'property',
            'images',
            'certificates'
        ));
    }

    /**
     * Update properti.
     */
    public function update(Request $request, int $id)
    {
        $property = DB::table('properties')
            ->where('id', $id)
            ->first();

        if (!$property) {
            abort(404);
        }

        // Validasi data properti
        $data = $this->validateProperty($request);

        // Validasi maksimal 6 gambar
        $this->validateImageLimit($request, $id);

        // Ambil ID gambar yang ingin dihapus
        $deleteIds = $request->input('delete_images', []);

        // Hapus field upload dan checkbox dari data properti
        unset($data['images'], $data['delete_images']);

        // Update slug jika judul berubah
        if ($data['title'] !== $property->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $id);
        }

        $data['updated_at'] = now();
        $data['updated_by'] = session('admin_id');

        // Update data properti
        DB::table('properties')
            ->where('id', $id)
            ->update($data);

        // Hapus gambar yang dipilih
        if (!empty($deleteIds)) {
            $imagesToDelete = DB::table('property_images')
                ->where('property_id', $id)
                ->whereIn('id', $deleteIds)
                ->get();

            foreach ($imagesToDelete as $image) {
                // Hapus file fisik
                $this->deleteImageFile($image->image_path);

                // Hapus data gambar dari database
                DB::table('property_images')
                    ->where('id', $image->id)
                    ->where('property_id', $id)
                    ->delete();
            }
        }

        // Simpan gambar baru jika ada
        $this->saveUploads($request, $id);

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Properti berhasil diperbarui.');
    }

    /**
     * Toggle status published / draft.
     */
    public function toggle(int $id)
    {
        $property = DB::table('properties')
            ->where('id', $id)
            ->first();

        if (!$property) {
            return back()->with('error', 'Properti tidak ditemukan.');
        }

        $newStatus = $property->status === 'published'
            ? 'draft'
            : 'published';

        DB::table('properties')
            ->where('id', $id)
            ->update([
                'status' => $newStatus,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Status properti berhasil diperbarui.');
    }

    /**
     * Hapus properti dan seluruh fotonya.
     */
    public function destroy(int $id)
    {
        $property = DB::table('properties')
            ->where('id', $id)
            ->first();

        if (!$property) {
            return back()->with('error', 'Properti tidak ditemukan.');
        }

        $images = DB::table('property_images')
            ->where('property_id', $id)
            ->get();

        DB::transaction(function () use ($id) {
            DB::table('property_images')
                ->where('property_id', $id)
                ->delete();

            DB::table('properties')
                ->where('id', $id)
                ->delete();
        });

        // File dihapus setelah transaksi database berhasil.
        foreach ($images as $image) {
            $this->deleteImageFile($image->image_path);
        }

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Properti berhasil dihapus.');
    }

    /**
     * Validasi input properti.
     */
    private function validateProperty(Request $request): array
    {
        $request->merge([
            'price' => preg_replace('/\D+/', '', (string) $request->input('price')),
        ]);

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:1'],
            'location' => ['required', 'string', 'max:255'],
            'land_area' => ['required', 'integer', 'min:1'],
            'building_area' => ['nullable', 'integer', 'min:0'],
            'certificate' => ['required', Rule::in(self::CERTIFICATES)],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['draft', 'published'])],

            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer'],
            'availability' => 'required|in:available,sold,rented',
        ]);
    }

    /**
     * Upload beberapa foto.
     */
    private function saveUploads(Request $request, int $propertyId): void
    {
        if (!$request->hasFile('images')) {
            return;
        }

        $lastSortOrder = DB::table('property_images')
            ->where('property_id', $propertyId)
            ->max('sort_order') ?? 0;

        foreach ($request->file('images') as $index => $file) {
            $filename = Str::random(40) . '.' . $file->extension();

            $file->move(public_path('uploads'), $filename);

            DB::table('property_images')->insert([
                'property_id' => $propertyId,
                'image_path' => 'uploads/' . $filename,
                'sort_order' => $lastSortOrder + $index + 1,
            ]);
        }
    }

    /**
     * Hapus file foto dengan validasi lokasi.
     */
    private function deleteImageFile(string $imagePath): void
    {
        $fullPath = public_path($imagePath);
        $uploadDirectory = realpath(public_path('uploads'));

        if (!$uploadDirectory || !is_file($fullPath)) {
            return;
        }

        $realFilePath = realpath($fullPath);

        if (
            $realFilePath &&
            str_starts_with(
                $realFilePath,
                $uploadDirectory . DIRECTORY_SEPARATOR
            )
        ) {
            unlink($realFilePath);
        }
    }

    /**
     * Membuat slug unik.
     */
    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);

        if ($baseSlug === '') {
            $baseSlug = 'properti';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            DB::table('properties')
            ->where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }

    private function validateImageLimit(Request $request, ?int $propertyId = null): void
    {
        // Jumlah gambar baru yang diupload
        $newImages = count($request->file('images', []));

        // Saat Create, belum ada gambar lama
        $existingImages = 0;

        if ($propertyId !== null) {
            // Hitung gambar yang sudah tersimpan
            $existingImages = DB::table('property_images')
                ->where('property_id', $propertyId)
                ->count();

            // Gambar lama yang dipilih untuk dihapus
            $deleteIds = $request->input('delete_images', []);

            if (!empty($deleteIds)) {
                $deleteCount = DB::table('property_images')
                    ->where('property_id', $propertyId)
                    ->whereIn('id', $deleteIds)
                    ->count();

                $existingImages -= $deleteCount;
            }
        }

        $totalImages = $existingImages + $newImages;

        if ($totalImages > 6) {
            throw ValidationException::withMessages([
                'images' => 'Maksimal hanya 6 gambar untuk setiap properti. Gambar lama yang tidak digunakan bisa dihapus terlebih dahulu.',
            ]);
        }
    }
}

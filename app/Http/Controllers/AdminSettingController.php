<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = DB::table('settings as s')
            ->leftJoin('admins as a', 's.updated_by', '=', 'a.id')
            ->where('s.id', 1)
            ->select(
                's.*',
                'a.username as admin_name'
            )
            ->first();

        $priceRanges = json_decode(
            $settings->price_ranges ?? '[]',
            true
        ) ?: [];

        $certificates = json_decode(
            $settings->certificates ?? '[]',
            true
        ) ?: [];

        // Default rentang harga
        if (empty($priceRanges)) {
            $priceRanges = [
                [
                    'label' => 'Di bawah Rp500 juta',
                    'label_en' => 'Under IDR 500 million',
                    'min' => 0,
                    'max' => 500000000,
                ],
                [
                    'label' => 'Rp500 juta - Rp1 miliar',
                    'label_en' => 'IDR 500 million - IDR 1 billion',
                    'min' => 500000000,
                    'max' => 1000000000,
                ],
                [
                    'label' => 'Rp1 - 2 miliar',
                    'label_en' => 'IDR 1 - 2 billion',
                    'min' => 1000000000,
                    'max' => 2000000000,
                ],
                [
                    'label' => 'Di atas Rp2 miliar',
                    'label_en' => 'Above IDR 2 billion',
                    'min' => 2000000000,
                    'max' => null,
                ],
            ];
        } else {
            // Kompatibel dengan format JSON lama dan baru
            $priceRanges = collect($priceRanges)
                ->map(function ($range) {
                    if (isset($range['label'])) {
                        return [
                            'label' => $range['label'] ?? '',
                            'label_en' => $range['label_en'] ?? '',
                            'min' => $range['min'] ?? 0,
                            'max' => $range['max'] ?? null,
                        ];
                    }

                    return [
                        'label' => $range[0] ?? '',
                        'label_en' => $range[3] ?? '',
                        'min' => $range[1] ?? 0,
                        'max' => $range[2] ?? null,
                    ];
                })
                ->values()
                ->all();
        }

        // Default sertifikat
        if (empty($certificates)) {
            $certificates = ['SHM', 'SHGB', 'HGB', 'AJB', 'Girik'];
        }

        // Default About Indonesia
        $defaultAboutTitle = 'Mengapa Mentawai Realty?';

        $defaultAboutFeatures = [
            [
                'title' => 'Properti terverifikasi',
                'description' => 'Setiap listing kami cek kelengkapan dokumen dan jenis sertifikatnya.',
            ],
            [
                'title' => 'Konsultasi langsung',
                'description' => 'Tanya harga, lokasi, dan proses jual beli lewat WhatsApp kapan saja.',
            ],
            [
                'title' => 'Paham wilayah Mentawai',
                'description' => 'Kami membantu menemukan lahan yang sesuai tujuan: hunian, usaha, atau investasi.',
            ],
        ];

        // Default About English
        $defaultAboutTitleEn = 'Why Choose Mentawai Realty?';

        $defaultAboutFeaturesEn = [
            [
                'title' => 'Verified Properties',
                'description' => 'We check the completeness of documents and property certificates for every listing.',
            ],
            [
                'title' => 'Direct Consultation',
                'description' => 'Ask us about prices, locations, and the buying and selling process through WhatsApp.',
            ],
            [
                'title' => 'Local Mentawai Expertise',
                'description' => 'We help you find land that suits your needs, whether for residential, business, or investment purposes.',
            ],
        ];

        $aboutTitle = $settings->about_title ?: $defaultAboutTitle;

        $aboutTitleEn = $settings->about_title_en ?: $defaultAboutTitleEn;

        $aboutFeatures = json_decode(
            $settings->about_features ?? '[]',
            true
        ) ?: $defaultAboutFeatures;

        $aboutFeaturesEn = json_decode(
            $settings->about_features_en ?? '[]',
            true
        ) ?: $defaultAboutFeaturesEn;

        return view('admin.settings.index', compact(
            'settings',
            'priceRanges',
            'certificates',
            'aboutTitle',
            'aboutTitleEn',
            'aboutFeatures',
            'aboutFeaturesEn'
        ));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:100',
            'whatsapp_number' => 'required|string|max:20',
            'wa_message_template' => 'required|string',

            'price_ranges' => 'nullable|array',
            'price_ranges.*.label' => 'required|string|max:100',
            'price_ranges.*.label_en' => 'required|string|max:100',
            'price_ranges.*.min' => 'required|integer|min:0',
            'price_ranges.*.max' => 'nullable|integer|min:0',

            'certificates' => 'nullable|array',
            'certificates.*' => 'required|string|max:50',

            'about_title' => 'required|string|max:150',
            'about_title_en' => 'required|string|max:150',

            'about_features' => 'nullable|array',
            'about_features.*.title' => 'required|string|max:100',
            'about_features.*.description' => 'required|string|max:500',

            'about_features_en' => 'nullable|array',
            'about_features_en.*.title' => 'required|string|max:100',
            'about_features_en.*.description' => 'required|string|max:500',
        ], [
            'price_ranges.*.label.required' => 'Nama rentang harga Indonesia wajib diisi.',
            'price_ranges.*.label_en.required' => 'Nama rentang harga English wajib diisi.',
            'price_ranges.*.min.required' => 'Harga minimum wajib diisi.',
            'price_ranges.*.min.integer' => 'Harga minimum harus berupa angka.',
            'price_ranges.*.max.integer' => 'Harga maksimum harus berupa angka.',
            'certificates.*.required' => 'Nama sertifikat tidak boleh kosong.',
            'about_title_en.required' => 'Judul About dalam bahasa Inggris wajib diisi.',
        ]);

        // Validasi harga maksimum tidak boleh lebih kecil dari minimum
        foreach ($request->input('price_ranges', []) as $index => $range) {
            $min = (int) ($range['min'] ?? 0);
            $max = $range['max'] ?? null;

            if ($max !== null && $max !== '' && (int) $max < $min) {
                return back()
                    ->withErrors([
                        "price_ranges.$index.max" =>
                        'Harga maksimum tidak boleh lebih kecil dari harga minimum.',
                    ])
                    ->withInput();
            }
        }

        // Simpan rentang harga Indonesia dan English
        $priceRanges = [];
        $usedKeys = [];

        foreach ($request->input('price_ranges', []) as $range) {
            $label = trim($range['label']);
            $labelEn = trim($range['label_en']);

            $key = Str::slug($label);

            if ($key === '') {
                $key = 'rentang-harga';
            }

            $baseKey = $key;
            $counter = 1;

            while (in_array($key, $usedKeys, true)) {
                $key = $baseKey . '-' . $counter++;
            }

            $usedKeys[] = $key;

            // Index 0-2 tetap kompatibel dengan format sebelumnya
            $priceRanges[$key] = [
                $label,
                (int) $range['min'],
                ($range['max'] ?? '') === ''
                    ? null
                    : (int) $range['max'],
                $labelEn,
            ];
        }

        // Bersihkan dan hilangkan sertifikat duplikat
        $certificates = collect($request->input('certificates', []))
            ->map(fn($certificate) => trim($certificate))
            ->filter()
            ->unique(fn($certificate) => mb_strtolower($certificate))
            ->values()
            ->all();

        // Normalisasi nomor WhatsApp ke format 62
        $whatsapp = preg_replace(
            '/\D/',
            '',
            $validated['whatsapp_number']
        );

        if (str_starts_with($whatsapp, '0')) {
            $whatsapp = '62' . substr($whatsapp, 1);
        } elseif (!str_starts_with($whatsapp, '62')) {
            $whatsapp = '62' . $whatsapp;
        }

        // Simpan fitur About Indonesia
        $aboutFeatures = collect($request->input('about_features', []))
            ->map(function ($feature) {
                return [
                    'title' => trim($feature['title']),
                    'description' => trim($feature['description']),
                ];
            })
            ->values()
            ->all();

        // Simpan fitur About English
        $aboutFeaturesEn = collect($request->input('about_features_en', []))
            ->map(function ($feature) {
                return [
                    'title' => trim($feature['title']),
                    'description' => trim($feature['description']),
                ];
            })
            ->values()
            ->all();

        $adminId = session('admin_id');

        DB::table('settings')->updateOrInsert(
            ['id' => 1],
            [
                'site_name' => $validated['site_name'],
                'whatsapp_number' => $whatsapp,
                'wa_message_template' => $validated['wa_message_template'],

                'price_ranges' => json_encode(
                    $priceRanges,
                    JSON_UNESCAPED_UNICODE
                ),

                'certificates' => json_encode(
                    $certificates,
                    JSON_UNESCAPED_UNICODE
                ),

                'about_title' => $validated['about_title'],
                'about_title_en' => $validated['about_title_en'],

                'about_features' => json_encode(
                    $aboutFeatures,
                    JSON_UNESCAPED_UNICODE
                ),

                'about_features_en' => json_encode(
                    $aboutFeaturesEn,
                    JSON_UNESCAPED_UNICODE
                ),

                'updated_by' => $adminId,
                'updated_at' => now(),
            ]
        );

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }

    /**
     * Mengganti password admin.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8'],
            'confirm_password' => ['required', 'same:new_password'],
        ], [
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'confirm_password.same' => 'Konfirmasi password tidak cocok.',
        ]);

        $adminId = session('admin_id');

        $admin = DB::table('admins')
            ->where('id', $adminId)
            ->first();

        if (!$admin) {
            return redirect()
                ->route('login')
                ->with('error', 'Data admin tidak ditemukan.');
        }

        // Verifikasi password saat ini.
        if (!Hash::check($request->current_password, $admin->password_hash)) {
            return back()
                ->with('error', 'Password saat ini salah.');
        }

        // Simpan password baru.
        DB::table('admins')
            ->where('id', $adminId)
            ->update([
                'password_hash' => Hash::make($request->new_password),
            ]);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Password berhasil diganti.');
    }
}

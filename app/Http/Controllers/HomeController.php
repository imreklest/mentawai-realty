<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $settings = DB::table('settings')->first();

        $defaultRanges = [
            'di-bawah-500' => [
                'Di bawah Rp500 juta',
                0,
                500000000,
                'Under IDR 500 million',
            ],
            '500-1m' => [
                'Rp500 juta - Rp1 miliar',
                500000000,
                1000000000,
                'IDR 500 million - 1 billion',
            ],
            '1-2m' => [
                'Rp1 - 2 miliar',
                1000000000,
                2000000000,
                'IDR 1 - 2 billion',
            ],
            'di-atas-2m' => [
                'Di atas Rp2 miliar',
                2000000000,
                null,
                'Above IDR 2 billion',
            ],
        ];

        // Default sertifikat
        $defaultCertificates = [
            'SHM',
            'SHGB',
            'HGB',
            'AJB',
            'Girik',
        ];

        $ranges = json_decode($settings->price_ranges ?? '[]', true) ?: $defaultRanges;

        $certificates = json_decode($settings->certificates ?? '[]', true) ?: $defaultCertificates;


        $q = trim($request->input('lokasi', ''));
        $cert = $request->input('sertifikat', '');
        $range = $request->input('harga', '');

        if (!isset($ranges[$range])) {
            $range = '';
        }

        if (!in_array($cert, $certificates, true)) {
            $cert = '';
        }

        $query = DB::table('properties as p')
            ->select('p.*')
            ->selectSub(function ($sub) {
                $sub->from('property_images')
                    ->select('image_path')
                    ->whereColumn('property_id', 'p.id')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->limit(1);
            }, 'cover')
            ->where('p.status', 'published');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('p.location', 'LIKE', "%{$q}%")
                    ->orWhere('p.title', 'LIKE', "%{$q}%");
            });
        }

        if ($cert !== '') {
            $query->where('p.certificate', $cert);
        }

        if ($range !== '') {
            [, $min, $max] = $ranges[$range];

            if ($min !== null) {
                $query->where('p.price', '>=', $min);
            }

            if ($max !== null) {
                $query->where('p.price', '<', $max);
            }
        }

        $items = $query
            ->orderByDesc('p.created_at')
            ->limit(60)
            ->get();



        $message = 'Halo ' . $settings->site_name . ', saya ingin bertanya tentang properti yang tersedia.';

        $waUrl = 'https://wa.me/' . $settings->whatsapp_number
            . '?text=' . urlencode($message);

        $locale = app()->getLocale();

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

        $defaultAboutFeaturesEn = [
            [
                'title' => 'Verified Properties',
                'description' => 'Every listing is checked for document completeness and certificate type.',
            ],
            [
                'title' => 'Direct Consultation',
                'description' => 'Ask about prices, locations, and buying or selling processes directly via WhatsApp.',
            ],
            [
                'title' => 'Local Area Expertise',
                'description' => 'We help you find land that suits your goals, whether residential, commercial, or investment.',
            ],
        ];

        if ($locale === 'en') {

            $aboutTitle = $settings->about_title_en
                ?: 'Why Choose ' . ($settings->site_name ?? 'Mentawai Realty') . '?';

            $aboutFeatures = json_decode(
                $settings->about_features_en ?? '[]',
                true
            ) ?: $defaultAboutFeaturesEn;
        } else {

            $aboutTitle = $settings->about_title
                ?: 'Mengapa ' . ($settings->site_name ?? 'Mentawai Realty') . '?';

            $aboutFeatures = json_decode(
                $settings->about_features ?? '[]',
                true
            ) ?: $defaultAboutFeatures;
        }

        return view('home', compact(
            'ranges',
            'certificates',
            'items',
            'settings',
            'q',
            'cert',
            'range',
            'waUrl',
            'aboutTitle',
            'aboutFeatures'
        ));
    }


    public function show(Request $request, string $locale, string $slug)
    {
        // Ambil properti yang dipublikasikan
        $p = DB::table('properties')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->first();

        if (!$p) {
            abort(404);
        }

        // Hitung views satu kali per session untuk setiap properti
        $viewedKey = 'viewed_properties.' . $p->id;

        if (!$request->session()->has($viewedKey)) {
            $request->session()->put($viewedKey, now()->timestamp);

            DB::table('properties')
                ->where('id', $p->id)
                ->increment('views_count');

            DB::table('analytics_logs')->insert([
                'property_id' => $p->id,
                'event_type' => 'view_detail',
                'session_id' => substr(
                    hash('sha256', $request->session()->getId()),
                    0,
                    32
                ),
            ]);
        }

        // Simpan properti terakhir yang dilihat
        $request->session()->put('last_property', (int) $p->id);

        // Ambil seluruh foto properti
        $images = DB::table('property_images')
            ->where('property_id', $p->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('image_path');

        // Ambil pengaturan website
        $settings = DB::table('settings')
            ->select(
                'site_name',
                'whatsapp_number',
                'wa_message_template',
                'email'
            )
            ->first();

        // Informasi halaman
        $siteName = $settings->site_name ?? 'Mentawai Realty';

        $pageTitle = $p->title . ' - ' . $siteName;

        $plain = trim(preg_replace('/\s+/', ' ', (string) $p->description));
        $metaDesc = mb_substr($plain, 0, 155);

        // URL WhatsApp
        $variables = [
            '{nama}'   => $siteName,
            '{judul}'  => $p->title,
            '{lokasi}' => $p->location,
            '{link}'   => route('property.detail', [
                'locale' => $locale,
                'slug' => $p->slug,
            ]),
        ];

        $messageTemplate = $settings->wa_message_template
            ?? 'Halo {nama}, saya ingin bertanya tentang properti {judul} di {lokasi}.';

        $message = str_replace(
            array_keys($variables),
            array_values($variables),
            $messageTemplate
        );

        $waUrl = 'https://wa.me/' . ($settings->whatsapp_number ?? '')
            . '?text=' . urlencode($message);

        // Rekomendasi properti
        $recommendations = collect();

        if (in_array($p->availability, ['sold', 'rented'], true)) {
            $recommendations = DB::table('properties as p')
                ->select('p.*')
                ->selectSub(function ($query) {
                    $query->from('property_images as pi')
                        ->select('pi.image_path')
                        ->whereColumn('pi.property_id', 'p.id')
                        ->orderBy('pi.sort_order')
                        ->orderBy('pi.id')
                        ->limit(1);
                }, 'image_path')
                ->where('p.availability', 'available')
                ->where('p.status', 'published')
                ->where('p.location', $p->location)
                ->where('p.id', '<>', $p->id)
                ->orderByDesc('p.created_at')
                ->limit(4)
                ->get();
        }

        return view('detail', compact(
            'p',
            'images',
            'settings',
            'pageTitle',
            'metaDesc',
            'waUrl',
            'recommendations',
            'locale'
        ));
    }

    public function clickWhatsApp(Request $request, $id)
    {
        $property = DB::table('properties')
            ->where('id', $id)
            ->first();

        if (!$property) {
            abort(404);
        }

        $settings = DB::table('settings')->first();

        $message = str_replace(
            ['{nama}', '{judul}', '{lokasi}', '{link}'],
            [
                'Admin',
                $property->title,
                $property->location,
                url('/detail/' . $property->slug)
            ],
            $settings->wa_message_template ?? 'Halo, saya tertarik dengan properti ini.'
        );

        $waUrl = 'https://wa.me/' . ($settings->whatsapp_number ?? '')
            . '?text=' . urlencode($message);

        $sessionId = substr(
            hash('sha256', $request->session()->getId()),
            0,
            32
        );
        $alreadyClicked = DB::table('analytics_logs')
            ->where('property_id', $property->id)
            ->where('event_type', 'click_wa')
            ->where('session_id', $sessionId)
            ->exists();

        if (!$alreadyClicked) {
            DB::table('analytics_logs')->insert([
                'property_id' => $property->id,
                'event_type' => 'click_wa',
                'session_id' => $sessionId,
            ]);
        }

        return redirect()->away($waUrl);
    }
}

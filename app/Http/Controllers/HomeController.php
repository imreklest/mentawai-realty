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
            ],
            '500-1m' => [
                'Rp500 juta - Rp1 miliar',
                500000000,
                1000000000,
            ],
            '1-2m' => [
                'Rp1 - 2 miliar',
                1000000000,
                2000000000,
            ],
            'di-atas-2m' => [
                'Di atas Rp2 miliar',
                2000000000,
                null,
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

        $defaultAboutTitle = 'Mengapa ' . ($settings->site_name ?? 'Mentawai Realty') . '?';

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

        $aboutTitle = $settings->about_title ?: $defaultAboutTitle;

        $aboutFeatures = json_decode(
            $settings->about_features ?? '[]',
            true
        ) ?: $defaultAboutFeatures;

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

    public function show(Request $request, string $slug)
    {
        // Ambil data properti
        $p = DB::table('properties')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->first();

        // Jika properti tidak ditemukan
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

        // Informasi halaman
        $settings = [
            'site_name' => 'Mentawai Realty',
        ];

        $pageTitle = $p->title . ' - ' . $settings['site_name'];

        $plain = trim(preg_replace('/\s+/', ' ', (string) $p->description));

        $metaDesc = mb_substr($plain, 0, 155);

        // URL WhatsApp
        // Sesuaikan nomor dengan nomor WhatsApp bisnis kamu.
        $settings = DB::table('settings')
            ->select('site_name', 'whatsapp_number', 'wa_message_template')
            ->first();

        $property = DB::table('properties')
            ->where('slug', $slug)
            ->first();

        $variables = [
            '{nama}'   => $settings->site_name,
            '{judul}'  => $property->title,
            '{lokasi}' => $property->location,
            '{link}'   => route('property.detail', $property->slug),
        ];

        $message = str_replace(
            array_keys($variables),
            array_values($variables),
            $settings->wa_message_template
        );

        $waUrl = 'https://wa.me/' . $settings->whatsapp_number
            . '?text=' . urlencode($message);

        $recommendations = collect();
        if (in_array($property->availability, ['sold', 'rented'])) {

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
                ->where('status', 'published')
                ->where('p.location', $property->location)
                ->where('p.id', '<>', $property->id)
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
            'recommendations'
        ));
    }
}

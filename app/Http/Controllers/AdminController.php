<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // Statistik properti
        $published = DB::table('properties')
            ->where('status', 'published')
            ->count();

        $draft = DB::table('properties')
            ->where('status', 'draft')
            ->count();

        // Total views
        $views = DB::table('properties')
            ->sum('views_count');

        // Total klik WhatsApp
        $clicks = DB::table('properties')
            ->sum('wa_clicks_count');

        // Rasio klik WhatsApp
        $clickRate = $views > 0 ? round(($clicks / $views) * 100, 1) . '%' : '0%';

        // Ranking properti
        $rank = DB::table('properties')
            ->select(
                'id',
                'title',
                'status',
                'views_count',
                'wa_clicks_count'
            )
            ->orderByDesc('wa_clicks_count')
            ->orderByDesc('views_count')
            ->limit(50)
            ->get();

        // Klik WhatsApp terbaru
        $recent = DB::table('analytics_logs as l')
            ->leftJoin('properties as p', 'p.id', '=', 'l.property_id')
            ->where('l.event_type', 'click_wa')
            ->select(
                'l.created_at',
                'p.title'
            )
            ->orderByDesc('l.id')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'published',
            'draft',
            'views',
            'clicks',
            'clickRate',
            'rank',
            'recent'
        ));
    }
}

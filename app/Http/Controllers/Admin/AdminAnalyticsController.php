<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SessionAnalytic;
use App\Models\PageView;
use App\Models\TrackingEvent;
use App\Models\PerformanceLog;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminAnalyticsController extends Controller
{
    public function index()
    {
        $days  = 30;
        $since = Carbon::now()->subDays($days)->startOfDay();

        // ── Overview cards ────────────────────────────────────────────────────
        $totalSessions  = SessionAnalytic::where('created_at', '>=', $since)->count();
        $totalPageViews = PageView::where('created_at', '>=', $since)->count();
        $totalEvents    = TrackingEvent::where('created_at', '>=', $since)->count();

        $avgTimeOnPage = PageView::where('created_at', '>=', $since)
            ->where('time_on_page_seconds', '>', 0)
            ->avg('time_on_page_seconds');

        $avgScrollDepth = PageView::where('created_at', '>=', $since)
            ->where('scroll_depth_pct', '>', 0)
            ->avg('scroll_depth_pct');

        // ── Sessions per day (last 30 days) for chart ─────────────────────────
        $sessionsPerDay = SessionAnalytic::where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // ── Page views per day ────────────────────────────────────────────────
        $viewsPerDay = PageView::where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // Fill date gaps
        $chartDates     = [];
        $chartSessions  = [];
        $chartPageViews = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = Carbon::now()->subDays($i)->format('Y-m-d');
            $chartDates[]     = Carbon::now()->subDays($i)->format('d/m');
            $chartSessions[]  = $sessionsPerDay[$d] ?? 0;
            $chartPageViews[] = $viewsPerDay[$d] ?? 0;
        }

        // ── Top pages ─────────────────────────────────────────────────────────
        $topPages = PageView::where('created_at', '>=', $since)
            ->selectRaw('url, COUNT(*) as views, ROUND(AVG(time_on_page_seconds)) as avg_time')
            ->groupBy('url')
            ->orderByDesc('views')
            ->limit(10)
            ->get();

        // ── Device breakdown ──────────────────────────────────────────────────
        $deviceBreakdown = SessionAnalytic::where('created_at', '>=', $since)
            ->selectRaw('device_type, COUNT(*) as count')
            ->groupBy('device_type')
            ->pluck('count', 'device_type')
            ->toArray();

        // ── Browser breakdown ─────────────────────────────────────────────────
        $browserBreakdown = SessionAnalytic::where('created_at', '>=', $since)
            ->selectRaw('browser, COUNT(*) as count')
            ->groupBy('browser')
            ->orderByDesc('count')
            ->limit(8)
            ->get();

        // ── Country breakdown ─────────────────────────────────────────────────
        $countryBreakdown = SessionAnalytic::where('created_at', '>=', $since)
            ->whereNotNull('country')
            ->selectRaw('country, COUNT(*) as count')
            ->groupBy('country')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        // ── Referrers ─────────────────────────────────────────────────────────
        $topReferrers = PageView::where('created_at', '>=', $since)
            ->whereNotNull('referrer')
            ->where('referrer', '!=', '')
            ->selectRaw('referrer, COUNT(*) as count')
            ->groupBy('referrer')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        // ── JS errors ─────────────────────────────────────────────────────────
        $jsErrors = PerformanceLog::where('created_at', '>=', $since)
            ->whereNotNull('js_error')
            ->selectRaw('js_error, COUNT(*) as count')
            ->groupBy('js_error')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        // ── Avg performance metrics ───────────────────────────────────────────
        $avgPerf = PerformanceLog::where('created_at', '>=', $since)
            ->whereNotNull('load_time_ms')
            ->selectRaw(
                'ROUND(AVG(load_time_ms)) as avg_load,
                 ROUND(AVG(ttfb_ms)) as avg_ttfb,
                 ROUND(AVG(dom_interactive_ms)) as avg_dom'
            )
            ->first();

        return view('admin.analytics.index', compact(
            'days',
            'totalSessions',
            'totalPageViews',
            'totalEvents',
            'avgTimeOnPage',
            'avgScrollDepth',
            'chartDates',
            'chartSessions',
            'chartPageViews',
            'topPages',
            'deviceBreakdown',
            'browserBreakdown',
            'countryBreakdown',
            'topReferrers',
            'jsErrors',
            'avgPerf'
        ));
    }
}

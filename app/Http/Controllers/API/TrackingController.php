<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SessionAnalytic;
use App\Models\PageView;
use App\Models\TrackingEvent;
use App\Models\PerformanceLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * POST /api/track/session
     * Upsert a session record. IP is hashed server-side; raw IP is never stored.
     */
    public function storeSession(Request $request): JsonResponse
    {
        $data = $request->validate([
            'session_token'  => ['required', 'string', 'max:64'],
            'country'        => ['nullable', 'string', 'max:64'],
            'region'         => ['nullable', 'string', 'max:64'],
            'device_type'    => ['nullable', 'string', 'in:desktop,tablet,mobile'],
            'os'             => ['nullable', 'string', 'max:100'],
            'browser'        => ['nullable', 'string', 'max:100'],
            'screen_width'   => ['nullable', 'integer', 'min:0', 'max:32767'],
            'screen_height'  => ['nullable', 'integer', 'min:0', 'max:32767'],
            'language'       => ['nullable', 'string', 'max:20'],
        ]);

        $ipHash = hash('sha256', $request->ip());

        SessionAnalytic::updateOrCreate(
            ['session_token' => $data['session_token']],
            array_merge($data, ['ip_hash' => $ipHash])
        );

        return response()->json(['ok' => true], 200)
            ->header('X-Robots-Tag', 'noindex');
    }

    /**
     * POST /api/track/pageview
     * Record a new page view.
     */
    public function storePageview(Request $request): JsonResponse
    {
        $data = $request->validate([
            'session_token' => ['required', 'string', 'max:64'],
            'url'           => ['required', 'string', 'max:500'],
            'title'         => ['nullable', 'string', 'max:300'],
            'referrer'      => ['nullable', 'string', 'max:500'],
        ]);

        $view = PageView::create($data);

        return response()->json(['ok' => true, 'id' => $view->id], 201)
            ->header('X-Robots-Tag', 'noindex');
    }

    /**
     * POST /api/track/event
     * Record a click / interaction event.
     */
    public function storeEvent(Request $request): JsonResponse
    {
        $data = $request->validate([
            'session_token' => ['required', 'string', 'max:64'],
            'event_type'    => ['required', 'string', 'max:50'],
            'element'       => ['nullable', 'string', 'max:500'],
            'url'           => ['required', 'string', 'max:500'],
            'meta'          => ['nullable', 'array'],
        ]);

        TrackingEvent::create($data);

        return response()->json(['ok' => true], 201)
            ->header('X-Robots-Tag', 'noindex');
    }

    /**
     * POST /api/track/performance
     * Record page performance metrics (and optional JS errors).
     */
    public function storePerformance(Request $request): JsonResponse
    {
        $data = $request->validate([
            'session_token'     => ['required', 'string', 'max:64'],
            'url'               => ['required', 'string', 'max:500'],
            'load_time_ms'      => ['nullable', 'integer', 'min:0'],
            'ttfb_ms'           => ['nullable', 'integer', 'min:0'],
            'dom_interactive_ms'=> ['nullable', 'integer', 'min:0'],
            'js_error'          => ['nullable', 'string', 'max:2000'],
        ]);

        PerformanceLog::create($data);

        return response()->json(['ok' => true], 201)
            ->header('X-Robots-Tag', 'noindex');
    }

    /**
     * POST /api/track/pageleave
     * Update the most recent page-view with time-on-page and scroll depth.
     */
    public function updatePageleave(Request $request): JsonResponse
    {
        $data = $request->validate([
            'session_token'        => ['required', 'string', 'max:64'],
            'url'                  => ['required', 'string', 'max:500'],
            'time_on_page_seconds' => ['nullable', 'integer', 'min:0', 'max:32767'],
            'scroll_depth_pct'     => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        PageView::where('session_token', $data['session_token'])
            ->where('url', $data['url'])
            ->latest('id')
            ->limit(1)
            ->update([
                'time_on_page_seconds' => $data['time_on_page_seconds'] ?? 0,
                'scroll_depth_pct'     => $data['scroll_depth_pct'] ?? 0,
            ]);

        return response()->json(['ok' => true], 200)
            ->header('X-Robots-Tag', 'noindex');
    }
}

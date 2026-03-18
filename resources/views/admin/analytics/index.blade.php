<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Analytics | Blackstar Records</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
</head>
<body class="min-h-screen bg-gray-100" style="font-family: 'Arial', sans-serif;">

    <!-- Top Bar -->
    <header class="bg-black text-white px-6 py-3 flex items-center justify-between shadow">
        <div class="flex items-center gap-3">
            <svg width="32" height="32" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                <path d="M50 0 L61 35 L98 35 L68 57 L79 91 L50 70 L21 91 L32 57 L2 35 L39 35 Z"
                      fill="none" stroke="white" stroke-width="4" stroke-linejoin="round"/>
            </svg>
            <span class="font-bold tracking-widest text-sm uppercase">Blackstar Records — Admin</span>
        </div>
        <div class="flex items-center gap-4 text-sm">
            <span class="text-gray-400">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="text-gray-300 hover:text-white transition underline">Esci</button>
            </form>
        </div>
    </header>

    <!-- Nav Admin -->
    <div class="bg-white border-b border-gray-200 px-6">
        <nav class="max-w-7xl mx-auto flex gap-6 text-sm font-medium">
            <a href="{{ route('admin.contacts.index') }}"
               class="py-3 border-b-2 border-transparent text-gray-500 hover:text-black hover:border-black transition">
                Contatti
            </a>
            <a href="{{ route('admin.artists.index') }}"
               class="py-3 border-b-2 border-transparent text-gray-500 hover:text-black hover:border-black transition">
                Artisti
            </a>
            <a href="{{ route('admin.artists.create') }}"
               class="py-3 border-b-2 border-transparent text-gray-500 hover:text-black hover:border-black transition">
                Nuovo Artista
            </a>
            <a href="{{ route('admin.analytics') }}"
               class="py-3 border-b-2 border-black text-black">
                Analytics
            </a>
        </nav>
    </div>

    <main class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8 space-y-10">

        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Analytics</h1>
                <p class="text-sm text-gray-500 mt-1">Ultimi {{ $days }} giorni</p>
            </div>
        </div>

        <!-- ── Overview cards ─────────────────────────────────────────────── -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            <div class="bg-white rounded-lg shadow p-5">
                <p class="text-xs text-gray-500 uppercase tracking-wide">Sessioni</p>
                <p class="text-3xl font-bold mt-1">{{ number_format($totalSessions) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-5">
                <p class="text-xs text-gray-500 uppercase tracking-wide">Pagine viste</p>
                <p class="text-3xl font-bold mt-1">{{ number_format($totalPageViews) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-5">
                <p class="text-xs text-gray-500 uppercase tracking-wide">Click / eventi</p>
                <p class="text-3xl font-bold mt-1">{{ number_format($totalEvents) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-5">
                <p class="text-xs text-gray-500 uppercase tracking-wide">Tempo medio (s)</p>
                <p class="text-3xl font-bold mt-1">{{ $avgTimeOnPage ? round($avgTimeOnPage) : '—' }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-5">
                <p class="text-xs text-gray-500 uppercase tracking-wide">Scroll medio (%)</p>
                <p class="text-3xl font-bold mt-1">{{ $avgScrollDepth ? round($avgScrollDepth) . '%' : '—' }}</p>
            </div>
        </div>

        <!-- ── Sessions + PageViews chart ────────────────────────────────── -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-base font-semibold text-gray-700 mb-4">Sessioni e visualizzazioni per giorno</h2>
            <canvas id="trafficChart" height="80"></canvas>
        </div>

        <!-- ── Top pages + Device breakdown ──────────────────────────────── -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Top pages -->
            <div class="lg:col-span-2 bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-700">Pagine più visitate</h2>
                </div>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">URL</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Visite</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Tempo medio (s)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($topPages as $page)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 text-gray-800 max-w-xs truncate" title="{{ $page->url }}">
                                    {{ $page->url }}
                                </td>
                                <td class="px-6 py-3 text-right text-gray-700">{{ number_format($page->views) }}</td>
                                <td class="px-6 py-3 text-right text-gray-700">{{ $page->avg_time ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-6 text-center text-gray-400">Nessun dato disponibile</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Device doughnut -->
            <div class="bg-white rounded-lg shadow p-6 flex flex-col">
                <h2 class="text-base font-semibold text-gray-700 mb-4">Dispositivi</h2>
                <div class="flex-1 flex items-center justify-center">
                    <canvas id="deviceChart" style="max-height:220px;"></canvas>
                </div>
                <ul class="mt-4 space-y-1 text-sm">
                    @foreach(['desktop' => 'Desktop', 'mobile' => 'Mobile', 'tablet' => 'Tablet'] as $key => $label)
                        <li class="flex justify-between text-gray-600">
                            <span>{{ $label }}</span>
                            <span class="font-medium">{{ $deviceBreakdown[$key] ?? 0 }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- ── Browser + Country + Referrers ─────────────────────────────── -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Browser -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-700">Browser</h2>
                </div>
                <ul class="divide-y divide-gray-100 text-sm">
                    @forelse($browserBreakdown as $row)
                        <li class="px-6 py-3 flex justify-between">
                            <span class="text-gray-700">{{ $row->browser ?: 'Unknown' }}</span>
                            <span class="font-medium text-gray-900">{{ $row->count }}</span>
                        </li>
                    @empty
                        <li class="px-6 py-6 text-center text-gray-400">Nessun dato</li>
                    @endforelse
                </ul>
            </div>

            <!-- Country -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-700">Paesi</h2>
                </div>
                <ul class="divide-y divide-gray-100 text-sm">
                    @forelse($countryBreakdown as $row)
                        <li class="px-6 py-3 flex justify-between">
                            <span class="text-gray-700">{{ $row->country }}</span>
                            <span class="font-medium text-gray-900">{{ $row->count }}</span>
                        </li>
                    @empty
                        <li class="px-6 py-6 text-center text-gray-400">Nessun dato</li>
                    @endforelse
                </ul>
            </div>

            <!-- Referrers -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-700">Sorgenti di traffico</h2>
                </div>
                <ul class="divide-y divide-gray-100 text-sm">
                    @forelse($topReferrers as $row)
                        <li class="px-6 py-3 flex justify-between gap-2">
                            <span class="text-gray-700 truncate" title="{{ $row->referrer }}">{{ $row->referrer }}</span>
                            <span class="font-medium text-gray-900 flex-shrink-0">{{ $row->count }}</span>
                        </li>
                    @empty
                        <li class="px-6 py-6 text-center text-gray-400">Nessun dato</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <!-- ── Performance metrics ────────────────────────────────────────── -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-base font-semibold text-gray-700 mb-4">Performance media (ultimi {{ $days }} gg)</h2>
            <div class="grid grid-cols-3 gap-4 text-center">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Load time</p>
                    <p class="text-2xl font-bold mt-1">{{ $avgPerf?->avg_load ? $avgPerf->avg_load . ' ms' : '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase">TTFB</p>
                    <p class="text-2xl font-bold mt-1">{{ $avgPerf?->avg_ttfb ? $avgPerf->avg_ttfb . ' ms' : '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase">DOM interactive</p>
                    <p class="text-2xl font-bold mt-1">{{ $avgPerf?->avg_dom ? $avgPerf->avg_dom . ' ms' : '—' }}</p>
                </div>
            </div>
        </div>

        <!-- ── JS Errors ──────────────────────────────────────────────────── -->
        @if($jsErrors->isNotEmpty())
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-700">Errori JavaScript</h2>
            </div>
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Errore</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Occorrenze</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($jsErrors as $err)
                        <tr>
                            <td class="px-6 py-3 text-red-600 font-mono text-xs max-w-xl truncate" title="{{ $err->js_error }}">
                                {{ $err->js_error }}
                            </td>
                            <td class="px-6 py-3 text-right text-gray-700 font-medium">{{ $err->count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

    </main>

    <script>
        // Traffic chart
        new Chart(document.getElementById('trafficChart'), {
            type: 'line',
            data: {
                labels: @json($chartDates),
                datasets: [
                    {
                        label: 'Sessioni',
                        data: @json($chartSessions),
                        borderColor: '#111',
                        backgroundColor: 'rgba(17,17,17,0.05)',
                        tension: 0.3,
                        fill: true,
                        pointRadius: 3
                    },
                    {
                        label: 'Pagine viste',
                        data: @json($chartPageViews),
                        borderColor: '#6b7280',
                        backgroundColor: 'rgba(107,114,128,0.05)',
                        tension: 0.3,
                        fill: true,
                        borderDash: [4, 3],
                        pointRadius: 3
                    }
                ]
            },
            options: {
                plugins: { legend: { position: 'top' } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        // Device doughnut chart
        new Chart(document.getElementById('deviceChart'), {
            type: 'doughnut',
            data: {
                labels: ['Desktop', 'Mobile', 'Tablet'],
                datasets: [{
                    data: [
                        {{ $deviceBreakdown['desktop'] ?? 0 }},
                        {{ $deviceBreakdown['mobile'] ?? 0 }},
                        {{ $deviceBreakdown['tablet'] ?? 0 }}
                    ],
                    backgroundColor: ['#111', '#6b7280', '#d1d5db'],
                    borderWidth: 2
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                cutout: '65%'
            }
        });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Artisti | Blackstar Records</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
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

    <!-- Nav -->
    <div class="bg-white border-b border-gray-200 px-6">
        <nav class="max-w-7xl mx-auto flex gap-6 text-sm font-medium">
            <a href="{{ route('admin.contacts.index') }}"
               class="py-3 border-b-2 border-transparent text-gray-500 hover:text-black hover:border-black transition">
                Contatti
            </a>
            <a href="{{ route('admin.artists.index') }}"
               class="py-3 border-b-2 border-black text-black">
                Artisti
            </a>
            <a href="{{ route('admin.artists.create') }}"
               class="py-3 border-b-2 border-transparent text-gray-500 hover:text-black hover:border-black transition">
                Nuovo Artista
            </a>
            <a href="{{ route('admin.analytics') }}"
               class="py-3 border-b-2 border-transparent text-gray-500 hover:text-black hover:border-black transition">
                Analytics
            </a>
        </nav>
    </div>

    <main class="max-w-6xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Gestione Artisti</h1>
                <p class="text-sm text-gray-500 mt-1">{{ $artists->count() }} artisti nel database</p>
            </div>
            <a href="{{ route('admin.artists.create') }}"
               class="inline-flex items-center gap-2 py-2 px-5 bg-black text-white text-sm font-medium rounded-md hover:bg-gray-800 transition">
                + Nuovo Artista
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-md bg-green-50 p-4 border-l-4 border-green-400">
                <p class="text-sm text-green-800">{{ session('success') }}</p>
            </div>
        @endif

        @if($artists->isEmpty())
            <div class="bg-white rounded-lg shadow p-12 text-center text-gray-400">
                <p class="text-lg">Nessun artista presente.</p>
                <a href="{{ route('admin.artists.create') }}" class="mt-4 inline-block text-sm text-black underline">Aggiungi il primo</a>
            </div>
        @else
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Artista</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Genere</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aggiunto</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Azioni</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($artists as $artist)
                    @php
                        $cover = $artist->images->first();
                    @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                @if($cover)
                                    <img src="{{ asset($cover->img_url) }}" alt="{{ e($artist->name) }}"
                                         class="w-10 h-10 rounded object-cover flex-shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded bg-gray-200 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </div>
                                @endif
                                <div>
                                    <div class="font-medium text-gray-900">{{ $artist->name }}</div>
                                    @if($artist->bio)
                                    <div class="text-xs text-gray-400 max-w-xs truncate">{{ strip_tags($artist->bio) }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                            {{ $artist->genre ?? '—' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                            {{ $artist->images_count }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-400 text-xs">
                            {{ $artist->created_at->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('artists.show', $artist->id) }}" target="_blank"
                                   class="text-gray-400 hover:text-gray-700 transition" title="Visualizza profilo">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                                <a href="{{ route('admin.artists.edit', $artist->id) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium transition">Modifica</a>
                                <form method="POST" action="{{ route('admin.artists.destroy', $artist->id) }}"
                                      onsubmit="return confirm('Eliminare {{ addslashes($artist->name) }}? Questa azione è irreversibile.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium transition">Elimina</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

    </main>

</body>
</html>

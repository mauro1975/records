<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Contatti | Blackstar Records</title>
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

    <!-- Nav Admin -->
    <div class="bg-white border-b border-gray-200 px-6">
        <nav class="max-w-7xl mx-auto flex gap-6 text-sm font-medium">
            <a href="{{ route('admin.contacts.index') }}"
               class="py-3 border-b-2 border-black text-black">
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
               class="py-3 border-b-2 border-transparent text-gray-500 hover:text-black hover:border-black transition">
                Analytics
            </a>
        </nav>
    </div>

    <main class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Messaggi di Contatto</h1>
                <p class="text-sm text-gray-500 mt-1">Tutti i messaggi ricevuti dal form di contatto.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-black text-white">
                {{ $contacts->total() }} totali
            </span>
        </div>

        @if($contacts->isEmpty())
            <div class="bg-white rounded-lg shadow p-10 text-center text-gray-400">
                Nessun messaggio ricevuto.
            </div>
        @else
            <div class="bg-white shadow overflow-hidden rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nome</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Oggetto</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Messaggio</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Link</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Data</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($contacts as $contact)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-sm text-gray-400">{{ $contact->id }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 whitespace-nowrap">{{ $contact->full_name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                <a href="mailto:{{ $contact->email }}" class="hover:underline text-blue-600">{{ $contact->email }}</a>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                <span class="inline-block bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">{{ $contact->oggetto }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600 max-w-xs">
                                <div class="truncate" title="{{ $contact->messaggio }}">{{ $contact->messaggio }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($contact->link)
                                    <a href="{{ $contact->link }}" target="_blank" rel="noopener noreferrer"
                                       class="text-blue-500 hover:underline truncate block max-w-[150px]" title="{{ $contact->link }}">
                                        Apri link ↗
                                    </a>
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">
                                {{ $contact->created_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($contacts->hasPages())
                <div class="mt-6">
                    {{ $contacts->links() }}
                </div>
            @endif
        @endif
    </main>

</body>
</html>

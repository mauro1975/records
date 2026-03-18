<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Modifica {{ $artist->name }} | Blackstar Records</title>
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

    <main class="max-w-3xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('admin.artists.index') }}" class="text-gray-400 hover:text-black transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Modifica — {{ $artist->name }}</h1>
                <p class="text-sm text-gray-500 mt-0.5">Aggiorna i dati del profilo artista</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-md bg-green-50 p-4 border-l-4 border-green-400">
                <p class="text-sm text-green-800">{{ session('success') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-md bg-red-50 p-4 border-l-4 border-red-400">
                <ul class="text-sm text-red-800 list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow rounded-lg px-8 py-8">
            <form method="POST" action="{{ route('admin.artists.update', $artist->id) }}"
                  enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Nome -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">
                        Nome Artista <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="name"
                           value="{{ old('name', $artist->name) }}" required
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black">
                </div>

                <!-- Genere -->
                <div>
                    <label for="genre" class="block text-sm font-medium text-gray-700">Genere</label>
                    <input type="text" name="genre" id="genre"
                           value="{{ old('genre', $artist->genre) }}"
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                           placeholder="es. Rock, Jazz, Pop…">
                </div>

                <!-- Bio -->
                <div>
                    <label for="bio" class="block text-sm font-medium text-gray-700">Biografia</label>
                    <textarea name="bio" id="bio" rows="6"
                              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                              placeholder="Descrizione dell'artista…">{{ old('bio', $artist->bio) }}</textarea>
                </div>

                <!-- Social Links -->
                <fieldset class="space-y-3">
                    <legend class="block text-sm font-medium text-gray-700">Link Social</legend>
                    <div class="flex items-center gap-2">
                        <span class="w-24 text-xs text-gray-500">Facebook</span>
                        <input type="url" name="facebook_url" value="{{ old('facebook_url', $artist->facebook_url) }}"
                               class="flex-1 border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                               placeholder="https://facebook.com/…">
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-24 text-xs text-gray-500">Instagram</span>
                        <input type="url" name="instagram_url" value="{{ old('instagram_url', $artist->instagram_url) }}"
                               class="flex-1 border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                               placeholder="https://instagram.com/…">
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-24 text-xs text-gray-500">YouTube</span>
                        <input type="url" name="youtube_url" value="{{ old('youtube_url', $artist->youtube_url) }}"
                               class="flex-1 border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                               placeholder="https://youtube.com/…">
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-24 text-xs text-gray-500">Spotify</span>
                        <input type="url" name="spotify_url" value="{{ old('spotify_url', $artist->spotify_url) }}"
                               class="flex-1 border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                               placeholder="https://open.spotify.com/…">
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-24 text-xs text-gray-500">TikTok</span>
                        <input type="url" name="tiktok_url" value="{{ old('tiktok_url', $artist->tiktok_url) }}"
                               class="flex-1 border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                               placeholder="https://tiktok.com/@…">
                    </div>
                </fieldset>

                <!-- Immagini esistenti -->
                @if($artist->images->isNotEmpty())
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Immagini attuali
                    </label>
                    <p class="text-xs text-gray-400 mb-3">
                        Seleziona la <span class="text-indigo-600 font-medium">copertina Home</span> cliccando sul radio &bull; Spunta ✕ per eliminare.
                    </p>
                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                        @foreach($artist->images as $img)
                        <div class="relative rounded overflow-hidden border-2 {{ $img->is_cover ? 'border-indigo-500' : 'border-gray-200' }}">
                            <img src="{{ asset($img->img_url) }}" alt="foto"
                                 class="w-full aspect-square object-cover">

                            <!-- Radio copertina -->
                            <label class="absolute top-1 left-1 flex items-center gap-1 cursor-pointer"
                                   title="Imposta come copertina">
                                <input type="radio" name="cover_image_id" value="{{ $img->id }}"
                                       {{ $img->is_cover ? 'checked' : '' }}
                                       class="accent-indigo-600 w-4 h-4">
                                <span class="text-xs text-white drop-shadow font-medium">Cover</span>
                            </label>

                            <!-- Checkbox elimina -->
                            <label class="absolute top-1 right-1 cursor-pointer" title="Elimina">
                                <input type="checkbox" name="delete_images[]" value="{{ $img->id }}"
                                       class="w-4 h-4 accent-red-500">
                            </label>

                            @if($img->is_cover)
                            <span class="absolute bottom-1 left-1 text-xs bg-indigo-600 text-white px-1.5 py-0.5 rounded">
                                Copertina
                            </span>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Nuove immagini -->
                <div>
                    <label for="images" class="block text-sm font-medium text-gray-700">Aggiungi nuove immagini</label>
                    <input type="file" name="images[]" id="images" accept="image/*" multiple
                           class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md shadow-sm p-2 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                    <p class="mt-1 text-xs text-gray-400">Formati accettati: JPG, PNG, GIF, WEBP. Max 10 MB per file.</p>
                </div>

                <!-- Azioni -->
                <div class="flex items-center gap-4 pt-2">
                    <button type="submit"
                            class="py-2 px-6 bg-black text-white text-sm font-medium rounded-md hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black transition">
                        Salva Modifiche
                    </button>
                    <a href="{{ route('admin.artists.index') }}" class="text-sm text-gray-500 hover:underline">
                        Annulla
                    </a>
                </div>
            </form>
        </div>

        <!-- Zona pericolosa -->
        <div class="mt-8 bg-white shadow rounded-lg px-8 py-6 border border-red-100">
            <h2 class="text-sm font-semibold text-red-600 uppercase tracking-wide mb-3">Zona pericolosa</h2>
            <p class="text-sm text-gray-500 mb-4">
                Eliminando l'artista vengono cancellati anche tutti i file immagine e i relativi record nel database.
            </p>
            <form method="POST" action="{{ route('admin.artists.destroy', $artist->id) }}"
                  onsubmit="return confirm('Eliminare definitivamente {{ addslashes($artist->name) }}?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="py-2 px-5 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 transition">
                    Elimina Artista
                </button>
            </form>
        </div>

    </main>

</body>
</html>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Nuovo Artista | Blackstar Records</title>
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
               class="py-3 border-b-2 border-transparent text-gray-500 hover:text-black hover:border-black transition">
                Contatti
            </a>
            <a href="{{ route('admin.artists.index') }}"
               class="py-3 border-b-2 border-transparent text-gray-500 hover:text-black hover:border-black transition">
                Artisti
            </a>
            <a href="{{ route('admin.artists.create') }}"
               class="py-3 border-b-2 border-black text-black">
                Nuovo Artista
            </a>
            <a href="{{ route('admin.analytics') }}"
               class="py-3 border-b-2 border-transparent text-gray-500 hover:text-black hover:border-black transition">
                Analytics
            </a>
        </nav>
    </div>

    <main class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Aggiungi Nuovo Artista</h1>
            <p class="text-sm text-gray-500 mt-1">Compila il form per inserire un artista nella tabella.</p>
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
            <form method="POST" action="{{ route('admin.artists.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Nome -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">
                        Nome Artista <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                           placeholder="es. David Bowie">
                </div>

                <!-- Genere -->
                <div>
                    <label for="genre" class="block text-sm font-medium text-gray-700">Genere</label>
                    <input type="text" name="genre" id="genre" value="{{ old('genre') }}"
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                           placeholder="es. Rock, Jazz, Pop…">
                </div>

                <!-- Bio -->
                <div>
                    <label for="bio" class="block text-sm font-medium text-gray-700">Biografia</label>
                    <textarea name="bio" id="bio" rows="5"
                              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                              placeholder="Descrizione dell'artista…">{{ old('bio') }}</textarea>
                </div>

                <!-- Immagini (Upload multiplo) -->
                <div>
                    <label for="images" class="block text-sm font-medium text-gray-700">Immagini</label>
                    <input type="file" name="images[]" id="images" accept="image/*" multiple
                           class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md shadow-sm p-2 focus:ring-black focus:border-black file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                    <p class="mt-1 text-xs text-gray-400">Formati accettati: JPG, PNG, GIF, WEBP. Max 10 MB per file.</p>

                    <!-- Anteprima con selezione copertina -->
                    <div id="preview-container" class="mt-3 grid grid-cols-3 sm:grid-cols-4 gap-3 hidden">
                        <!-- generato da JS -->
                    </div>
                    <p id="preview-hint" class="mt-2 text-xs text-indigo-600 hidden">
                        Clicca su un'immagine per impostarla come <strong>copertina Home</strong>.
                    </p>
                    <input type="hidden" name="cover_image_index" id="cover_image_index" value="0">
                </div>

                <!-- Social Links -->
                <fieldset class="space-y-3">
                    <legend class="block text-sm font-medium text-gray-700">Link Social</legend>
                    <div class="flex items-center gap-2">
                        <span class="w-24 text-xs text-gray-500">Facebook</span>
                        <input type="url" name="facebook_url" value="{{ old('facebook_url') }}"
                               class="flex-1 border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                               placeholder="https://facebook.com/…">
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-24 text-xs text-gray-500">Instagram</span>
                        <input type="url" name="instagram_url" value="{{ old('instagram_url') }}"
                               class="flex-1 border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                               placeholder="https://instagram.com/…">
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-24 text-xs text-gray-500">YouTube</span>
                        <input type="url" name="youtube_url" value="{{ old('youtube_url') }}"
                               class="flex-1 border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                               placeholder="https://youtube.com/…">
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-24 text-xs text-gray-500">Spotify</span>
                        <input type="url" name="spotify_url" value="{{ old('spotify_url') }}"
                               class="flex-1 border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                               placeholder="https://open.spotify.com/…">
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-24 text-xs text-gray-500">TikTok</span>
                        <input type="url" name="tiktok_url" value="{{ old('tiktok_url') }}"
                               class="flex-1 border border-gray-300 rounded-md shadow-sm p-2 text-sm focus:ring-black focus:border-black"
                               placeholder="https://tiktok.com/@…">
                    </div>
                </fieldset>

                <div class="flex items-center gap-4 pt-2">
                    <button type="submit"
                            class="flex justify-center py-2 px-6 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black transition">
                        Salva Artista
                    </button>
                    <a href="{{ route('admin.contacts.index') }}" class="text-sm text-gray-500 hover:underline">
                        Annulla
                    </a>
                </div>
            </form>
        </div>

    </main>

<script>
    const input = document.getElementById('images');
    const container = document.getElementById('preview-container');
    const hint = document.getElementById('preview-hint');
    const coverInput = document.getElementById('cover_image_index');

    input.addEventListener('change', function () {
        container.innerHTML = '';
        const files = Array.from(this.files);
        if (!files.length) {
            container.classList.add('hidden');
            hint.classList.add('hidden');
            return;
        }
        container.classList.remove('hidden');
        hint.classList.remove('hidden');
        coverInput.value = '0';

        files.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = e => {
                const wrap = document.createElement('div');
                wrap.className = 'relative cursor-pointer rounded overflow-hidden border-2 ' +
                    (index === 0 ? 'border-indigo-500' : 'border-transparent');
                wrap.dataset.index = index;
                wrap.innerHTML = `
                    <img src="${e.target.result}" class="w-full aspect-square object-cover">
                    <div class="absolute inset-0 bg-indigo-600 bg-opacity-0 hover:bg-opacity-10 transition"></div>
                    <span class="cover-badge absolute bottom-1 left-1 text-xs bg-indigo-600 text-white px-1.5 py-0.5 rounded ${index === 0 ? '' : 'hidden'}">Copertina</span>
                `;
                wrap.addEventListener('click', () => {
                    document.querySelectorAll('#preview-container > div').forEach(el => {
                        el.classList.remove('border-indigo-500');
                        el.classList.add('border-transparent');
                        el.querySelector('.cover-badge').classList.add('hidden');
                    });
                    wrap.classList.add('border-indigo-500');
                    wrap.classList.remove('border-transparent');
                    wrap.querySelector('.cover-badge').classList.remove('hidden');
                    coverInput.value = index;
                });
                container.appendChild(wrap);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
</body>
</html>

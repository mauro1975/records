@extends('layouts.sidebar')

@section('title', 'Contatti - Blackstar Records')

@section('content')
<div class="w-full mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 bg-black text-white">
            <h3 class="text-lg leading-6 font-medium text-white">Contattaci</h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-300">
                Siamo sempre alla ricerca di nuovi talenti e collaborazioni.
            </p>
        </div>
        
        <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
            
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-10">
                
                <!-- Info Column -->
                <div>
                    <h4 class="text-lg font-bold text-gray-900 mb-4">Informazioni Importanti</h4>
                    
                    <div class="rounded-md bg-yellow-50 p-4 mb-6 border-l-4 border-yellow-400">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <!-- Heroicon: Exclamation -->
                                <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-yellow-800">Invio Materiale Demo</h3>
                                <div class="mt-2 text-sm text-yellow-700">
                                    <p>
                                        Per proporre la tua musica, <strong>NON inviare file audio in allegato</strong> (MP3, WAV, ecc.). 
                                        Le email con allegati pesanti verranno automaticamente cestinate.
                                    </p>
                                    <p class="mt-2">
                                        Inviaci invece un <strong>Link Streaming</strong> (Spotify, SoundCloud, Google Drive, Dropbox, ecc.) nel corpo del messaggio.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-gray-600 space-y-2">
                        <!-- <p><strong>Sede Legale:</strong><br>Via della Musica, 42<br>20121 Milano (MI)</p>
                        <p><strong>Email Generale:</strong><br>info@blackstar.com</p>
                        <p><strong>Telefono:</strong><br>+39 02 555 1234</p> -->
                    </div>
                </div>

                <!-- Form Column -->
                <div>
                    <h4 class="text-lg font-bold text-gray-900 mb-4">Scrivici un Messaggio</h4>

                    @if(session('success'))
                        <div class="mb-4 rounded-md bg-green-50 p-4 border-l-4 border-green-400">
                            <p class="text-sm text-green-800">{{ session('success') }}</p>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-4 rounded-md bg-red-50 p-4 border-l-4 border-red-400">
                            <ul class="text-sm text-red-800 list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label for="full_name" class="block text-sm font-medium text-gray-700">Nome / Nome Artista</label>
                            <div class="mt-1">
                                <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" class="shadow-sm focus:ring-black focus:border-black block w-full sm:text-sm border-gray-300 rounded-md p-2 border" placeholder="Il tuo nome">
                            </div>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <div class="mt-1">
                                <input type="email" name="email" id="email" value="{{ old('email') }}" class="shadow-sm focus:ring-black focus:border-black block w-full sm:text-sm border-gray-300 rounded-md p-2 border" placeholder="tu@esempio.com">
                            </div>
                        </div>

                        <div>
                            <label for="oggetto" class="block text-sm font-medium text-gray-700">Oggetto</label>
                            <div class="mt-1">
                                <select id="oggetto" name="oggetto" class="shadow-sm focus:ring-black focus:border-black block w-full sm:text-sm border-gray-300 rounded-md p-2 border">
                                    <option {{ old('oggetto') == 'Informazioni Generali' ? 'selected' : '' }}>Informazioni Generali</option>
                                    <option {{ old('oggetto') == 'Invio Demo (Link Only)' ? 'selected' : '' }}>Invio Demo (Link Only)</option>
                                    <option {{ old('oggetto') == 'Booking & Eventi' ? 'selected' : '' }}>Booking &amp; Eventi</option>
                                    <option {{ old('oggetto') == 'Stampa & Media' ? 'selected' : '' }}>Stampa &amp; Media</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="messaggio" class="block text-sm font-medium text-gray-700">Messaggio</label>
                            <div class="mt-1">
                                <textarea id="messaggio" name="messaggio" rows="4" class="shadow-sm focus:ring-black focus:border-black block w-full sm:text-sm border-gray-300 rounded-md p-2 border" placeholder="Inserisci qui il tuo messaggio...">{{ old('messaggio') }}</textarea>
                            </div>
                        </div>

                        <div>
                            <label for="link" class="block text-sm font-medium text-gray-700">Link (Spotify, SoundCloud, ecc.)</label>
                            <div class="mt-1">
                                <input type="url" name="link" id="link" value="{{ old('link') }}" class="shadow-sm focus:ring-black focus:border-black block w-full sm:text-sm border-gray-300 rounded-md p-2 border" placeholder="https://soundcloud.com/...">
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black transition">
                                Invia Messaggio
                            </button>
                        </div>
                    </form>
                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.sidebar')

@section('title', 'Chi Siamo - Blackstar Records')

@section('content')
<div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
    <div class="text-center">
        <h2 class="text-base font-semibold text-indigo-600 tracking-wide uppercase">La Nostra Missione</h2>
        <p class="mt-1 text-4xl font-extrabold text-gray-900 sm:text-5xl sm:tracking-tight lg:text-6xl">Costruiamo il Futuro della Musica</p>
        <p class="max-w-xl mt-5 mx-auto text-xl text-gray-500">Blackstar Records non è solo un'etichetta discografica. È una casa per gli artisti che vogliono lasciare il segno.</p>
    </div>

    <div class="mt-16">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
            
            <!-- Promozione Artistica -->
            <div class="bg-white overflow-hidden shadow rounded-lg transform transition hover:scale-105 duration-300">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center mb-4">
                        <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                            <!-- Heroicon: Megaphone -->
                            <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                        </div>
                        <h3 class="ml-4 text-2xl leading-6 font-medium text-gray-900">Promozione Artistica</h3>
                    </div>
                    <div class="mt-2 text-base text-gray-500 text-justify">
                        <p>
                            Crediamo che ogni talento meriti di essere ascoltato. Il nostro team di esperti di marketing musicale lavora a stretto contatto con ogni artista per sviluppare strategie su misura. 
                            Dalla gestione dei social media alle campagne stampa, posizioniamo la tua musica sulle principali playlist e stazioni radio.
                        </p>
                        <ul class="mt-4 list-disc list-inside space-y-2">
                            <li>Strategie di Digital Marketing</li>
                            <li>Press & Media Relations</li>
                            <li>Playlist Pitching su Spotify & Apple Music</li>
                            <li>Brand Identity & Visual Storytelling</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Produzione -->
            <div class="bg-white overflow-hidden shadow rounded-lg transform transition hover:scale-105 duration-300">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center mb-4">
                        <div class="flex-shrink-0 bg-pink-500 rounded-md p-3">
                            <!-- Heroicon: Microphone/Music Note -->
                            <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                            </svg>
                        </div>
                        <h3 class="ml-4 text-2xl leading-6 font-medium text-gray-900">Produzione Discografica</h3>
                    </div>
                    <div class="mt-2 text-base text-gray-500 text-justify">
                        <p>
                            La qualità del suono è la nostra ossessione. Mettiamo a disposizione studi di registrazione all'avanguardia e produttori di fama internazionale per trasformare le tue demo in hit mondiali.
                            Offriamo supporto completo in tutte le fasi della produzione, dal songwriting al mastering finale.
                        </p>
                        <ul class="mt-4 list-disc list-inside space-y-2">
                            <li>Recording, Mixing & Mastering</li>
                            <li>Arrangiamento & Sound Design</li>
                            <li>Collaborazione con Session Musicians</li>
                            <li>Distribuzione Digitale & Fisica</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
    
    <div class="mt-16 bg-gray-50 p-8 rounded-xl">
        <div class="md:flex md:items-center md:justify-between">
            <div class="flex-1 min-w-0">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                    Pronto a iniziare il tuo viaggio?
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Contattaci oggi per una consulenza gratuita sul tuo progetto.
                </p>
            </div>
            <div class="mt-4 flex md:mt-0 md:ml-4">
                <a href="{{ url('contact') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Contattaci
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

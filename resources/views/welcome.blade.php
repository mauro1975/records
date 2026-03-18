@extends('layouts.sidebar')

@section('title', config('app.name', 'Laravel') . ' - Home')

@section('head')
<style>
    .full-section {
        width: 100%;
        min-height: 90vh; /* Quasi tutta l'altezza dello schermo */
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        position: relative;
    }
    
    /* Overlay scuro per migliorare la leggibilità del testo */
    .full-section::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.4);
        z-index: 1;
    }
    
    .section-content {
        position: relative;
        z-index: 2;
        text-align: center;
        padding: 2rem;
        max-width: 800px;
    }
    
    .section-title {
        font-family: 'Arial Black', sans-serif;
        font-size: 3.5rem;
        font-weight: 900;
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: -2px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }
    
    .section-subtitle {
        font-size: 1.5rem;
        margin-bottom: 2.5rem;
        font-weight: 400;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }
    
    .btn-cta {
        display: inline-block;
        padding: 1rem 2.5rem;
        background: white;
        color: black;
        text-decoration: none;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.875rem;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        border: 2px solid white;
    }
    
    .btn-cta:hover {
        background: black;
        color: white;
        border-color: black;
    }

    /* Mobile adjustments */
    @media (max-width: 768px) {
        .section-title { font-size: 2.5rem; }
        .full-section { min-height: 70vh; }
    }

    /* Animation Styles */
    .full-section {
        opacity: 0;
        transform: translateY(50px);
        transition: opacity 1s ease-out, transform 0.8s ease-out;
    }

    .full-section.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* ── Image Slider ── */
    .slider-section {
        position: relative;
        width: 100%;
        overflow: hidden;
        background: #f0f0f0;
    }

    .slider-track {
        display: flex;
        transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        height: calc(100vh - 84px);
        height: calc(100svh - 84px);
    }

    .slide {
        min-width: 100%;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f0f0f0;
        overflow: hidden;
    }

    /* Inner layout */
    .slide-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 5vw;
        width: 100%;
        max-width: 1200px;
        padding: 0 5vw;
        opacity: 0;
        transition: opacity 0.6s ease 0.2s;
    }

    .slide.active .slide-inner {
        opacity: 1;
    }

    /* Text side */
    .slide-info {
        flex: 1 1 0;
        color: #111;
        min-width: 0;
    }

    .slide-genre {
        display: inline-block;
        font-size: 0.72rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        border: 1px solid rgba(0,0,0,0.35);
        padding: 0.3rem 0.9rem;
        margin-bottom: 1.5rem;
        color: rgba(0,0,0,0.55);
    }

    .slide-name {
        font-family: 'Arial Black', sans-serif;
        font-size: clamp(2.4rem, 5.5vw, 5rem);
        font-weight: 900;
        line-height: 0.9;
        text-transform: uppercase;
        letter-spacing: -2px;
        margin: 0 0 1.5rem;
        color: #000;
    }

    .slide-bio {
        font-size: 1rem;
        line-height: 1.7;
        color: rgba(0,0,0,0.55);
        margin-bottom: 2.5rem;
        max-width: 440px;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .slide-cta {
        display: inline-block;
        padding: 0.9rem 2.25rem;
        background: black;
        color: white;
        text-decoration: none;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1.5px;
        border: 2px solid black;
        transition: background 0.3s, color 0.3s;
    }

    .slide-cta:hover {
        background: transparent;
        color: black;
    }

    /* Social icons next to CTA */
    .slide-actions {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .slide-socials {
        display: flex;
        gap: 0.85rem;
        align-items: center;
    }

    .slide-social-icon {
        color: #111;
        opacity: 0.6;
        transition: opacity 0.2s;
        display: flex;
        align-items: center;
    }

    .slide-social-icon:hover {
        opacity: 1;
    }

    /* Artist card */
    .slide-card {
        flex: 0 0 340px;
        position: relative;
    }

    .slide-card-img {
        width: 100%;
        aspect-ratio: 3/4;
        object-fit: cover;
        display: block;
        box-shadow: 0 30px 80px rgba(0,0,0,0.5);
    }

    /* Arrows */
    .slider-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 10;
        background: none;
        border: none;
        color: black;
        width: auto;
        height: auto;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 5rem;
        line-height: 1;
        opacity: 0.45;
        transition: opacity 0.2s, transform 0.2s;
        padding: 0.5rem;
    }

    .slider-btn:hover {
        opacity: 1;
        transform: translateY(-50%) scale(1.15);
    }

    .slider-prev { left: 1.5rem; }
    .slider-next { right: 1.5rem; }

    /* Dots */
    .slider-dots {
        position: absolute;
        bottom: 1.75rem;
        left: 5vw;
        display: flex;
        gap: 10px;
        z-index: 10;
    }

    .dot {
        width: 28px;
        height: 3px;
        background: rgba(0,0,0,0.2);
        cursor: pointer;
        transition: background 0.3s, width 0.3s;
        border-radius: 2px;
    }

    .dot.active {
        background: black;
        width: 48px;
    }

    /* Slide counter */
    .slide-counter {
        position: absolute;
        bottom: 1.6rem;
        right: 2rem;
        color: rgba(0,0,0,0.35);
        font-family: 'Arial Black', sans-serif;
        font-size: 0.8rem;
        letter-spacing: 2px;
        z-index: 10;
    }

    @media (max-width: 900px) {
        .slide-card { flex: 0 0 260px; }
    }

    @media (max-width: 640px) {
        .slide-inner  { flex-direction: column-reverse; gap: 2rem; padding: 5vh 6vw; }
        .slide-card   { flex: 0 0 auto; width: 55vw; }
        .slide-bio    { -webkit-line-clamp: 2; font-size: 0.875rem; }
        .slider-prev  { left: 0.5rem; }
        .slider-next  { right: 0.5rem; }
    }
</style>
@endsection

@section('content')
    <!-- Slider artisti -->
    <div class="slider-section" id="imageSlider">
        <div class="slider-track" id="sliderTrack">

            @forelse($artists->take(6) as $index => $artist)
            <div class="slide {{ $index === 0 ? 'active' : '' }}">
                <div class="slide-inner">
                    <div class="slide-info">
                        @if($artist->genre)
                        <span class="slide-genre">{{ $artist->genre }}</span>
                        @endif
                        <h2 class="slide-name">{{ $artist->name }}</h2>
                        @if($artist->note)
                        <p class="slide-bio">{!! $artist->note !!}</p>
                        @endif
                        <div class="slide-actions">
                            <a href="{{ route('artists.show', $artist->id) }}" class="slide-cta">Scopri</a>
                            <div class="slide-socials">
                                @if($artist->facebook_url)
                                <a href="{{ $artist->facebook_url }}" class="slide-social-icon" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                </a>
                                @endif
                                @if($artist->instagram_url)
                                <a href="{{ $artist->instagram_url }}" class="slide-social-icon" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                </a>
                                @endif
                                @if($artist->youtube_url)
                                <a href="{{ $artist->youtube_url }}" class="slide-social-icon" aria-label="YouTube" target="_blank" rel="noopener noreferrer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                </a>
                                @endif
                                @if($artist->spotify_url)
                                <a href="{{ $artist->spotify_url }}" class="slide-social-icon" aria-label="Spotify" target="_blank" rel="noopener noreferrer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.779-.179-.899-.539-.12-.421.18-.78.54-.9 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.301 1.02zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.241 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.419 1.56-.299.421-1.02.599-1.559.3z"/></svg>
                                </a>
                                @endif
                                @if($artist->tiktok_url)
                                <a href="{{ $artist->tiktok_url }}" class="slide-social-icon" aria-label="TikTok" target="_blank" rel="noopener noreferrer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.79 1.52V6.75a4.85 4.85 0 0 1-1.02-.06z"/></svg>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="slide-card">
                        <img class="slide-card-img"
                            src="{{ ($artist->coverImage ?? $artist->images->first()) ? asset(($artist->coverImage ?? $artist->images->first())->img_url) : 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?q=80&w=800&auto=format&fit=crop' }}"
                            alt="{{ e($artist->name) }}"
                        >
                    </div>
                </div>
            </div>
            @empty
            <div class="slide active">
                <div class="slide-inner">
                    <div class="slide-info">
                        <span class="slide-genre">Etichetta</span>
                        <h2 class="slide-name">I Nostri Artisti</h2>
                        <p class="slide-bio">Scopri i talenti della nostra etichetta discografica.</p>
                        <div class="slide-actions">
                            <a href="{{ url('artists') }}" class="slide-cta">Scopri</a>
                            <div class="slide-socials">
                                <a href="#" class="slide-social-icon" aria-label="Facebook">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                </a>
                                <a href="#" class="slide-social-icon" aria-label="Instagram">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                </a>
                                <a href="#" class="slide-social-icon" aria-label="YouTube">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                </a>
                                <a href="#" class="slide-social-icon" aria-label="Spotify">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.779-.179-.899-.539-.12-.421.18-.78.54-.9 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.301 1.02zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.241 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.419 1.56-.299.421-1.02.599-1.559.3z"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="slide-card">
                        <img class="slide-card-img"
                            src="https://images.unsplash.com/photo-1511379938547-c1f69419868d?q=80&w=800&auto=format&fit=crop"
                            alt="Music"
                        >
                    </div>
                </div>
            </div>
            @endforelse

        </div>

        <!-- Frecce navigazione -->
        <button class="slider-btn slider-prev" id="sliderPrev" aria-label="Precedente">&#8249;</button>
        <button class="slider-btn slider-next" id="sliderNext" aria-label="Successivo">&#8250;</button>

        <!-- Indicatori e contatore -->
        <div class="slider-dots" id="sliderDots"></div>
        <div class="slide-counter" id="slideCounter">01 / 01</div>
    </div>

    <!-- Section 1: Hero -->
    <!-- <section class="full-section" style="background-image: url('https://images.unsplash.com/photo-1493225255756-d9584f8606e9?q=80&w=2070&auto=format&fit=crop');">
        <div class="section-content">
            <h1 class="section-title">MUSIC IS LIFE</h1>
            <p class="section-subtitle">Scopri i nuovi talenti della scena internazionale</p>
            <a href="{{ url('artists') }}" class="btn-cta">Vedi Artisti</a>
        </div>
    </section> -->

    <!-- Section 2: Studio Atmosphere -->
    <!-- <section class="full-section" style="background-image: url('https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?q=80&w=2070&auto=format&fit=crop');">
        <div class="section-content">
            <h2 class="section-title">RECORDING STUDIO</h2>
            <p class="section-subtitle">Tecnologia analogica e digitale per il suono perfetto</p>
            <a href="{{ url('about') }}" class="btn-cta">I Nostri Studi</a>
        </div>
    </section> -->

    <!-- Section 3: Live Performance -->
    <!-- <section class="full-section" style="background-image: url('https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?q=80&w=2070&auto=format&fit=crop');">
        <div class="section-content">
            <h2 class="section-title">ON STAGE</h2>
            <p class="section-subtitle">Partecipa ai prossimi eventi live</p>
            <a href="{{ url('contact') }}" class="btn-cta">Contattaci</a>
        </div>
    </section> -->
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Observer options: Trigger when 10% of the item is visible
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                // If element is in view
                if (entry.isIntersecting) {
                    // Add class to trigger CSS animation
                    entry.target.classList.add('is-visible');
                    // Stop observing once animated (optional, keeps it efficient)
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Target all sections
        const sections = document.querySelectorAll('.full-section');
        sections.forEach(section => {
            observer.observe(section);
        });
    });

    // ── Image Slider ──
    (function () {
        const track   = document.getElementById('sliderTrack');
        const slides  = Array.from(track.querySelectorAll('.slide'));
        const dotsEl  = document.getElementById('sliderDots');
        const prevBtn = document.getElementById('sliderPrev');
        const nextBtn = document.getElementById('sliderNext');
        let current = 0;
        let timer;

        // Build dots
        slides.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.className = 'dot' + (i === 0 ? ' active' : '');
            dot.setAttribute('aria-label', 'Slide ' + (i + 1));
            dot.addEventListener('click', () => goTo(i));
            dotsEl.appendChild(dot);
        });

        const counterEl = document.getElementById('slideCounter');

        function updateCounter() {
            counterEl.textContent =
                String(current + 1).padStart(2, '0') + ' / ' +
                String(slides.length).padStart(2, '0');
        }

        function goTo(index) {
            slides[current].classList.remove('active');
            dotsEl.children[current].classList.remove('active');
            current = (index + slides.length) % slides.length;
            track.style.transform = `translateX(-${current * 100}%)`;
            slides[current].classList.add('active');
            dotsEl.children[current].classList.add('active');
            updateCounter();
            resetTimer();
        }

        function resetTimer() {
            clearInterval(timer);
            timer = setInterval(() => goTo(current + 1), 5000);
        }

        prevBtn.addEventListener('click', () => goTo(current - 1));
        nextBtn.addEventListener('click', () => goTo(current + 1));

        // Keyboard support
        document.addEventListener('keydown', e => {
            if (e.key === 'ArrowLeft')  goTo(current - 1);
            if (e.key === 'ArrowRight') goTo(current + 1);
        });

        // Touch / swipe support
        let touchStartX = 0;
        track.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
        track.addEventListener('touchend',   e => {
            const dx = e.changedTouches[0].clientX - touchStartX;
            if (Math.abs(dx) > 50) goTo(current + (dx < 0 ? 1 : -1));
        });

        updateCounter();
        resetTimer();
    })();
</script>
@endsection

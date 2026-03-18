@extends('layouts.sidebar')

@section('title', $artist->name . ' – ' . config('app.name', 'Laravel'))

@section('head')
<style>
    /* ── Hero ── */
    .artist-hero {
        position: relative;
        width: 100%;
        min-height: 70vh;
        display: flex;
        align-items: flex-end;
        overflow: hidden;
        background: #111;
    }

    .artist-hero-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        filter: brightness(0.45);
        transition: transform 8s ease;
    }

    .artist-hero:hover .artist-hero-bg {
        transform: scale(1.04);
    }

    .artist-hero-content {
        position: relative;
        z-index: 2;
        padding: 3rem 5vw 4rem;
        width: 100%;
        max-width: 900px;
        color: #fff;
    }

    .artist-genre-badge {
        display: inline-block;
        font-size: 0.72rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        border: 1px solid rgba(255,255,255,0.5);
        padding: 0.3rem 0.9rem;
        margin-bottom: 1.2rem;
        color: rgba(255,255,255,0.75);
    }

    .artist-hero-name {
        font-family: 'Arial Black', sans-serif;
        font-size: clamp(3rem, 8vw, 7rem);
        font-weight: 900;
        line-height: 0.9;
        text-transform: uppercase;
        letter-spacing: -3px;
        margin: 0 0 1.5rem;
    }

    .artist-socials {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .artist-social-link {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: rgba(255,255,255,0.7);
        text-decoration: none;
        font-size: 0.8rem;
        letter-spacing: 1px;
        text-transform: uppercase;
        transition: color 0.2s;
    }

    .artist-social-link:hover { color: #fff; }

    /* ── Bio ── */
    .artist-bio-section {
        padding: 5rem 5vw;
        max-width: 860px;
        margin: 0 auto;
    }

    .section-label {
        font-size: 0.72rem;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: rgba(0,0,0,0.4);
        margin-bottom: 1.5rem;
    }

    .artist-bio-text {
        font-size: 1.125rem;
        line-height: 1.85;
        color: #222;
    }

    /* ── Gallery ── */
    .artist-gallery-section {
        padding: 0 5vw 6rem;
    }

    .gallery-label {
        font-size: 0.72rem;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: rgba(0,0,0,0.4);
        margin-bottom: 2rem;
        max-width: 860px;
        margin-left: auto;
        margin-right: auto;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 4px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .gallery-grid .featured {
        grid-column: span 2;
        grid-row: span 2;
    }

    .gallery-item {
        overflow: hidden;
        background: #f0f0f0;
        aspect-ratio: 1;
    }

    .gallery-item.featured {
        aspect-ratio: unset;
    }

    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.6s ease;
    }

    .gallery-item:hover img { transform: scale(1.07); }

    /* ── Back link ── */
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(0,0,0,0.45);
        text-decoration: none;
        padding: 2rem 5vw 0;
        transition: color 0.2s;
    }

    .back-link:hover { color: #000; }

    @media (max-width: 640px) {
        .gallery-grid { grid-template-columns: 1fr 1fr; }
        .gallery-grid .featured { grid-column: span 2; grid-row: span 1; }
    }
</style>
@endsection

@section('content')

@php
    $socials = [
        'facebook'  => $artist->facebook_url,
        'instagram' => $artist->instagram_url,
        'youtube'   => $artist->youtube_url,
        'spotify'   => $artist->spotify_url,
        'tiktok'    => $artist->tiktok_url,
    ];

    $socialIcons = [
        'facebook'  => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
        'instagram' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>',
        'youtube'   => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
        'spotify'   => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.4 0 0 5.4 0 12s5.4 12 12 12 12-5.4 12-12S18.66 0 12 0zm5.521 17.34c-.24.359-.66.48-1.021.24-2.82-1.74-6.36-2.101-10.561-1.141-.418.122-.779-.179-.899-.539-.12-.421.18-.78.54-.9 4.56-1.021 8.52-.6 11.64 1.32.42.18.479.659.301 1.02zm1.44-3.3c-.301.42-.841.6-1.262.3-3.239-1.98-8.159-2.58-11.939-1.38-.479.12-1.02-.12-1.14-.6-.12-.48.12-1.021.6-1.141C9.6 9.9 15 10.561 18.72 12.84c.361.181.54.78.241 1.2zm.12-3.36C15.24 8.4 8.82 8.16 5.16 9.301c-.6.179-1.2-.181-1.38-.721-.18-.601.18-1.2.72-1.381 4.26-1.26 11.28-1.02 15.721 1.621.539.3.719 1.02.419 1.56-.299.421-1.02.599-1.559.3z"/></svg>',
        'tiktok'    => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.79 1.52V6.75a4.85 4.85 0 0 1-1.02-.06z"/></svg>',
    ];

    $imageUrl = $artist->coverImage ? asset($artist->coverImage->img_url) : ($artist->images->first() ? asset($artist->images->first()->img_url) : 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?q=80&w=1200&auto=format&fit=crop');
@endphp

    <!-- Back -->
    <a href="{{ url('artists') }}" class="back-link">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Tutti gli artisti
    </a>

    <!-- Hero -->
    <section class="artist-hero">
        <img class="artist-hero-bg" src="{{ $imageUrl }}" alt="{{ e($artist->name) }}">
        <div class="artist-hero-content">
            @if($artist->genre)
                <span class="artist-genre-badge">{{ $artist->genre }}</span>
            @endif
            <h1 class="artist-hero-name">{{ $artist->name }}</h1>

            @if(array_filter($socials))
            <div class="artist-socials">
                @foreach($socials as $platform => $url)
                    @if($url)
                    <a href="{{ $url }}" class="artist-social-link" target="_blank" rel="noopener noreferrer" aria-label="{{ ucfirst($platform) }}">
                        {!! $socialIcons[$platform] !!}
                        <span>{{ ucfirst($platform) }}</span>
                    </a>
                    @endif
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- Bio -->
    @if($artist->bio)
    <section class="artist-bio-section">
        <p class="section-label">Biografia</p>
        <div class="artist-bio-text">{!! $artist->bio !!}</div>
    </section>
    @endif

    <!-- Gallery -->
    @if($artist->images->count())
    <section class="artist-gallery-section">
        <p class="gallery-label">Gallery</p>
        @php
            $coverImg    = $artist->coverImage ?? $artist->images->first();
            $otherImages = $artist->images->filter(fn($img) => $img->id !== $coverImg?->id)->values();
        @endphp
        <div class="gallery-grid">
            @if($coverImg)
            <div class="gallery-item {{ $otherImages->count() ? 'featured' : '' }}">
                <img src="{{ asset($coverImg->img_url) }}" alt="{{ e($artist->name) }}">
            </div>
            @endif
            @foreach($otherImages as $img)
            <div class="gallery-item">
                <img src="{{ asset($img->img_url) }}" alt="{{ e($artist->name) }}">
            </div>
            @endforeach
        </div>
    </section>
    @endif

@endsection

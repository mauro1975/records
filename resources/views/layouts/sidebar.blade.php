<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', config('app.name', 'Laravel'))</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
        
        <style>
            /* Reset basics & Global fonts */
             body { font-family: 'Instrument Sans', sans-serif; }
             
             /* Styles for the complex logo */
             .logo-link {
                 text-decoration: none;
                 color: black;
                 display: inline-block;
             }

             .logo-container {
                 position: relative;
                 width: 300px;
                 height: 60px; 
                 display: flex;
                 align-items: center;
             }

             /* SVG Star Container */
             .star-svg {
                 position: absolute;
                 top: 50%;
                 transform: translateY(-50%);
                 left: 0;
                 width: 40px; /* Even smaller star */
                 height: 40px;
                 z-index: 1; /* Below text */
             }
             
             /* Text container */
             .text-container {
                 position: relative;
                 margin-left: 20px; /* Starts at center of star */
                 z-index: 2; /* On top of star */
                 font-family: 'Arial Black', sans-serif;
                 line-height: 0.9;
                 display: flex;
                 flex-direction: column;
                 pointer-events: none;
                 /* Masking the star behind with a background color instead of text shadow */
                 background-color: #fff;
                 padding-left: 2px; /* Small gap between cut star and text */
             }

             .text-line1 {
                 font-size: 1.5rem;
                 letter-spacing: -1px;
                 color: black;
             }
             
             .text-line2 {
                 font-size: 0.7rem;
                 letter-spacing: 2px;
                 color: black;
                 margin-left: 5px; 
             }

             .nav-link { 
                position: relative;
                text-decoration: none; 
                color: #1b1b18; 
                font-weight: 500; 
                font-size: 0.875rem; 
                padding: 0.5rem 0.75rem; 
             }
             
             .nav-link::after {
                 content: '';
                 position: absolute;
                 bottom: 0;
                 left: 0;
                 width: 100%;
                 height: 0;
                 background-color: black;
                 transition: height 0.3s ease-out;
             }

             .nav-link:hover::after,
             .nav-link.active::after {
                 height: 3px; 
             }

             /* Navbar Grid & Responsive Styles */
             .main-navbar {
                background: #fff; 
                padding: 0.75rem 2rem; 
                display: grid; 
                grid-template-columns: 1fr auto 1fr; 
                align-items: center; 
                box-shadow: 0 1px 3px rgba(0,0,0,0.1); 
                position: sticky; 
                top: 0; 
                z-index: 50;
             }
             
             .nav-menu-wrapper {
                 display: contents; /* Children act as grid items on desktop */
             }

             .nav-links-group {
                display: flex; 
                gap: 1rem; 
                align-items: center; 
                justify-self: center;
             }

             .auth-links-group {
                display: flex; 
                gap: 1rem; 
                align-items: center; 
                justify-self: end;
             }

             .hamburger-btn {
                 display: none;
                 background: none;
                 border: none;
                 cursor: pointer;
                 padding: 5px;
             }
             
             .hamburger-line {
                 display: block;
                 width: 25px;
                 height: 3px;
                 background-color: black;
                 margin: 4px 0;
                 transition: 0.3s;
             }

             @media (max-width: 768px) {
                 .main-navbar {
                     display: flex;
                     flex-wrap: wrap;
                     justify-content: space-between;
                     padding: 0.75rem 1rem;
                 }
                 
                 .hamburger-btn {
                     display: block;
                 }

                 .nav-menu-wrapper {
                     display: none; /* Hidden by default on mobile */
                     width: 100%;
                     flex-direction: column;
                     align-items: center;
                     padding-top: 1rem;
                     border-top: 1px solid #f3f4f6;
                     margin-top: 1rem;
                 }

                 .nav-menu-wrapper.active {
                     display: flex;
                 }

                 .nav-links-group, .auth-links-group {
                     flex-direction: column;
                     width: 100%;
                     gap: 0;
                 }

                 .nav-link {
                     display: block;
                     width: 100%;
                     text-align: center;
                     padding: 1rem 0;
                 }
                 
                 /* Hide the animated line on mobile as it looks weird on full width items */
                 .nav-link::after { display: none; }
                 .nav-link.active { background-color: #f3f4f6; }
             }
        </style>
        @yield('head')
    </head>
    <body class="antialiased min-h-screen" style="background: #f0f0f0; font-family: 'Instrument Sans', sans-serif;">
        <!-- Text-based Navbar for simple navigation -->
        <nav class="main-navbar">
            <a href="{{ url('/') }}" class="logo-link">
                <div class="logo-container">
                    <svg class="star-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">
                        <!-- 
                             Draw the full star:
                             Fill: white
                             Stroke: black
                             The text sitting on top with white text-shadow will "mask" the parts it covers.
                        -->
                        <path d="M50 0 L61 35 L98 35 L68 57 L79 91 L50 70 L21 91 L32 57 L2 35 L39 35 Z" 
                              fill="white" 
                              stroke="black" 
                              stroke-width="3" 
                              stroke-linejoin="round"/>
                    </svg>
                    
                    <div class="text-container">
                        <div class="text-line1">BLACKSTAR</div>
                        <div class="text-line2">RECORDS</div>
                    </div>
                </div>
            </a>

            <!-- Hamburger Button -->
            <button class="hamburger-btn" onclick="document.querySelector('.nav-menu-wrapper').classList.toggle('active')">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>

            <!-- Menu Content (Links + Auth) -->
            <div class="nav-menu-wrapper">
                <div class="nav-links-group">
                    <a href="{{ url('/') }}" class="nav-link {{ Request::is('/') ? 'active' : '' }}">HOME</a>
                    <a href="{{ url('artists') }}" class="nav-link {{ Request::is('artists*') ? 'active' : '' }}">ARTISTI</a>
                    <a href="{{ url('about') }}" class="nav-link {{ Request::is('about') ? 'active' : '' }}">CHI SIAMO</a>
                    <a href="{{ url('contact') }}" class="nav-link {{ Request::is('contact') ? 'active' : '' }}">CONTATTI</a>
                </div>
                
                <!-- <div class="auth-links-group">
                    @auth
                        <a href="{{ route('admin.contacts.index') }}" class="nav-link">Admin</a>
                    @else
                        <a href="{{ route('admin.login') }}" class="nav-link">Admin</a>
                    @endauth
                </div> -->
            </div>
        </nav>

        <div class="main-content" style="min-height: 80vh;">
            @yield('content')
        </div>

        <footer style="background-color: #111; color: #fff; padding: 4rem 2rem; border-top: 1px solid #333;">
            <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 3rem;">
                
                <!-- 1. Logo & Socials -->
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <!-- Footer branding (Simplified Negative Version) -->
                    <a href="{{ url('/') }}" style="text-decoration: none; display: flex; align-items: center; gap: 15px;">
                        <svg width="50" height="50" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                             <path d="M50 0 L61 35 L98 35 L68 57 L79 91 L50 70 L21 91 L32 57 L2 35 L39 35 Z" 
                                   fill="none" 
                                   stroke="white" 
                                   stroke-width="4" 
                                   stroke-linejoin="round"/>
                        </svg>
                        <div style="display: flex; flex-direction: column; font-family: 'Arial Black', sans-serif; line-height: 0.9;">
                            <span style="font-size: 1.25rem; letter-spacing: -1px; color: white;">BLACKSTAR</span>
                            <span style="font-size: 0.6rem; letter-spacing: 2px; color: #888; margin-left: 2px; margin-top: 2px;">RECORDS</span>
                        </div>
                    </a>

                    <p style="color: #666; font-size: 0.875rem; max-width: 250px;">
                        Promuoviamo il talento e la passione per la musica in tutto il mondo.
                    </p>

                    <div style="display: flex; gap: 1rem;">
                        <!-- Facebook -->
                        <a href="#" style="color: white; transition: 0.3s;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385h-3.047v-3.47h3.047v-2.641c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953h-1.514c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385c5.737-.9 10.125-5.864 10.125-11.854z"/></svg>
                        </a>
                        <!-- Instagram -->
                        <a href="#" style="color: white; transition: 0.3s;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <!-- Twitter/X -->
                        <a href="#" style="color: white; transition: 0.3s;">
                             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        <!-- TikTok -->
                        <a href="#" style="color: white; transition: 0.3s;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.79 1.52V6.75a4.85 4.85 0 0 1-1.02-.06z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 2. Useful Links -->
                <div>
                    <h3 style="font-size: 1rem; font-weight: bold; margin-bottom: 1.5rem; text-transform: uppercase; color: #fff; letter-spacing: 1px;">Link Utili</h3>
                    <ul style="list-style: none; padding: 0; display: grid; gap: 0.75rem;">
                        <li><a href="{{ url('/') }}" style="color: #888; text-decoration: none; transition: 0.3s;" onmouseover="this.style.color='white'" onmouseout="this.style.color='#888'">Home</a></li>
                        <li><a href="{{ url('artists') }}" style="color: #888; text-decoration: none; transition: 0.3s;" onmouseover="this.style.color='white'" onmouseout="this.style.color='#888'">Artisti</a></li>
                        <li><a href="{{ url('about') }}" style="color: #888; text-decoration: none; transition: 0.3s;" onmouseover="this.style.color='white'" onmouseout="this.style.color='#888'">Chi Siamo</a></li>
                        <li><a href="{{ url('contact') }}" style="color: #888; text-decoration: none; transition: 0.3s;" onmouseover="this.style.color='white'" onmouseout="this.style.color='#888'">Contatti</a></li>
                        <li><a href="#" style="color: #888; text-decoration: none; transition: 0.3s;" onmouseover="this.style.color='white'" onmouseout="this.style.color='#888'">Privacy Policy</a></li>
                        <li><a href="{{ route('cookies') }}" style="color: #888; text-decoration: none; transition: 0.3s;" onmouseover="this.style.color='white'" onmouseout="this.style.color='#888'">Cookie Policy</a></li>
                    </ul>
                </div>

                <!-- 3. Contacts -->
                <div>
                    <h3 style="font-size: 1rem; font-weight: bold; margin-bottom: 1.5rem; text-transform: uppercase; color: #fff; letter-spacing: 1px;">Contatti</h3>
                    <div style="color: #888; line-height: 1.8; font-size: 0.95rem;">
                        <p style="margin-bottom: 0.5rem;"><strong style="color: #fff;">Blackstar Records</strong></p>
                        <!-- <p>Via della Musica, 42</p>
                        <p>20121 Milano (MI)</p>
                        <p>Italia</p>
                        
                        <p style="margin-top: 1.5rem; display: flex; align-items: center; gap: 10px;">
                            <span style="color: #fff;">Email:</span> info@blackstar.com
                        </p>
                        <p style="display: flex; align-items: center; gap: 10px;">
                             <span style="color: #fff;">Tel:</span> +39 02 555 1234
                        </p> -->
                    </div>
                </div>

            </div>
            
            <!-- Copyright -->
            <div style="max-width: 1200px; margin: 3rem auto 0; padding-top: 2rem; border-top: 1px solid #222; text-align: center; color: #444; font-size: 0.8rem;">
                &copy; {{ date('Y') }} Blackstar Records. All rights reserved.
            </div>
        </footer>

        @yield('scripts')

        <!-- Analytics tracker (loads and self-initiates if cookies already accepted) -->
        <script src="{{ asset('js/tracker.js') }}" defer></script>

        <!-- Cookie Consent Banner -->
        <div id="cookie-banner" style="display:none; position:fixed; bottom:0; left:0; right:0; z-index:9999; background:#111; color:#ccc; padding:1.25rem 2rem; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:1rem; border-top:1px solid #333; font-size:0.875rem;">
            <p style="margin:0; flex:1; min-width:220px;">
                Questo sito utilizza cookie tecnici per garantirne il corretto funzionamento.
                <a href="{{ route('cookies') }}" style="color:#fff; text-decoration:underline; margin-left:4px;">Scopri di più</a>
            </p>
            <div style="display:flex; gap:0.75rem; flex-shrink:0;">
                <button onclick="acceptCookies()" style="background:#fff; color:#111; border:none; padding:0.5rem 1.5rem; font-size:0.875rem; font-weight:600; cursor:pointer; border-radius:2px; transition:0.2s;">Accetta</button>
                <button onclick="declineCookies()" style="background:transparent; color:#888; border:1px solid #444; padding:0.5rem 1.25rem; font-size:0.875rem; cursor:pointer; border-radius:2px; transition:0.2s;">Solo tecnici</button>
            </div>
        </div>
        <script>
            (function() {
                var banner = document.getElementById('cookie-banner');
                if (!localStorage.getItem('cookies_choice')) {
                    banner.style.display = 'flex';
                }
            })();
            function acceptCookies() {
                localStorage.setItem('cookies_choice', 'accepted');
                document.getElementById('cookie-banner').style.display = 'none';
                if (typeof window.initTracker === 'function') {
                    window.initTracker();
                }
            }
            function declineCookies() {
                localStorage.setItem('cookies_choice', 'technical');
                document.getElementById('cookie-banner').style.display = 'none';
            }
        </script>
    </body>
</html>

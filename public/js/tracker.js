/**
 * Blackstar Records — First-party analytics tracker
 * Runs only when localStorage.cookies_choice === 'accepted'
 */
(function () {
    'use strict';

    // ── helpers ────────────────────────────────────────────────────────────────

    function getCookiesChoice() {
        return localStorage.getItem('cookies_choice');
    }

    function generateToken() {
        // crypto.randomUUID fallback for older browsers
        if (typeof crypto !== 'undefined' && crypto.randomUUID) {
            return crypto.randomUUID().replace(/-/g, '');
        }
        return Array.from(crypto.getRandomValues(new Uint8Array(32)))
            .map(b => b.toString(16).padStart(2, '0'))
            .join('');
    }

    function getSessionToken() {
        let token = sessionStorage.getItem('_bsr_session');
        if (!token) {
            token = generateToken();
            sessionStorage.setItem('_bsr_session', token);
        }
        return token;
    }

    function send(endpoint, payload) {
        const url = '/api/track/' + endpoint;
        // Use sendBeacon for leave events so they fire reliably during unload
        if (navigator.sendBeacon) {
            const blob = new Blob([JSON.stringify(payload)], { type: 'application/json' });
            navigator.sendBeacon(url, blob);
        } else {
            fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
                keepalive: true
            }).catch(function () {});
        }
    }

    // ── device / browser detection ─────────────────────────────────────────────

    function getDeviceType() {
        var ua = navigator.userAgent;
        if (/Mobi|Android|iPhone|iPod/i.test(ua)) return 'mobile';
        if (/iPad|Tablet/i.test(ua)) return 'tablet';
        return 'desktop';
    }

    function getOS() {
        var ua = navigator.userAgent;
        if (/Windows/i.test(ua)) return 'Windows';
        if (/Mac OS X/i.test(ua)) return 'macOS';
        if (/Linux/i.test(ua)) return 'Linux';
        if (/Android/i.test(ua)) return 'Android';
        if (/iPhone|iPad|iPod/i.test(ua)) return 'iOS';
        return 'Unknown';
    }

    function getBrowser() {
        var ua = navigator.userAgent;
        if (/Edg\//i.test(ua)) return 'Edge';
        if (/OPR\//i.test(ua)) return 'Opera';
        if (/Chrome\//i.test(ua)) return 'Chrome';
        if (/Safari\//i.test(ua) && !/Chrome/i.test(ua)) return 'Safari';
        if (/Firefox\//i.test(ua)) return 'Firefox';
        return 'Unknown';
    }

    // ── geo lookup (free, client-side, no PII in request) ──────────────────────

    function fetchGeo(callback) {
        fetch('https://ip-api.com/json/?fields=country,regionName')
            .then(function (r) { return r.json(); })
            .then(function (data) {
                callback(data.country || null, data.regionName || null);
            })
            .catch(function () { callback(null, null); });
    }

    // ── scroll tracking ────────────────────────────────────────────────────────

    var maxScrollPct = 0;

    function updateScroll() {
        var scrolled = window.scrollY + window.innerHeight;
        var total = document.documentElement.scrollHeight;
        if (total > 0) {
            var pct = Math.round((scrolled / total) * 100);
            if (pct > maxScrollPct) maxScrollPct = Math.min(pct, 100);
        }
    }

    // ── performance metrics ────────────────────────────────────────────────────

    function collectPerformance(sessionToken) {
        if (!window.performance || !window.performance.timing) return;
        var t = window.performance.timing;
        var loadTime    = t.loadEventEnd - t.navigationStart;
        var ttfb        = t.responseStart - t.navigationStart;
        var domInteract = t.domInteractive - t.navigationStart;

        // Only send if values are sane (page fully loaded)
        if (loadTime <= 0) return;

        send('performance', {
            session_token:      sessionToken,
            url:                window.location.href,
            load_time_ms:       loadTime,
            ttfb_ms:            ttfb,
            dom_interactive_ms: domInteract
        });
    }

    // ── JS error tracking ──────────────────────────────────────────────────────

    function setupErrorTracking(sessionToken) {
        window.addEventListener('error', function (e) {
            send('performance', {
                session_token: sessionToken,
                url:           window.location.href,
                js_error:      (e.message || 'Unknown error') + ' [' + (e.filename || '') + ':' + (e.lineno || 0) + ']'
            });
        });
    }

    // ── click event tracking ───────────────────────────────────────────────────

    function setupClickTracking(sessionToken) {
        document.addEventListener('click', function (e) {
            var target = e.target;
            // Walk up to find an <a> or use the actual element
            while (target && target !== document.body) {
                if (target.tagName === 'A' || target.tagName === 'BUTTON') break;
                target = target.parentElement;
            }
            if (!target) return;

            var element = (target.tagName || '') +
                (target.id ? '#' + target.id : '') +
                (target.className && typeof target.className === 'string'
                    ? '.' + target.className.trim().split(/\s+/).join('.')
                    : '');

            send('event', {
                session_token: sessionToken,
                event_type:    'click',
                element:       element.substring(0, 500),
                url:           window.location.href,
                meta:          target.href ? { href: target.href.substring(0, 300) } : null
            });
        }, { passive: true });
    }

    // ── main init ──────────────────────────────────────────────────────────────

    function initTracker() {
        if (getCookiesChoice() !== 'accepted') return;

        var sessionToken = getSessionToken();
        var pageStart    = Date.now();

        // Register page view immediately
        send('pageview', {
            session_token: sessionToken,
            url:           window.location.href,
            title:         document.title,
            referrer:      document.referrer || null
        });

        // Collect geo then send session data
        fetchGeo(function (country, region) {
            send('session', {
                session_token: sessionToken,
                country:       country,
                region:        region,
                device_type:   getDeviceType(),
                os:            getOS(),
                browser:       getBrowser(),
                screen_width:  screen.width,
                screen_height: screen.height,
                language:      (navigator.language || navigator.userLanguage || '').substring(0, 20)
            });
        });

        // Scroll tracking
        window.addEventListener('scroll', updateScroll, { passive: true });

        // Page leave — send time-on-page + scroll depth
        window.addEventListener('pagehide', function () {
            send('pageleave', {
                session_token:        sessionToken,
                url:                  window.location.href,
                time_on_page_seconds: Math.round((Date.now() - pageStart) / 1000),
                scroll_depth_pct:     maxScrollPct
            });
        });

        // Performance (wait for load to finish)
        if (document.readyState === 'complete') {
            setTimeout(function () { collectPerformance(sessionToken); }, 0);
        } else {
            window.addEventListener('load', function () {
                setTimeout(function () { collectPerformance(sessionToken); }, 0);
            });
        }

        // JS error tracking
        setupErrorTracking(sessionToken);

        // Click tracking
        setupClickTracking(sessionToken);
    }

    // ── auto-start if already accepted ────────────────────────────────────────
    if (getCookiesChoice() === 'accepted') {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initTracker);
        } else {
            initTracker();
        }
    }

    // Expose so cookie banner can call initTracker() on accept
    window.initTracker = initTracker;
})();

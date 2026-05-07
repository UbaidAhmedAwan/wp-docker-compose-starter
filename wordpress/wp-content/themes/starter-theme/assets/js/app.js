/**
 * Starter Theme — frontend JS.
 * Kept tiny on purpose. Add your build step (Vite, esbuild, etc.) when needed.
 */
(function () {
    'use strict';

    // External link hardening: open in new tab + add rel attrs for safety.
    document.addEventListener('DOMContentLoaded', function () {
        var host = window.location.hostname;
        var links = document.querySelectorAll('a[href^="http"]');

        links.forEach(function (a) {
            try {
                var url = new URL(a.href);
                if (url.hostname && url.hostname !== host) {
                    a.setAttribute('target', '_blank');
                    a.setAttribute('rel', 'noopener noreferrer');
                }
            } catch (_) {
                // Ignore malformed URLs.
            }
        });

        // Smooth-scroll for in-page anchor links.
        document.querySelectorAll('a[href^="#"]').forEach(function (a) {
            a.addEventListener('click', function (e) {
                var id = a.getAttribute('href');
                if (!id || id === '#') return;
                var target = document.querySelector(id);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    });
})();

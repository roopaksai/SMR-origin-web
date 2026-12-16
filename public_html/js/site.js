/* SMR Agro Nutrients - small progressive enhancements. No dependencies. */
(function () {
    'use strict';

    var header = document.getElementById('site-header');
    var toggle = document.getElementById('nav-toggle');

    /* --- Hero carousel + parallax ---------------------------------------- */
    var hero = document.getElementById('hero');
    var heroMedia = hero ? hero.querySelector('.hero__media') : null;
    var heroImages = heroMedia ? Array.prototype.slice.call(heroMedia.querySelectorAll('img')) : [];
    var heroPrevBtn = hero ? hero.querySelector('.hero__nav--prev') : null;
    var heroNextBtn = hero ? hero.querySelector('.hero__nav--next') : null;
    var heroIndex = 0;
    var heroTimer = null;
    var HERO_INTERVAL = 6000; // ms

    function heroShow(next) {
        heroIndex = (next + heroImages.length) % heroImages.length;
        heroImages.forEach(function (img, i) {
            img.classList.toggle('is-active', i === heroIndex);
        });
        // Parallax offset: shift images slightly based on index for depth feel
        if (heroMedia) {
            heroMedia.style.transform = 'translateX(' + (-heroIndex * 100) + '%)';
        }
    }

    function heroNext() { heroShow(heroIndex + 1); }
    function heroPrev() { heroShow(heroIndex - 1); }

    function heroStart() {
        if (heroImages.length <= 1) { return; }
        heroTimer = setInterval(heroNext, HERO_INTERVAL);
    }

    function heroStop() {
        if (heroTimer) { clearInterval(heroTimer); heroTimer = null; }
    }

    if (hero && heroImages.length > 1) {
        heroShow(0);
        heroStart();

        // Arrow navigation
        if (heroPrevBtn) {
            heroPrevBtn.addEventListener('click', function () {
                heroStop();
                heroPrev();
                heroStart();
            });
        }
        if (heroNextBtn) {
            heroNextBtn.addEventListener('click', function () {
                heroStop();
                heroNext();
                heroStart();
            });
        }

        // Pause on hover/focus
        hero.addEventListener('mouseenter', heroStop);
        hero.addEventListener('mouseleave', heroStart);
        hero.addEventListener('focusin', heroStop);
        hero.addEventListener('focusout', heroStart);

        // Parallax on scroll (respects prefers-reduced-motion)
        var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!prefersReduced) {
            window.addEventListener('scroll', function () {
                var rect = hero.getBoundingClientRect();
                var viewportHeight = window.innerHeight;
                if (rect.bottom < 0 || rect.top > viewportHeight) { return; }
                var progress = 1 - (rect.top / viewportHeight); // 0..1 as hero passes
                var y = Math.round(progress * 120); // max 120px shift
                heroMedia.style.transform = 'translateX(' + (-heroIndex * 100) + '%) translateY(' + y + 'px)';
            }, { passive: true });
        }
    }

    /* --- Mobile menu ------------------------------------------------------ */
    if (header && toggle) {
        toggle.addEventListener('click', function () {
            var open = header.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        });

        // A link tap should close the mobile panel.
        header.addEventListener('click', function (event) {
            if (event.target.closest('.nav a') && header.classList.contains('is-open')) {
                header.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-label', 'Open menu');
            }
        });
    }

    /* --- Sticky header shadow --------------------------------------------- */
    if (header) {
        var onScroll = function () {
            header.classList.toggle('is-stuck', window.scrollY > 8);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* --- Dropdowns: one open at a time, close on outside click ------------- */
    var drops = document.querySelectorAll('.nav-drop');

    Array.prototype.forEach.call(drops, function (drop) {
        drop.addEventListener('toggle', function () {
            if (!drop.open) { return; }
            Array.prototype.forEach.call(drops, function (other) {
                if (other !== drop) { other.open = false; }
            });
        });
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.nav-drop')) {
            Array.prototype.forEach.call(drops, function (drop) { drop.open = false; });
        }
    });

    /* --- Product search --------------------------------------------------- */
    var search = document.getElementById('product-search');
    var grid = document.getElementById('product-grid');
    var noResults = document.getElementById('no-results');

    if (search && grid) {
        var cards = Array.prototype.slice.call(grid.querySelectorAll('[data-name]'));

        var filter = function () {
            var term = search.value.trim().toLowerCase();
            var shown = 0;

            cards.forEach(function (card) {
                var match = term === '' || (card.getAttribute('data-name') || '').indexOf(term) !== -1;
                card.hidden = !match;
                if (match) { shown += 1; }
            });

            if (noResults) {
                noResults.classList.toggle('is-visible', shown === 0);
            }
            grid.hidden = shown === 0;
        };

        search.addEventListener('input', filter);

        if (noResults) {
            noResults.addEventListener('click', function (event) {
                if (!event.target.closest('a')) { return; }
                search.value = '';
                filter();
            });
        }

        var params = new URLSearchParams(window.location.search || '');
        var q = params.get('q');
        if (q) {
            search.value = q;
            filter();
        }
        if (window.location.hash === '#product-search') {
            search.focus();
        }
    } else if (search && !grid) {
        // no grid on this page; ignore
    }

    /* --- Gallery lightbox ------------------------------------------------- */
    var gallery = document.getElementById('gallery');

    if (gallery && typeof HTMLDialogElement === 'function') {
        var links = Array.prototype.slice.call(gallery.querySelectorAll('a[data-caption]'));
        if (links.length === 0) { return; }

        var dialog = document.createElement('dialog');
        dialog.className = 'lightbox';
        dialog.setAttribute('aria-label', 'Photo viewer');
        dialog.innerHTML =
            '<div class="lightbox__figure">' +
            '<button type="button" class="lightbox__close" aria-label="Close photo viewer">' +
            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg></button>' +
            '<img class="lightbox__img" alt="">' +
            '<p class="lightbox__cap"></p>' +
            '<button type="button" class="lightbox__nav lightbox__nav--prev" aria-label="Previous photo">' +
            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg></button>' +
            '<button type="button" class="lightbox__nav lightbox__nav--next" aria-label="Next photo">' +
            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></button>' +
            '</div>';
        document.body.appendChild(dialog);

        var img = dialog.querySelector('.lightbox__img');
        var cap = dialog.querySelector('.lightbox__cap');
        var index = 0;

        var show = function (next) {
            index = (next + links.length) % links.length;
            var link = links[index];
            img.src = link.getAttribute('href');
            img.alt = link.querySelector('img') ? link.querySelector('img').alt : '';
            cap.textContent = link.getAttribute('data-caption') || '';
        };

        links.forEach(function (link, i) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                show(i);
                dialog.showModal();
            });
        });

        dialog.querySelector('.lightbox__close').addEventListener('click', function () { dialog.close(); });
        dialog.querySelector('.lightbox__nav--prev').addEventListener('click', function () { show(index - 1); });
        dialog.querySelector('.lightbox__nav--next').addEventListener('click', function () { show(index + 1); });

        dialog.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft') { event.preventDefault(); show(index - 1); }
            if (event.key === 'ArrowRight') { event.preventDefault(); show(index + 1); }
        });

        // Clicking the empty area around the photo closes it.
        dialog.addEventListener('click', function (event) {
            if (event.target === dialog) { dialog.close(); }
        });
    }
})();

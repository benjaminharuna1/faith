(function () {
    'use strict';

    /* ---------------- Mobile menu ---------------- */
    var menuBtn = document.querySelector('[data-mobile-menu-toggle]');
    var mobileNav = document.getElementById('mobile-nav');

    if (menuBtn && mobileNav) {
        menuBtn.addEventListener('click', function () {
            var open = mobileNav.classList.toggle('open');
            menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        mobileNav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mobileNav.classList.remove('open');
                menuBtn.setAttribute('aria-expanded', 'false');
            });
        });
    }

    /* ---------------- Image carousels (hero + feature sliders) ---------------- */
    document.querySelectorAll('section').forEach(function (section) {
        var imgs = Array.prototype.slice.call(section.querySelectorAll('img')).filter(function (img) {
            var cls = img.getAttribute('class') || '';
            return cls.indexOf('transition-opacity') !== -1 &&
                (cls.indexOf('opacity-0') !== -1 || cls.indexOf('opacity-100') !== -1);
        });

        if (imgs.length < 2) {
            return;
        }

        var groups = new Map();

        imgs.forEach(function (img) {
            var cls = img.getAttribute('class') || '';
            var durMatch = cls.match(/duration-\d+/);
            var dur = durMatch ? durMatch[0] : 'duration-1000';
            var parent = img.parentElement;
            var key = dur + '::' + (parent ? Array.prototype.indexOf.call(parent.children, img) >= 0 : true);

            if (!groups.has(dur)) {
                groups.set(dur, { parent: parent, slides: [] });
            }

            var group = groups.get(dur);
            if (group.parent === parent) {
                group.slides.push(img);
            }
        });

        groups.forEach(function (group) {
            var slides = group.slides;

            if (slides.length < 2) {
                return;
            }

            var dots = Array.prototype.slice.call(section.querySelectorAll('button[aria-label^="Go to slide"]'));
            var prev = section.querySelector('button[aria-label="Previous image"]');
            var next = section.querySelector('button[aria-label="Next image"]');

            var activeDotClass = '';
            var inactiveDotClass = '';

            if (dots.length) {
                var activeDot = dots.find(function (dot) { return /\bw-6\b/.test(dot.className); });
                var inactiveDot = dots.find(function (dot) { return !/\bw-6\b/.test(dot.className); });
                activeDotClass = (activeDot || dots[0]).className;
                inactiveDotClass = (inactiveDot || dots[0]).className;
            }

            var current = slides.findIndex(function (slide) { return slide.classList.contains('opacity-100'); });
            if (current < 0) { current = 0; }

            function show(index) {
                current = (index + slides.length) % slides.length;

                slides.forEach(function (slide, i) {
                    slide.classList.toggle('opacity-100', i === current);
                    slide.classList.toggle('opacity-0', i !== current);
                });

                if (dots.length) {
                    dots.forEach(function (dot, i) {
                        dot.className = (i === current && activeDotClass) ? activeDotClass : inactiveDotClass;
                    });
                }
            }

            var timer = null;

            function restart() {
                if (timer) { clearInterval(timer); }
                timer = setInterval(function () { show(current + 1); }, 5000);
            }

            show(current);
            restart();

            dots.forEach(function (dot, i) {
                dot.addEventListener('click', function () {
                    show(i);
                    restart();
                });
            });

            if (prev) {
                prev.addEventListener('click', function () {
                    show(current - 1);
                    restart();
                });
            }

            if (next) {
                next.addEventListener('click', function () {
                    show(current + 1);
                    restart();
                });
            }

            section.addEventListener('mouseenter', function () {
                if (timer) { clearInterval(timer); }
                timer = null;
            });

            section.addEventListener('mouseleave', restart);

            slides.forEach(function (slide) {
                slide.addEventListener('touchstart', function () {
                    if (timer) { clearInterval(timer); }
                    timer = null;
                }, { passive: true });
            });
        });
    });

    /* ---------------- Gallery filter ---------------- */
    var filterBtns = document.querySelectorAll('[data-gallery-filter]');
    var galleryItems = document.querySelectorAll('[data-gallery-item]');

    if (filterBtns.length && galleryItems.length) {
        var activeBtnClass = filterBtns[0].className;
        var inactiveBtnClass = filterBtns[1] ? filterBtns[1].className : filterBtns[0].className;

        filterBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                filterBtns.forEach(function (b) {
                    b.className = b === btn ? activeBtnClass : inactiveBtnClass;
                });

                var cat = btn.getAttribute('data-gallery-filter');

                galleryItems.forEach(function (item) {
                    var visible = cat === 'all' || item.getAttribute('data-category') === cat;
                    item.style.display = visible ? '' : 'none';
                });
            });
        });
    }

    /* ---------------- Gallery lightbox ---------------- */
    var lightbox = document.getElementById('lightbox');

    if (lightbox && galleryItems.length) {
        var lightboxImg = lightbox.querySelector('img');
        var lightboxCaption = lightbox.querySelector('.lightbox-caption');

        function closeLightbox() {
            lightbox.classList.remove('open');
            document.body.style.overflow = '';
        }

        galleryItems.forEach(function (item) {
            item.addEventListener('click', function () {
                var img = item.querySelector('img');
                var title = item.getAttribute('data-title') || (img ? img.alt : '');

                lightboxImg.src = item.getAttribute('data-full') || (img ? img.src : '');
                lightboxImg.alt = title;

                if (lightboxCaption) {
                    lightboxCaption.textContent = title;
                }

                lightbox.classList.add('open');
                document.body.style.overflow = 'hidden';
            });
        });

        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox || event.target.closest('[data-lightbox-close]')) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeLightbox();
            }
        });
    }

    /* ---------------- Contact form switcher ---------------- */
    var contactRoot = document.getElementById('contact-forms');
    var optionBtns = document.querySelectorAll('[data-contact-tab]');
    var panels = document.querySelectorAll('[data-contact-panel]');
    var placeholder = document.querySelector('[data-contact-placeholder]');

    function activateContactTab(type) {
        optionBtns.forEach(function (btn) {
            btn.classList.toggle('active', btn.getAttribute('data-contact-tab') === type);
        });

        var found = false;

        panels.forEach(function (panel) {
            var isActive = panel.getAttribute('data-contact-panel') === type;
            panel.classList.toggle('active', isActive);
            if (isActive) { found = true; }
        });

        if (placeholder) {
            placeholder.style.display = found ? 'none' : '';
        }

        if (type) {
            try {
                var url = new URL(window.location.href);
                url.searchParams.set('form', type);
                url.hash = 'contact-forms';
                window.history.replaceState(null, '', url.pathname + url.search + url.hash);
            } catch (e) { /* noop */ }
        }
    }

    if (contactRoot && panels.length) {
        var validTypes = Array.prototype.map.call(panels, function (panel) {
            return panel.getAttribute('data-contact-panel');
        });

        var initial = contactRoot.getAttribute('data-active-form') || '';
        activateContactTab(validTypes.indexOf(initial) !== -1 ? initial : '');

        optionBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var type = btn.getAttribute('data-contact-tab');
                activateContactTab(type);

                var panel = document.querySelector('[data-contact-panel="' + type + '"]');
                if (panel) {
                    panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });
        });
    }

    /* ---------------- Donation amount presets ---------------- */
    document.querySelectorAll('[data-amount-preset]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var amountInput = document.getElementById('donation-amount');

            if (!amountInput) { return; }

            amountInput.value = btn.getAttribute('data-amount-preset');
            amountInput.dispatchEvent(new Event('input', { bubbles: true }));
            amountInput.focus();
        });
    });

    /* ---------------- Flash messages ---------------- */
    document.querySelectorAll('.flash').forEach(function (flash) {
        var closeBtn = flash.querySelector('[data-flash-close]');

        if (closeBtn) {
            closeBtn.addEventListener('click', function () { flash.remove(); });
        }

        setTimeout(function () {
            if (flash.parentNode) { flash.remove(); }
        }, 8000);
    });
})();

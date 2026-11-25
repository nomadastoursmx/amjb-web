/* ==========================================================================
   AMJB — Interacciones del sitio
   ========================================================================== */

(function () {
    'use strict';

    var doc = document;
    var root = doc.documentElement;
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    root.classList.add('js');

    /* ----------------------------------------------------------------------
       Navegación móvil
       ---------------------------------------------------------------------- */

    var nav = doc.getElementById('primary-nav');
    var navToggle = doc.getElementById('nav-toggle');
    var header = doc.getElementById('site-header');

    function closeNav() {
        if (!nav || !navToggle) {
            return;
        }
        nav.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.setAttribute('aria-label', 'Abrir menú');
        doc.body.classList.remove('is-locked');
    }

    if (nav && navToggle) {
        navToggle.addEventListener('click', function () {
            var isOpen = nav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            navToggle.setAttribute('aria-label', isOpen ? 'Cerrar menú' : 'Abrir menú');
            doc.body.classList.toggle('is-locked', isOpen);
        });

        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 1024) {
                    closeNav();
                }
            });
        });

        doc.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeNav();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 1024) {
                closeNav();
            }
        });
    }

    /* ----------------------------------------------------------------------
       Submenús en móvil
       ---------------------------------------------------------------------- */

    doc.querySelectorAll('.nav__sub-toggle').forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            var item = toggle.closest('.nav__item');
            if (!item) {
                return;
            }
            var isOpen = item.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });

    /* ----------------------------------------------------------------------
       Cabecera al hacer scroll + progreso de lectura
       ---------------------------------------------------------------------- */

    var progress = doc.getElementById('scroll-progress');
    var toTop = doc.getElementById('to-top');
    var lastScroll = 0;
    var ticking = false;

    function onScroll() {
        var scrollY = window.scrollY || window.pageYOffset;

        if (header) {
            header.classList.toggle('is-scrolled', scrollY > 12);
        }

        if (toTop) {
            toTop.classList.toggle('is-visible', scrollY > 600);
        }

        if (progress) {
            var docHeight = doc.documentElement.scrollHeight - window.innerHeight;
            var ratio = docHeight > 0 ? Math.min(1, scrollY / docHeight) : 0;
            progress.style.width = (ratio * 100).toFixed(2) + '%';
        }

        lastScroll = scrollY;
        ticking = false;
    }

    window.addEventListener('scroll', function () {
        if (!ticking) {
            window.requestAnimationFrame(onScroll);
            ticking = true;
        }
    }, { passive: true });

    onScroll();

    if (toTop) {
        toTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        });
    }

    /* ----------------------------------------------------------------------
       Aparición de elementos
       ---------------------------------------------------------------------- */

    var revealItems = doc.querySelectorAll('[data-reveal]');

    if (revealItems.length) {
        revealItems.forEach(function (item) {
            var siblings = Array.prototype.filter.call(
                item.parentNode.children,
                function (child) { return child.hasAttribute('data-reveal'); }
            );
            var index = siblings.indexOf(item);
            if (index > 0) {
                item.style.setProperty('--reveal-delay', Math.min(index * 0.07, 0.35) + 's');
            }
        });

        if ('IntersectionObserver' in window && !reduceMotion) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

            revealItems.forEach(function (item) { observer.observe(item); });
        } else {
            revealItems.forEach(function (item) { item.classList.add('is-visible'); });
        }
    }

    /* ----------------------------------------------------------------------
       Contadores
       ---------------------------------------------------------------------- */

    var counters = doc.querySelectorAll('[data-count]');

    function animateCounter(element) {
        var target = parseInt(element.getAttribute('data-count'), 10);
        if (isNaN(target)) {
            return;
        }

        var duration = 1400;
        var start = null;

        function step(timestamp) {
            if (!start) {
                start = timestamp;
            }
            var progressValue = Math.min((timestamp - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progressValue, 3);
            var current = Math.round(target * eased);
            element.textContent = current.toLocaleString('es-MX');

            if (progressValue < 1) {
                window.requestAnimationFrame(step);
            }
        }

        window.requestAnimationFrame(step);
    }

    if (counters.length) {
        if ('IntersectionObserver' in window && !reduceMotion) {
            var counterObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        counterObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });

            counters.forEach(function (counter) { counterObserver.observe(counter); });
        } else {
            counters.forEach(function (counter) {
                var target = parseInt(counter.getAttribute('data-count'), 10);
                if (!isNaN(target)) {
                    counter.textContent = target.toLocaleString('es-MX');
                }
            });
        }
    }

    /* ----------------------------------------------------------------------
       Galería con lightbox
       ---------------------------------------------------------------------- */

    var galleryLinks = doc.querySelectorAll('[data-lightbox]');

    if (galleryLinks.length) {
        var dialog = null;

        function buildDialog() {
            dialog = doc.createElement('dialog');
            dialog.className = 'lightbox';
            dialog.setAttribute('aria-label', 'Imagen ampliada');
            dialog.innerHTML = '<button type="button" class="lightbox__close" aria-label="Cerrar imagen">&times;</button>' +
                '<img alt="">' +
                '<p class="lightbox__caption"></p>';
            doc.body.appendChild(dialog);

            dialog.querySelector('.lightbox__close').addEventListener('click', function () {
                dialog.close();
            });

            dialog.addEventListener('click', function (event) {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
        }

        galleryLinks.forEach(function (link) {
            link.addEventListener('click', function (event) {
                if (!('showModal' in doc.createElement('dialog'))) {
                    return;
                }

                event.preventDefault();

                if (!dialog) {
                    buildDialog();
                }

                var image = dialog.querySelector('img');
                var caption = dialog.querySelector('.lightbox__caption');
                image.src = link.getAttribute('href');
                image.alt = link.getAttribute('data-caption') || '';
                caption.textContent = link.getAttribute('data-caption') || '';

                if (typeof dialog.showModal === 'function') {
                    dialog.showModal();
                }
            });
        });
    }

    /* ----------------------------------------------------------------------
       Filtro de noticias
       ---------------------------------------------------------------------- */

    var filterButtons = doc.querySelectorAll('[data-filter]');

    if (filterButtons.length) {
        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                var filter = button.getAttribute('data-filter');

                filterButtons.forEach(function (other) {
                    other.classList.toggle('is-active', other === button);
                    other.setAttribute('aria-pressed', other === button ? 'true' : 'false');
                });

                doc.querySelectorAll('[data-category]').forEach(function (card) {
                    var category = card.getAttribute('data-category');
                    var show = filter === 'todas' || category === filter;
                    card.hidden = !show;
                });
            });
        });
    }

    /* ----------------------------------------------------------------------
       Preselección del asunto desde la URL
       ---------------------------------------------------------------------- */

    var asuntoSelect = doc.getElementById('asunto');

    if (asuntoSelect) {
        var asuntoParam = new URLSearchParams(window.location.search).get('asunto');
        if (asuntoParam) {
            Array.prototype.forEach.call(asuntoSelect.options, function (option) {
                if (option.value === asuntoParam) {
                    asuntoSelect.value = asuntoParam;
                }
            });
        }
    }

    /* ----------------------------------------------------------------------
       Formulario estático (GitHub Pages + Web3Forms)
       ---------------------------------------------------------------------- */

    var staticForm = doc.querySelector('[data-static-form]');

    if (staticForm) {
        staticForm.addEventListener('submit', function (event) {
            var key = staticForm.querySelector('input[name="access_key"]');

            if (!key || !key.value.trim()) {
                event.preventDefault();
                var alertBox = doc.getElementById('static-form-alert');
                if (alertBox) {
                    alertBox.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
                }
            }
        });
    }

    /* ----------------------------------------------------------------------
       Año dinámico (por si el sitio se publica sin PHP)
       ---------------------------------------------------------------------- */

    doc.querySelectorAll('[data-year]').forEach(function (element) {
        element.textContent = new Date().getFullYear();
    });
}());

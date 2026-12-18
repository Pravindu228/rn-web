import './bootstrap';
import 'bootstrap';

/* ---------- Site-wide UI: sticky nav, scroll reveal, counters, back-to-top ---------- */
document.addEventListener('DOMContentLoaded', () => {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const nav = document.querySelector('[data-rn-nav]');
    const topBtn = document.querySelector('[data-back-to-top]');
    const onScroll = () => {
        const y = window.scrollY;
        if (nav) nav.classList.toggle('is-scrolled', y > 24);
        if (topBtn) topBtn.classList.toggle('is-visible', y > 700);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    if (topBtn) {
        topBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }));
    }

    // Close the mobile menu after picking a link
    const collapseEl = document.getElementById('mainNav');
    if (collapseEl) {
        collapseEl.querySelectorAll('a.nav-link:not(.calc-main-link), .calc-dropdown-link').forEach((link) => {
            link.addEventListener('click', () => {
                if (collapseEl.classList.contains('show')) {
                    document.querySelector('[data-bs-target="#mainNav"]')?.click();
                }
            });
        });
    }

    // Count-up numbers: <span data-count="200">0</span>
    const runCounter = (el) => {
        const target = parseFloat(el.dataset.count);
        if (!Number.isFinite(target)) return;
        if (reduceMotion) { el.textContent = target.toLocaleString(); return; }
        const duration = 1600;
        const start = performance.now();
        const tick = (now) => {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * eased).toLocaleString();
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };

    const revealEls = document.querySelectorAll('[data-reveal]');
    const counters = document.querySelectorAll('[data-count]');
    if (!('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('is-visible'));
        counters.forEach(runCounter);
        return;
    }

    // Stagger siblings that share a [data-reveal-group] parent
    document.querySelectorAll('[data-reveal-group]').forEach((group) => {
        group.querySelectorAll(':scope > [data-reveal], :scope > * > [data-reveal]').forEach((el, i) => {
            el.style.setProperty('--reveal-delay', `${Math.min(i, 8) * 80}ms`);
        });
    });

    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            if (entry.target.dataset.count !== undefined) runCounter(entry.target);
            io.unobserve(entry.target);
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    revealEls.forEach((el) => io.observe(el));
    counters.forEach((el) => io.observe(el));
});

document.addEventListener('DOMContentLoaded', () => {
    // Calculator navbar dropdown (click on desktop, tap on mobile)
    document.querySelectorAll('[data-calc-dropdown]').forEach((dropdown) => {
        const toggle = dropdown.querySelector('.calc-dropdown-toggle');
        const menu = dropdown.querySelector('.calc-dropdown-menu');
        if (!toggle || !menu) return;

        const setOpen = (open) => {
            dropdown.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        };

        toggle.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const isOpen = dropdown.classList.contains('is-open');
            setOpen(!isOpen);
        });

        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setOpen(false));
        });

        document.addEventListener('click', (e) => {
            if (!dropdown.contains(e.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && dropdown.classList.contains('is-open')) {
                setOpen(false);
                toggle.focus();
            }
        });
    });

    const overlay = document.getElementById('snowfall-overlay');
    if (!overlay) return;

    const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (motionQuery.matches) return;

    const SVG_NS = 'http://www.w3.org/2000/svg';

    const CRYSTAL_PATTERNS = [
        {
            id: 'snowflake-crystal-1',
            center: '<polygon points="12,9.9 13.82,10.95 13.82,13.05 12,14.1 10.18,13.05 10.18,10.95" />',
            arm: '<path d="M12 12 L12 1.6 M12 4.6 L9.8 2.8 M12 4.6 L14.2 2.8 M12 7.5 L9.1 5.1 M12 7.5 L14.9 5.1 M12 9.8 L10.6 8.6 M12 9.8 L13.4 8.6" />',
        },
        {
            id: 'snowflake-crystal-2',
            center: '',
            arm: '<path d="M12 12 L12 1.4 M12 2.2 L10.8 3.4 M12 2.2 L13.2 3.4 M12 5.2 L9.3 3.1 M12 5.2 L14.7 3.1 M12 8.2 L8.7 5.7 M12 8.2 L15.3 5.7 M11 10.2 L13 10.2" />',
        },
        {
            id: 'snowflake-crystal-3',
            center: '<polygon points="12,9.2 14.42,10.6 14.42,13.4 12,14.8 9.58,13.4 9.58,10.6" />',
            arm: '<path d="M12 9.2 L12 1.7 M12 4.2 L10 2.3 M12 4.2 L14 2.3 M12 6.8 L9.6 5.2 M12 6.8 L14.4 5.2" />',
        },
        {
            id: 'snowflake-crystal-4',
            center: '<polygon points="12,10.4 13.39,11.2 13.39,12.8 12,13.6 10.61,12.8 10.61,11.2" />',
            arm: '<path d="M12 12 L12 1.8 M12 4.4 L10.2 3 M12 4.4 L13.8 3 M12 7.6 L9.5 5.8 M12 7.6 L14.5 5.8" />',
        },
    ];

    const createCrystalDefs = () => {
        const svg = document.createElementNS(SVG_NS, 'svg');
        svg.setAttribute('aria-hidden', 'true');
        svg.setAttribute('width', '0');
        svg.setAttribute('height', '0');
        svg.style.position = 'absolute';

        const defs = document.createElementNS(SVG_NS, 'defs');

        CRYSTAL_PATTERNS.forEach((pattern) => {
            const symbol = document.createElementNS(SVG_NS, 'symbol');
            symbol.setAttribute('id', pattern.id);
            symbol.setAttribute('viewBox', '0 0 24 24');
            symbol.setAttribute('fill', 'none');
            symbol.setAttribute('stroke', 'currentColor');
            symbol.setAttribute('stroke-width', '1.3');
            symbol.setAttribute('stroke-linecap', 'round');
            symbol.setAttribute('stroke-linejoin', 'round');

            const arms = [0, 60, 120, 180, 240, 300]
                .map((deg) => `<g transform="rotate(${deg} 12 12)">${pattern.arm}</g>`)
                .join('');

            symbol.innerHTML = `${pattern.center}${arms}`;
            defs.appendChild(symbol);
        });

        svg.appendChild(defs);
        return svg;
    };

    const getSnowConfig = () => {
        const styles = getComputedStyle(overlay);
        const rawCount = parseInt(styles.getPropertyValue('--snowflake-count'), 10);
        const rawMin = parseFloat(styles.getPropertyValue('--snowflake-min-size'));
        const rawMax = parseFloat(styles.getPropertyValue('--snowflake-max-size'));
        const rawSpeed = parseFloat(styles.getPropertyValue('--snowfall-speed'));

        const baseCount = Number.isFinite(rawCount) && rawCount > 0 ? rawCount : 48;
        const minSize = Number.isFinite(rawMin) && rawMin > 0 ? rawMin : 4;
        const maxSize = Number.isFinite(rawMax) && rawMax >= minSize ? rawMax : Math.max(minSize, 28);
        const speed = Number.isFinite(rawSpeed) && rawSpeed > 0 ? Math.max(0.1, rawSpeed) : 1;

        const scale = window.innerWidth < 768 ? 0.5 : window.innerWidth < 1200 ? 0.75 : 1;
        const count = Math.max(1, Math.round(baseCount * scale));

        return { count, minSize, maxSize, speed };
    };

    // Weighted size tiers: mostly tiny (4-7px) & small (8-12px), fewer medium (13-20px) & large (21-28px)
    const pickSize = (minSize, maxSize) => {
        const range = maxSize - minSize;
        const roll = Math.random();

        let lowRatio;
        let highRatio;
        if (roll < 0.45) {
            lowRatio = 0.0;
            highRatio = 0.125;
        } else if (roll < 0.80) {
            lowRatio = 0.167;
            highRatio = 0.333;
        } else if (roll < 0.93) {
            lowRatio = 0.375;
            highRatio = 0.667;
        } else {
            lowRatio = 0.708;
            highRatio = 1.0;
        }

        const ratio = lowRatio + Math.random() * (highRatio - lowRatio);
        return minSize + ratio * range;
    };

    const renderSnowflakes = () => {
        overlay.textContent = '';
        if (motionQuery.matches) return;

        const { count, minSize, maxSize, speed } = getSnowConfig();
        const fragment = document.createDocumentFragment();
        fragment.appendChild(createCrystalDefs());

        for (let i = 0; i < count; i++) {
            const flake = document.createElement('span');
            flake.className = 'snowflake';

            const size = pickSize(minSize, maxSize);
            const opacity = (0.34 + Math.random() * 0.44).toFixed(2);
            const startX = (Math.random() * 100).toFixed(2);
            const sway = ((Math.random() * 2 - 1) * 34).toFixed(1);
            const startRot = (Math.random() * 360).toFixed(0);
            const rotDir = Math.random() < 0.5 ? -1 : 1;
            const rotDelta = rotDir * (90 + Math.random() * 130);
            const duration = ((12 + Math.random() * 12) / speed).toFixed(2);
            const delay = (-Math.random() * (24 / speed)).toFixed(2);

            const pattern = CRYSTAL_PATTERNS[i % CRYSTAL_PATTERNS.length];
            const svg = document.createElementNS(SVG_NS, 'svg');
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.setAttribute('aria-hidden', 'true');

            const use = document.createElementNS(SVG_NS, 'use');
            use.setAttribute('href', `#${pattern.id}`);
            svg.appendChild(use);
            flake.appendChild(svg);

            flake.style.width = `${size.toFixed(2)}px`;
            flake.style.height = `${size.toFixed(2)}px`;
            flake.style.opacity = opacity;
            flake.style.setProperty('--start-x', `${startX}vw`);
            flake.style.setProperty('--sway', `${sway}px`);
            flake.style.setProperty('--start-rot', `${startRot}deg`);
            flake.style.setProperty('--rot-half', `${(rotDelta * 0.5).toFixed(0)}deg`);
            flake.style.setProperty('--rot-full', `${rotDelta.toFixed(0)}deg`);
            flake.style.setProperty('--fall-duration', `${duration}s`);
            flake.style.setProperty('--fall-delay', `${delay}s`);

            fragment.appendChild(flake);
        }

        overlay.appendChild(fragment);
    };

    renderSnowflakes();

    if (typeof motionQuery.addEventListener === 'function') {
        motionQuery.addEventListener('change', () => {
            if (motionQuery.matches) {
                overlay.textContent = '';
            } else {
                renderSnowflakes();
            }
        });
    }
});
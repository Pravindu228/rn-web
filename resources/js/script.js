/* =========================================================
   AutoMarket — Public Site JavaScript
   ========================================================= */

document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Mobile nav toggle ---------- */
    const navToggle = document.getElementById('navToggle');
    const mainNav = document.getElementById('mainNav');

    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function () {
            navToggle.classList.toggle('active');
            mainNav.classList.toggle('open');
        });

        // Close menu when a link is clicked (mobile)
        mainNav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                navToggle.classList.remove('active');
                mainNav.classList.remove('open');
            });
        });
    }

    /* ---------- Auto-dismiss flash alert ---------- */
    const flashAlert = document.getElementById('flashAlert');
    if (flashAlert) {
        setTimeout(function () {
            flashAlert.style.transition = 'opacity 0.4s ease';
            flashAlert.style.opacity = '0';
            setTimeout(function () {
                flashAlert.remove();
            }, 400);
        }, 4000);
    }

    /* ---------- Staggered fade-in for vehicle cards ---------- */
    const cards = document.querySelectorAll('.vehicle-card');
    cards.forEach(function (card, index) {
        card.style.animationDelay = (index * 60) + 'ms';
    });

    /* ---------- Smooth scroll for in-page anchors ---------- */
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href').slice(1);
            const target = document.getElementById(targetId);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    /* ---------- Simple search input UX: clear button ---------- */
    const searchInput = document.querySelector('.search-form input[name="search"]');
    if (searchInput && searchInput.value.trim() !== '') {
        searchInput.setAttribute('title', 'Clear to see all vehicles');
    }

});
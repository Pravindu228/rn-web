import './bootstrap';
import 'bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const overlay = document.getElementById('snowfall-overlay');
    if (!overlay) return;

    const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (motionQuery.matches) return;

    const getSnowConfig = () => {
        const styles = getComputedStyle(overlay);
        const rawCount = parseInt(styles.getPropertyValue('--snowflake-count'), 10);
        const rawMin = parseFloat(styles.getPropertyValue('--snowflake-min-size'));
        const rawMax = parseFloat(styles.getPropertyValue('--snowflake-max-size'));
        const rawSpeed = parseFloat(styles.getPropertyValue('--snowfall-speed'));

        const baseCount = Number.isFinite(rawCount) && rawCount > 0 ? rawCount : 46;
        const minSize = Number.isFinite(rawMin) && rawMin > 0 ? rawMin : 2.5;
        const maxSize = Number.isFinite(rawMax) && rawMax >= minSize ? rawMax : Math.max(minSize, 6.3);
        const speed = Number.isFinite(rawSpeed) && rawSpeed > 0 ? Math.max(0.1, rawSpeed) : 1;

        const scale = window.innerWidth < 768 ? 0.5 : window.innerWidth < 1200 ? 0.75 : 1;
        const count = Math.max(1, Math.round(baseCount * scale));

        return { count, minSize, maxSize, speed };
    };

    const renderSnowflakes = () => {
        overlay.textContent = '';
        if (motionQuery.matches) return;

        const { count, minSize, maxSize, speed } = getSnowConfig();
        const fragment = document.createDocumentFragment();

        for (let i = 0; i < count; i++) {
            const flake = document.createElement('span');
            flake.className = 'snowflake';

            const size = (minSize + Math.random() * (maxSize - minSize)).toFixed(2);
            const opacity = (0.28 + Math.random() * 0.54).toFixed(2);
            const startX = (Math.random() * 100).toFixed(2);
            const sway = ((Math.random() * 2 - 1) * 32).toFixed(1);
            const duration = ((11 + Math.random() * 11) / speed).toFixed(2);
            const delay = (-Math.random() * (22 / speed)).toFixed(2);

            flake.style.width = `${size}px`;
            flake.style.height = `${size}px`;
            flake.style.opacity = opacity;
            flake.style.setProperty('--start-x', `${startX}vw`);
            flake.style.setProperty('--sway', `${sway}px`);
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
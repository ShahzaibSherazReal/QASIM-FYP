import './bootstrap';

const STORAGE_KEY = 'safenest-theme';

function applyTheme(theme) {
    const root = document.documentElement;
    const resolved = theme === 'auto' ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') : theme;
    root.setAttribute('data-bs-theme', resolved);
}

function initTheme() {
    const stored = localStorage.getItem(STORAGE_KEY) || 'dark';
    applyTheme(stored);

    document.querySelectorAll('[data-theme-set]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const value = btn.getAttribute('data-theme-set');
            if (!value) {
                return;
            }
            localStorage.setItem(STORAGE_KEY, value);
            applyTheme(value);
        });
    });

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        if (localStorage.getItem(STORAGE_KEY) === 'auto') {
            applyTheme('auto');
        }
    });
}

function initUiEnhancements() {
    document.querySelectorAll('img:not([loading])').forEach((img) => {
        img.setAttribute('loading', 'lazy');
        img.setAttribute('decoding', 'async');
    });

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('sn-fade-up');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.08 }
    );

    document.querySelectorAll('[data-animate="reveal"]').forEach((el) => observer.observe(el));
}

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initUiEnhancements();
});

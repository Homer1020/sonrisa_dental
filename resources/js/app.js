import './bootstrap';
import '@fontsource-variable/manrope';
import '@tabler/icons-webfont/dist/tabler-icons.min.css';

const root = document.documentElement;
const savedTheme = localStorage.getItem('sonrisa-theme');
root.dataset.theme = savedTheme === 'dark' ? 'dark' : 'light';

const updateThemeToggle = () => {
    const themeButton = document.querySelector('[data-theme-toggle]');
    const themeIcon = themeButton?.querySelector('[data-theme-icon]');
    const isDark = root.dataset.theme === 'dark';

    themeIcon?.classList.toggle('ti-sun', isDark);
    themeIcon?.classList.toggle('ti-moon', !isDark);
    themeButton?.setAttribute('aria-label', isDark ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro');
};

updateThemeToggle();

document.addEventListener('click', (event) => {
    const themeButton = event.target.closest('[data-theme-toggle]');
    if (themeButton) {
        const nextTheme = root.dataset.theme === 'dark' ? 'light' : 'dark';
        root.dataset.theme = nextTheme;
        localStorage.setItem('sonrisa-theme', nextTheme);
        updateThemeToggle();
        return;
    }

    const menuButton = event.target.closest('[data-sidebar-toggle]');
    if (menuButton) {
        document.querySelector('.sidebar')?.classList.toggle('is-open');
    }

    if (event.target.closest('[data-sidebar-close]')) {
        document.querySelector('.sidebar')?.classList.remove('is-open');
    }
});
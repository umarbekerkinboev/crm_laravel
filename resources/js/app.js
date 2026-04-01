import './bootstrap';

import Alpine from 'alpinejs';

const getPreferredTheme = () => {
    const storedTheme = localStorage.getItem('theme');

    if (storedTheme === 'dark' || storedTheme === 'light') {
        return storedTheme;
    }

    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
};

window.applyTheme = (theme) => {
    const resolvedTheme = theme === 'dark' ? 'dark' : 'light';

    document.documentElement.classList.toggle('dark', resolvedTheme === 'dark');
    document.documentElement.dataset.theme = resolvedTheme;
    localStorage.setItem('theme', resolvedTheme);
    window.dispatchEvent(new CustomEvent('theme-changed', { detail: resolvedTheme }));
};

window.toggleTheme = () => {
    window.applyTheme(document.documentElement.classList.contains('dark') ? 'light' : 'dark');
};

window.applyTheme(getPreferredTheme());

window.Alpine = Alpine;

Alpine.start();

import './bootstrap';

// Dynamic Import: Chart.js hanya diunduh saat canvas laporan laba ada di halaman
function loadWarumaCharts() {
    if (document.getElementById('warumaCategoryProfitChart')) {
        import('./charts/laporan-laba.js');
    }
}

document.addEventListener('DOMContentLoaded', loadWarumaCharts);
document.addEventListener('livewire:navigated', loadWarumaCharts);

let publicUiListenersBound = false;

function updateScrollTopVisibility() {
    const scrollTopBtn = document.getElementById('scroll-top-btn');
    if (scrollTopBtn) {
        scrollTopBtn.classList.toggle('hidden', window.scrollY <= 300);
    }
}

function closeMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    const iconBurger = document.getElementById('icon-hamburger');
    const iconClose = document.getElementById('icon-close');

    if (menu && iconBurger && iconClose) {
        menu.classList.add('hidden');
        iconBurger.classList.remove('hidden');
        iconClose.classList.add('hidden');
    }
}

function initializePublicUi() {
    updateScrollTopVisibility();

    if (publicUiListenersBound) {
        return;
    }

    document.addEventListener('click', (event) => {
        const target = event.target instanceof Element ? event.target : null;
        if (!target) {
            return;
        }

        if (target.closest('#hamburger-btn')) {
            const menu = document.getElementById('mobile-menu');
            const iconBurger = document.getElementById('icon-hamburger');
            const iconClose = document.getElementById('icon-close');

            if (menu && iconBurger && iconClose) {
                menu.classList.toggle('hidden');
                const isOpen = !menu.classList.contains('hidden');
                iconBurger.classList.toggle('hidden', isOpen);
                iconClose.classList.toggle('hidden', !isOpen);
            }
            return;
        }

        if (target.closest('.mobile-link')) {
            closeMobileMenu();
            return;
        }

        if (target.closest('#scroll-top-btn')) {
            event.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    window.addEventListener('scroll', updateScrollTopVisibility, { passive: true });
    publicUiListenersBound = true;
}

document.addEventListener('DOMContentLoaded', initializePublicUi);
document.addEventListener('livewire:navigated', initializePublicUi);

// Global Shortcut Ctrl + K untuk Focus ke Field Pencarian
document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();

        const searchInput = document.querySelector('[data-search-input]') || document.getElementById('inputCari');

        if (searchInput) {
            searchInput.focus();
            if (typeof searchInput.select === 'function') {
                searchInput.select();
            }
        }
    }
});

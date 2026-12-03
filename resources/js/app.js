document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');

    if (toggleBtn && mobileMenu) {
        toggleBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            const expanded = !mobileMenu.classList.contains('hidden');
            toggleBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });
    }
});

<script>
    // Mobile Menu Toggle
    const menuBtn = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const setMobileMenuState = (isOpen) => {
        if (!menuBtn || !mobileMenu) return;
        mobileMenu.classList.toggle('hidden', !isOpen);
        menuBtn.setAttribute('aria-expanded', String(isOpen));
        document.body.classList.toggle('overflow-hidden', isOpen);
    };

    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            setMobileMenuState(mobileMenu.classList.contains('hidden'));
        });
    }

    const bindCollapsible = (btnId, menuId, arrowId) => {
        const btn = document.getElementById(btnId);
        const menu = document.getElementById(menuId);
        const arrow = document.getElementById(arrowId);
        if (!btn || !menu) return;
        btn.addEventListener('click', () => {
            const isOpen = menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !isOpen);
            btn.setAttribute('aria-expanded', String(isOpen));
            if (arrow) arrow.classList.toggle('rotate-180', isOpen);
        });
    };

    bindCollapsible('mobile-categories-button', 'mobile-categories-menu', 'mobile-categories-arrow');
    bindCollapsible('mobile-profile-button', 'mobile-profile-menu', 'mobile-profile-arrow');
    bindCollapsible('mobile-live-button', 'mobile-live-menu', 'mobile-live-arrow');

    const dropdowns = Array.from(document.querySelectorAll('[data-dropdown]'));
    const closeDesktopDropdowns = (except = null) => {
        dropdowns.forEach((dropdown) => {
            if (dropdown === except) return;
            const toggle = dropdown.querySelector('[data-dropdown-toggle]');
            const panel = dropdown.querySelector('[data-dropdown-panel]');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
            if (panel) panel.classList.remove('opacity-100', 'visible', 'translate-y-1');
        });
    };

    dropdowns.forEach((dropdown) => {
        const toggle = dropdown.querySelector('[data-dropdown-toggle]');
        const panel = dropdown.querySelector('[data-dropdown-panel]');
        if (!toggle || !panel) return;

        dropdown.addEventListener('mouseenter', () => {
            panel.classList.remove('!opacity-0', '!invisible', 'pointer-events-none');
            toggle.setAttribute('aria-expanded', 'true');
        });
        dropdown.addEventListener('mouseleave', () => {
            if (!dropdown.contains(document.activeElement)) {
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
        dropdown.addEventListener('focusin', () => toggle.setAttribute('aria-expanded', 'true'));
        dropdown.addEventListener('focusout', (e) => {
            if (!dropdown.contains(e.relatedTarget)) {
                toggle.setAttribute('aria-expanded', 'false');
                panel.classList.remove('opacity-100', 'visible', 'translate-y-1', '!opacity-0', '!invisible', 'pointer-events-none');
            }
        });
        toggle.addEventListener('click', () => {
            const isExpanded = toggle.getAttribute('aria-expanded') === 'true' && !panel.classList.contains('!invisible');
            closeDesktopDropdowns(dropdown);
            panel.classList.toggle('!opacity-0', isExpanded);
            panel.classList.toggle('!invisible', isExpanded);
            panel.classList.toggle('pointer-events-none', isExpanded);
            toggle.setAttribute('aria-expanded', String(!isExpanded));
            panel.classList.toggle('opacity-100', !isExpanded);
            panel.classList.toggle('visible', !isExpanded);
            panel.classList.toggle('translate-y-1', !isExpanded);
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-dropdown]')) {
            closeDesktopDropdowns();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const activeDropdown = dropdowns.find((d) => d.contains(document.activeElement));
        if (activeDropdown) {
            const toggle = activeDropdown.querySelector('[data-dropdown-toggle]');
            const panel = activeDropdown.querySelector('[data-dropdown-panel]');
            closeDesktopDropdowns();
            if (panel) panel.classList.add('!opacity-0', '!invisible', 'pointer-events-none');
            if (toggle) {
                toggle.setAttribute('aria-expanded', 'false');
                toggle.focus();
            }
            return;
        }
        if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
            setMobileMenuState(false);
            if (menuBtn) menuBtn.focus();
        }
    });
</script>

<?= $this->renderSection('scripts') ?>
<!-- Widget Aksesibilitas Sinjai -->
<script src="https://cdn.jsdelivr.net/gh/kalamangna/a11y-sinjaikab@34e27e2fa7a8aee93c9bafe207ffcd534f8af24b/dist/widget.min.js" integrity="sha384-ACCkx6TTzTRNJDCzs5r2RUeaZQAthQjpbKYV54sparUqHHG7qaMpE4GUnu1UOFSf" crossorigin="anonymous" data-position="bottom-left" data-lang="id" data-color="#0056b3" defer></script>
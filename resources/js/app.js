import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Navigation Drawer
    const mobileToggle = document.querySelector('[data-mobile-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');

    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileToggle.setAttribute('aria-expanded', String(!isHidden));
        });

        mobileMenu.querySelectorAll('a, button[data-open-login]').forEach((item) => {
            item.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // 2. Login Modal (buka, tutup via X / Batal / klik luar / Escape, reset form)
    const loginModal = document.querySelector('[data-login-modal]');
    const loginForm = loginModal?.querySelector('form');

    function openLoginModal({ resetForm = true } = {}) {
        if (!loginModal) return;
        if (resetForm && loginForm) {
            loginForm.reset();
        }
        loginModal.classList.add('is-open');
        loginModal.setAttribute('aria-hidden', 'false');
    }

    function closeLoginModal() {
        if (!loginModal) return;
        loginModal.classList.remove('is-open');
        loginModal.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('[data-open-login]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            openLoginModal({ resetForm: true });
        });
    });

    document.querySelectorAll('[data-close-login]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            closeLoginModal();
        });
    });

    if (loginModal) {
        loginModal.addEventListener('click', (e) => {
            if (e.target === loginModal) {
                closeLoginModal();
            }
        });

        if (loginModal.dataset.autoOpen === 'true') {
            openLoginModal({ resetForm: false });
        }
    }

    // 3. Chat Bantuan Widget
    const chatPanel = document.querySelector('[data-chat-panel]');
    const chatToggles = document.querySelectorAll('[data-toggle-chat]');

    function closeChatPanel() {
        if (!chatPanel) return;
        chatPanel.classList.remove('is-open');
        chatPanel.setAttribute('aria-hidden', 'true');
    }

    chatToggles.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!chatPanel) return;
            const willOpen = !chatPanel.classList.contains('is-open');
            chatPanel.classList.toggle('is-open', willOpen);
            chatPanel.setAttribute('aria-hidden', String(!willOpen));
        });
    });

    if (chatPanel && chatPanel.dataset.autoOpen === 'true') {
        chatPanel.classList.add('is-open');
        chatPanel.setAttribute('aria-hidden', 'false');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (loginModal?.classList.contains('is-open')) {
                closeLoginModal();
            }
            if (chatPanel?.classList.contains('is-open')) {
                closeChatPanel();
            }
        }
    });

    // 4. Filter Kategori Katalog Produk
    const filterButtons = document.querySelectorAll('[data-filter-btn]');
    const productCards = document.querySelectorAll('[data-product-card]');

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const selected = button.dataset.filterBtn;

            filterButtons.forEach((btn) => {
                const isActive = btn === button;
                btn.classList.toggle('bg-teal-600', isActive);
                btn.classList.toggle('text-white', isActive);
                btn.classList.toggle('shadow-sm', isActive);
                btn.classList.toggle('bg-white', !isActive);
                btn.classList.toggle('text-slate-600', !isActive);
                btn.classList.toggle('border-slate-200', !isActive);
            });

            productCards.forEach((card) => {
                const category = card.dataset.category;
                const show = selected === 'Semua' || category === selected;
                card.classList.toggle('hidden', !show);
            });
        });
    });

    // 5. Pilihan Warna Produk Interaktif
    document.querySelectorAll('[data-color-group]').forEach((group) => {
        const swatches = group.querySelectorAll('[data-color-btn]');
        const label = group.closest('article')?.querySelector('[data-selected-color]');

        swatches.forEach((swatch) => {
            swatch.addEventListener('click', () => {
                swatches.forEach((item) => {
                    item.classList.remove('ring-2', 'ring-offset-2', 'ring-teal-600');
                });
                swatch.classList.add('ring-2', 'ring-offset-2', 'ring-teal-600');
                if (label) {
                    label.textContent = swatch.dataset.colorName || '';
                }
            });
        });
    });

    // 6. Auto-dismiss Flash Notification Toast
    const toast = document.querySelector('[data-flash-toast]');
    const closeToastBtn = toast?.querySelector('[data-close-toast]');

    if (toast) {
        closeToastBtn?.addEventListener('click', () => toast.remove());
        setTimeout(() => {
            toast.classList.add('opacity-0', 'transition', 'duration-300');
            setTimeout(() => toast.remove(), 300);
        }, 5000);
    }
});

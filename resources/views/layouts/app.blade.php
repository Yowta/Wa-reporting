<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Smart Reporting')</title>

    <!-- Google Fonts Inter & Figtree -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Figtree:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Styles and Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @include('layouts.design-system')

    @stack('styles')
</head>

<body x-data="{
    confirmOpen: false,
    confirmTitle: 'Konfirmasi',
    confirmMessage: 'Apakah Anda yakin?',
    confirmType: 'danger',
    confirmAction: null,
    triggerConfirm(title, message, action, type) {
        this.confirmTitle = title;
        this.confirmMessage = message;
        this.confirmAction = action;
        this.confirmType = type || 'danger';
        this.confirmOpen = true;
    },
    executeConfirm() {
        if (this.confirmAction) {
            this.confirmAction();
        }
        this.confirmOpen = false;
    }
}">

    @auth
        @include('layouts.sidebar')
    @endauth

    <main class="main-content">
        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')

        <footer class="footer">
            © 2026 Smart Reporting System. All rights reserved.
        </footer>
    </main>

    <!-- Global Confirmation Modal -->
    <div x-show="confirmOpen" class="confirm-modal-overlay" style="display: none;" x-transition>
        <div class="confirm-modal-card" @click.away="confirmOpen = false" x-transition>
            <div class="confirm-modal-header">
                <h3 x-text="confirmTitle">Konfirmasi</h3>
                <button @click="confirmOpen = false" class="confirm-modal-close-btn">&times;</button>
            </div>
            <div class="confirm-modal-body">
                <p x-html="confirmMessage"></p>
            </div>
            <div class="confirm-modal-footer">
                <button @click="confirmOpen = false" class="btn btn-secondary">Batal</button>
                <button @click="executeConfirm()" class="btn"
                    :class="confirmType === 'success' ? 'btn-primary' : 'btn-danger'">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.passwordToggle);
                if (!input) return;

                const isVisible = input.type === 'text';
                input.type = isVisible ? 'password' : 'text';
                button.classList.toggle('is-visible', !isVisible);
                button.setAttribute('aria-label', isVisible ? 'Tampilkan password' :
                    'Sembunyikan password');
            });
        });
    </script>

    <script>
        // Global fallback for triggering the confirmation modal.
        // If Alpine is present, delegate to the Alpine `triggerConfirm`.
        // Otherwise, fall back to native confirm() and submit the form.
        window.triggerGlobalConfirm = function(title, message, formId, type) {
            try {
                const root = document.querySelector('body[x-data]');
                if (root && root.__x && root.__x.$data && typeof root.__x.$data.triggerConfirm === 'function') {
                    root.__x.$data.triggerConfirm(title, message, () => {
                        if (formId) {
                            const f = document.getElementById(formId);
                            if (f) f.submit();
                        }
                    }, type);
                    return;
                }
            } catch (e) {
                // ignore and fallback
            }

            // If Alpine not available, render a styled modal using existing CSS classes
            try {
                const overlay = document.createElement('div');
                overlay.className = 'confirm-modal-overlay';

                const card = document.createElement('div');
                card.className = 'confirm-modal-card';
                card.setAttribute('role', 'dialog');
                card.setAttribute('aria-modal', 'true');

                const header = document.createElement('div');
                header.className = 'confirm-modal-header';
                header.innerHTML = `<h3>${title}</h3>`;

                const closeBtn = document.createElement('button');
                closeBtn.className = 'confirm-modal-close-btn';
                closeBtn.innerHTML = '&times;';
                closeBtn.type = 'button';
                closeBtn.addEventListener('click', () => document.body.removeChild(overlay));
                header.appendChild(closeBtn);

                const bodyDiv = document.createElement('div');
                bodyDiv.className = 'confirm-modal-body';
                bodyDiv.innerHTML = `<p>${message}</p>`;

                const footer = document.createElement('div');
                footer.className = 'confirm-modal-footer';

                const btnCancel = document.createElement('button');
                btnCancel.className = 'btn btn-secondary';
                btnCancel.type = 'button';
                btnCancel.textContent = 'Batal';
                btnCancel.addEventListener('click', () => document.body.removeChild(overlay));

                const btnConfirm = document.createElement('button');
                btnConfirm.className = 'btn';
                if (type === 'whatsapp') btnConfirm.classList.add('btn-whatsapp');
                else if (type === 'success') btnConfirm.classList.add('btn-primary');
                else btnConfirm.classList.add('btn-danger');
                btnConfirm.type = 'button';
                btnConfirm.textContent = 'Ya, Lanjutkan';
                btnConfirm.addEventListener('click', () => {
                    if (formId) {
                        const f = document.getElementById(formId);
                        if (f) f.submit();
                    }
                    if (document.body.contains(overlay)) document.body.removeChild(overlay);
                });

                footer.appendChild(btnCancel);
                footer.appendChild(btnConfirm);

                card.appendChild(header);
                card.appendChild(bodyDiv);
                card.appendChild(footer);

                overlay.appendChild(card);

                // close when clicking outside card
                overlay.addEventListener('click', (ev) => {
                    if (ev.target === overlay && document.body.contains(overlay)) document.body.removeChild(
                        overlay);
                });

                document.body.appendChild(overlay);
                return;
            } catch (e) {
                // last resort
                if (confirm(message)) {
                    if (formId) {
                        const f = document.getElementById(formId);
                        if (f) f.submit();
                    }
                }
            }
        }
    </script>

    @stack('scripts')
</body>

</html>

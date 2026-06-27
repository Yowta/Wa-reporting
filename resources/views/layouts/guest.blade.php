<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --primary: #10B981;
                --primary-hover: #059669;
                --primary-soft: #ECFDF5;
            }

            body {
                font-family: 'Inter', sans-serif;
                background: radial-gradient(circle at 50% 50%, rgba(16, 185, 129, 0.06) 0%, rgba(248, 250, 252, 1) 100%);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                padding: 20px;
                color: #0F172A;
            }

            .guest-card {
                width: 100%;
                max-width: 440px;
                background: #FFFFFF;
                border: 1px solid #E2E8F0;
                border-radius: 20px;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
                padding: 40px 32px;
                margin-top: 24px;
            }

            .logo-link {
                display: flex;
                align-items: center;
                gap: 12px;
                font-weight: 700;
                font-size: 22px;
                color: #0F172A;
                letter-spacing: -0.5px;
            }

            .brand-circle {
                width: 14px;
                height: 14px;
                border-radius: 50%;
                background: var(--primary);
                box-shadow: 0 0 0 4px var(--primary-soft);
            }

            .password-toggle-btn {
                position: absolute;
                top: 50%;
                right: 12px;
                transform: translateY(-50%);
                color: #94A3B8;
                border: none;
                background: none;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .password-toggle-btn:hover {
                color: #0F172A;
            }

            .password-toggle-btn svg {
                width: 20px;
                height: 20px;
            }
        </style>
    </head>
    <body>
        <div>
            <a href="/" class="logo-link">
                <div class="brand-circle"></div>
                <span>Smart Reporting</span>
            </a>
        </div>

        <div class="guest-card">
            {{ $slot }}
        </div>

        <script>
            document.querySelectorAll('[data-password-toggle]').forEach((button) => {
                button.addEventListener('click', () => {
                    const input = document.getElementById(button.dataset.passwordToggle);
                    const isVisible = input.type === 'text';

                    input.type = isVisible ? 'password' : 'text';
                    button.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
                    button.querySelector('.eye')?.classList.toggle('hidden', !isVisible);
                    button.querySelector('.eye-off')?.classList.toggle('hidden', isVisible);
                });
            });
        </script>
    </body>
</html>

@php
    $role = auth()->user()->role;
    $name = auth()->user()->name;
    $initials = strtoupper(substr($name, 0, 1));
@endphp

<div x-data="{ mobileOpen: false }">
    <!-- Mobile Top Header -->
    <header class="mobile-header">
        <button @click="mobileOpen = !mobileOpen" class="mobile-toggle" aria-label="Buka Menu">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <div class="mobile-brand">
            <div class="brand-icon"></div>
            <h3>Smart Reporting</h3>
        </div>
        <div style="width: 32px;"></div>
    </header>

    <!-- Sidebar Nav Drawer -->
    <aside class="sidebar-nav" :class="mobileOpen ? 'open' : ''">
        <!-- Drawer Header (visible on mobile to close) -->
        <div class="sidebar-header-mobile">
            <span>Menu Navigasi</span>
            <button @click="mobileOpen = false" class="close-mobile-btn" aria-label="Tutup Menu">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div>
            <!-- Brand Logo -->
            <div class="brand">
                <div class="brand-icon"></div>
                <div>
                    <h2>Smart Reporting</h2>
                    <span>BI Platform</span>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="sidebar-menu">
                @if ($role === 'owner')
                    <!-- Dashboard Owner -->
                    <a href="{{ route('owner.dashboard') }}"
                        class="menu-item {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- Cabang -->
                    <a href="{{ route('branches.index') }}"
                        class="menu-item {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Cabang</span>
                    </a>

                    <!-- Admin -->
                    <a href="{{ route('users.index') }}"
                        class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Admin Cabang</span>
                    </a>

                    <!-- Produk -->
                    <a href="{{ route('products.index') }}"
                        class="menu-item {{ request()->routeIs('products.index') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7h18M5 7v10a2 2 0 002 2h10a2 2 0 002-2V7M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2" />
                        </svg>
                        <span>Produk</span>
                    </a>

                    <!-- Riwayat WA -->
                    <a href="{{ route('summary-wa') }}"
                        class="menu-item {{ request()->routeIs('summary-wa') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <span>Riwayat WA</span>
                    </a>
                @else
                    <!-- Dashboard Admin -->
                    <a href="{{ route('admin.dashboard') }}"
                        class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- Laporan Harian -->
                    <a href="{{ route('reports.index') }}"
                        class="menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Laporan</span>
                    </a>

                    <!-- Riwayat WA -->
                    <a href="{{ route('summary-wa') }}"
                        class="menu-item {{ request()->routeIs('summary-wa') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <span>Riwayat WA</span>
                    </a>
                @endif
            </nav>
        </div>

        <!-- Sidebar Profile Footer -->
        <div class="sidebar-footer">
            <div class="profile-box">
                <div class="avatar">
                    {{ $initials }}
                </div>
                <div class="profile-info">
                    <div class="profile-name">{{ $name }}</div>
                    <div class="profile-role">{{ ucfirst($role) }}</div>
                </div>
            </div>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            <button type="button"
                onclick="window.triggerGlobalConfirm('Keluar','Apakah Anda yakin ingin keluar dari sistem pelaporan?', 'logout-form', 'danger')"
                class="logout-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Keluar</span>
            </button>
        </div>
    </aside>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" :class="mobileOpen ? 'show' : ''" @click="mobileOpen = false"></div>
</div>

<style>
    /* DESKTOP SIDEBAR */
    .sidebar-nav {
        position: fixed;
        top: 0;
        left: 0;
        width: var(--sidebar-width);
        height: 100vh;
        background: var(--surface);
        border-right: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 32px 24px;
        z-index: 1000;
        transition: var(--transition);
    }

    .sidebar-header-mobile {
        display: none;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 40px;
        padding-left: 8px;
    }

    .brand-icon {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: var(--primary);
        box-shadow: 0 0 0 4px var(--primary-soft);
        flex-shrink: 0;
    }

    .brand h2 {
        font-size: 18px;
        font-weight: 700;
        color: var(--text);
        letter-spacing: -0.5px;
        line-height: 1.15;
    }

    .brand span {
        font-size: 11px;
        font-weight: 600;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border-radius: var(--radius-md);
        color: var(--muted);
        font-size: 14px;
        font-weight: 500;
        transition: var(--transition);
    }

    .menu-item svg {
        width: 20px;
        height: 20px;
        transition: var(--transition);
        flex-shrink: 0;
    }

    .menu-item:hover {
        background: #F8FAFC;
        color: var(--text);
    }

    .menu-item:hover svg {
        color: var(--text);
    }

    .menu-item.active {
        background: var(--primary-soft);
        color: var(--primary-text);
        font-weight: 600;
    }

    .menu-item.active svg {
        color: var(--primary-text);
    }

    .sidebar-footer {
        border-top: 1px solid var(--border);
        padding-top: 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .profile-box {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--primary-soft);
        color: var(--primary-text);
        font-weight: 700;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: inset 0 0 0 1px rgba(16, 185, 129, 0.1);
        flex-shrink: 0;
    }

    .profile-info {
        min-width: 0;
    }

    .profile-name {
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .profile-role {
        font-size: 12px;
        color: var(--muted);
    }

    .logout-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        height: 44px;
        border: 1px solid var(--border);
        background: white;
        border-radius: var(--radius-md);
        color: var(--danger);
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: var(--transition);
    }

    .logout-btn svg {
        width: 18px;
        height: 18px;
    }

    .logout-btn:hover {
        background: var(--danger-soft);
        border-color: #FECACA;
    }

    /* MOBILE HEADER & OVERLAY */
    .mobile-header {
        display: none;
    }

    .mobile-overlay {
        display: none;
    }

    /* RESPONSIVE STYLES */
    @media(max-width: 992px) {
        .mobile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 12px 20px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 64px;
            z-index: 999;
        }

        .mobile-toggle {
            background: none;
            border: none;
            color: var(--text);
            cursor: pointer;
            padding: 4px;
        }

        .mobile-toggle svg {
            width: 24px;
            height: 24px;
        }

        .mobile-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .mobile-brand h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
        }

        .sidebar-nav {
            transform: translateX(-100%);
            width: 280px;
            z-index: 1001;
            padding: 20px;
        }

        .sidebar-nav.open {
            transform: translateX(0);
        }

        .sidebar-header-mobile {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        .sidebar-header-mobile span {
            font-weight: 600;
            font-size: 14px;
            color: var(--muted);
        }

        .close-mobile-btn {
            background: none;
            border: none;
            color: var(--muted);
            cursor: pointer;
        }

        .close-mobile-btn svg {
            width: 24px;
            height: 24px;
        }

        .mobile-overlay {
            display: block;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(4px);
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: var(--transition);
        }

        .mobile-overlay.show {
            opacity: 1;
            pointer-events: auto;
        }

        body {
            padding-top: 64px;
        }
    }
</style>

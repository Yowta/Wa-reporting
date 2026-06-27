@include('layouts.design-system')

<div class="sidebar">

    <div>

        <div class="brand">

            <div class="brand-icon"></div>
            <div>

                <h2>SMART REPORTING</h2>

                <span>
                    Business Intelligence Platform
                </span>

            </div>

        </div>

        <nav class="menu">

            <a href="{{ route('owner.dashboard') }}" class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('branches.index') }}" class="{{ request()->routeIs('branches.*') ? 'active' : '' }}">
                Cabang
            </a>

            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                Admin
            </a>

            <a href="{{ route('summary-wa') }}" class="{{ request()->routeIs('summary-wa') ? 'active' : '' }}">
                Riwayat
            </a>

        </nav>

    </div>

    <div class="sidebar-footer">

        <div class="profile">

            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div>

                <div class="name">
                    {{ auth()->user()->name }}
                </div>

                <div class="role">
                    Owner
                </div>

            </div>

        </div>

        <form action="{{ route('logout') }}" method="POST" id="logout-form-owner-sidebar">

            @csrf

            <button class="logout-btn" type="button"
                onclick="window.triggerGlobalConfirm('Keluar','Apakah Anda yakin ingin keluar dari sistem pelaporan?', 'logout-form-owner-sidebar', 'danger')">

                Logout

            </button>

        </form>

    </div>

</div>

<style>
    .sidebar {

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

        padding: 24px;

        z-index: 1000;
    }

    /* BRAND */

    .brand {

        display: flex;
        align-items: center;

        gap: 14px;

        margin-bottom: 40px;
    }

    .brand-icon {

        width: 12px;
        height: 12px;

        border-radius: 50%;

        background: var(--primary);

        flex-shrink: 0;
    }

    .brand h2 {

        font-size: 18px;
        font-weight: 700;

        color: var(--text);

        line-height: 1.2;
    }

    .brand span {

        display: block;

        margin-top: 2px;

        font-size: 12px;

        color: var(--muted);
    }

    /* MENU */

    .menu {

        display: flex;
        flex-direction: column;

        gap: 6px;
    }

    .menu a {

        display: flex;
        align-items: center;

        min-height: 46px;

        padding: 0 16px;

        border-radius: 14px;

        color: var(--muted);

        font-size: 14px;
        font-weight: 500;

        transition: var(--transition);
    }

    .menu a:hover {

        background: #F8FAFC;

        color: var(--text);
    }

    .menu a.active {

        background: var(--primary-soft);

        color: #5E8E3E;

        font-weight: 600;
    }

    /* FOOTER */

    .sidebar-footer {

        border-top: 1px solid var(--border);

        padding-top: 20px;
    }

    /* USER */

    .profile {

        display: flex;
        align-items: center;

        gap: 12px;

        margin-bottom: 18px;
    }

    .avatar {

        width: 38px;
        height: 38px;

        border-radius: 50%;

        background: var(--primary-soft);

        color: #5E8E3E;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 14px;
        font-weight: 700;
    }

    .name {

        font-size: 14px;
        font-weight: 600;

        color: var(--text);
    }

    .role {

        font-size: 12px;

        color: var(--muted);
    }

    /* LOGOUT */

    .logout-btn {

        width: 100%;

        height: 44px;

        border: 1px solid #F1F5F9;

        border-radius: 14px;

        background: #FFFFFF;

        color: #DC2626;

        font-size: 14px;
        font-weight: 600;

        transition: var(--transition);
    }

    .logout-btn:hover {

        background: #FEF2F2;
    }

    /* CONTENT OFFSET */

    .main-content {

        margin-left: var(--sidebar-width);

        padding: 32px;
    }

    /* RESPONSIVE */

    @media(max-width:992px) {

        .sidebar {

            width: 220px;
        }

        .main-content {

            margin-left: 220px;
        }
    }

    @media(max-width:768px) {

        .sidebar {

            position: relative;

            width: 100%;
            height: auto;

            border-right: none;
            border-bottom: 1px solid var(--border);
        }

        .main-content {

            margin-left: 0;

            padding: 20px;
        }

        .menu {

            margin-top: 20px;
        }
    }
</style>

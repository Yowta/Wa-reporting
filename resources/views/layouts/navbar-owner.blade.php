@include('layouts.design-system')

<aside class="sidebar-nav">
    <div>
        <div class="brand">
            <div class="brand-icon"></div>
            <div>
                <h2>SMART REPORTING</h2>
                <span>Business Intelligence Platform</span>
            </div>
        </div>

        <nav class="sidebar-menu">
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
                <div class="name">{{ auth()->user()->name }}</div>
                <div class="role">Owner</div>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" id="logout-form-owner">
            @csrf
            <button class="logout-btn" type="button"
                onclick="window.triggerGlobalConfirm('Keluar','Apakah Anda yakin ingin keluar dari sistem pelaporan?', 'logout-form-owner', 'danger')">Logout</button>
        </form>
    </div>
</aside>

<style>
    body {
        padding-left: calc(var(--sidebar-width) + 32px) !important;
    }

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
        padding: 24px;
        z-index: 1000;
    }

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
        color: var(--text);
        font-size: 18px;
        font-weight: 700;
        line-height: 1.2;
    }

    .brand span {
        display: block;
        margin-top: 2px;
        color: var(--muted);
        font-size: 12px;
    }

    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .sidebar-menu a {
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

    .sidebar-menu a:hover {
        background: #F8FAFC;
        color: var(--text);
    }

    .sidebar-menu a.active {
        background: var(--primary-soft);
        color: #5E8E3E;
        font-weight: 600;
    }

    .sidebar-footer {
        border-top: 1px solid var(--border);
        padding-top: 20px;
    }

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
        flex-shrink: 0;
    }

    .name {
        color: var(--text);
        font-size: 14px;
        font-weight: 600;
    }

    .role {
        color: var(--muted);
        font-size: 12px;
    }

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

    @media(max-width:768px) {
        body {
            padding-left: 20px !important;
            padding-right: 20px !important;
        }

        .sidebar-nav {
            position: relative;
            width: calc(100% + 40px);
            height: auto;
            margin: -20px -20px 24px;
            border-right: none;
            border-bottom: 1px solid var(--border);
        }
    }
</style>

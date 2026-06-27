<div class="navbar">

    <div class="logo">
        SMART REPORTING
    </div>

    <div class="menu">

        <a href="{{ route('owner.dashboard') }}" class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('branches.index') }}" class="{{ request()->routeIs('branches.*') ? 'active' : '' }}">
            Cabang
        </a>

        <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
            Admin
        </a>

        <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
            Laporan
        </a>

        <a href="{{ route('summary-wa') }}" class="{{ request()->routeIs('summary-wa') ? 'active' : '' }}">
            Ringkasan
        </a>

    </div>

    <div class="user-section">

        <span class="user-name">

            {{ auth()->user()->name }}

        </span>

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit" class="logout-btn">

                Logout

            </button>

        </form>

    </div>

    <style>
        :root {

            --primary: #A0D585;
            --primary-hover: #8BC56A;

            --bg: #F5F7FA;
            --card: #FFFFFF;

            --text: #1F2937;
            --muted: #6B7280;

            --border: #E5E7EB;

            --danger: #EF4444;
            --info: #2563EB;
        }

        .navbar {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 16px;

            padding: 16px 24px;
            margin-bottom: 24px;

            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;

            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
        }

        .logo {

            font-size: 20px;
            font-weight: 700;
            color: var(--text);
        }

        .menu {

            display: flex;
            align-items: center;
            gap: 8px;

            flex-wrap: wrap;
        }

        .menu a {

            text-decoration: none;

            color: var(--muted);
            font-size: 14px;
            font-weight: 500;

            padding: 10px 16px;

            border-radius: 10px;

            transition: .2s;
        }

        .menu a:hover {

            background: #F3F4F6;
            color: #111827;
        }

        .menu a.active {

            background: var(--primary);
            color: white;
        }

        .user-section {

            display: flex;
            align-items: center;
            gap: 12px;

            flex-wrap: wrap;
        }

        .user-name {

            color: var(--muted);
            font-size: 14px;
            font-weight: 500;
        }

        .logout-btn {

            border: none;

            background: var(--danger);
            color: white;

            padding: 10px 16px;

            border-radius: 10px;

            cursor: pointer;

            font-size: 14px;
            font-weight: 600;

            transition: .2s;
        }

        .logout-btn:hover {

            background: #DC2626;
        }

        @media(max-width:768px) {

            .navbar {

                flex-direction: column;
                align-items: stretch;
            }

            .menu {

                display: grid;
                grid-template-columns: 1fr;
            }

            .menu a {

                text-align: center;
            }

            .user-section {

                justify-content: space-between;
            }
        }
    </style>
</div>

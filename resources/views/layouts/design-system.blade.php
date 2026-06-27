<style>
    :root {
        /* BRAND (Emerald Green Theme) */
        --primary: #10B981;
        --primary-hover: #059669;
        --primary-soft: #ECFDF5;
        --primary-text: #047857;

        /* SURFACE & BACKGROUND */
        --bg: #F8FAFC;
        --surface: #FFFFFF;

        /* TEXT COLORS */
        --text: #0F172A;
        --muted: #64748B;
        --muted-light: #94A3B8;

        /* BORDER COLORS */
        --border: #E2E8F0;
        --border-hover: #CBD5E1;

        /* STATUS COLORS */
        --success: #10B981;
        --success-soft: #D1FAE5;
        --success-text: #065F46;

        --danger: #EF4444;
        --danger-soft: #FEE2E2;
        --danger-text: #991B1B;

        --warning: #F59E0B;
        --warning-soft: #FEF3C7;
        --warning-text: #92400E;

        --info: #3B82F6;
        --info-soft: #DBEAFE;
        --info-text: #1E40AF;

        /* CORNER RADIUS */
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --radius-xl: 24px;

        /* PREMIUM SHADOWS */
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.04), 0 4px 6px -4px rgba(0, 0, 0, 0.04);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);

        /* STRUCTURAL */
        --sidebar-width: 260px;
        --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html,
    body {
        min-height: 100%;
        height: 100%;
        background-color: var(--bg);
        color: var(--text);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        overflow-x: hidden;
    }

    a {
        text-decoration: none;
        color: inherit;
        transition: var(--transition);
    }

    /* SCROLLBAR */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    ::-webkit-scrollbar-track {
        background: transparent;
    }

    ::-webkit-scrollbar-thumb {
        background: #CBD5E1;
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #94A3B8;
    }

    /* PAGE LAYOUT STRUCTURE */
    .main-content {
        margin-left: var(--sidebar-width);
        padding: 40px;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        background: var(--bg);
        transition: var(--transition);
    }

    /* HEADER */
    .page-header {
        margin-bottom: 32px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .page-header-text h1 {
        font-size: 28px;
        font-weight: 700;
        color: var(--text);
        letter-spacing: -0.5px;
        margin-bottom: 6px;
    }

    .page-header-text p {
        color: var(--muted);
        font-size: 15px;
        font-weight: 400;
    }

    /* CARDS */
    .card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        padding: 24px;
        transition: var(--transition);
    }

    .card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--border-hover);
        transform: translateY(-2px);
    }

    /* BUTTONS */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 600;
        padding: 10px 18px;
        border-radius: var(--radius-md);
        border: 1px solid transparent;
        cursor: pointer;
        transition: var(--transition);
        white-space: nowrap;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        background: var(--primary-hover);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }

    .btn-secondary {
        background: white;
        border-color: var(--border);
        color: var(--text);
    }

    .btn-secondary:hover {
        background: #F8FAFC;
        border-color: var(--border-hover);
    }

    .btn-danger {
        background: var(--danger);
        color: white;
    }

    .btn-danger:hover {
        background: #DC2626;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
    }

    /* PAGINATION */
    .pagination {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .pagination .page-item {
        display: inline-flex;
    }

    .pagination .page-link {
        display: inline-flex;
        min-width: 42px;
        height: 42px;
        align-items: center;
        justify-content: center;
        padding: 0 14px;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        background: #FFFFFF;
        color: var(--text);
        font-size: 14px;
        text-decoration: none;
        transition: var(--transition);
    }

    .pagination .page-link:hover {
        border-color: var(--border-hover);
        background: #F8FAFC;
    }

    .pagination .active .page-link {
        background: var(--primary);
        border-color: var(--primary);
        color: #FFFFFF;
    }

    .pagination .disabled .page-link {
        opacity: 0.55;
        cursor: not-allowed;
        pointer-events: none;
    }

    /* FORMS & INPUTS */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        font-size: 14px;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        background: white;
        color: var(--text);
        outline: none;
        transition: var(--transition);
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px var(--primary-soft);
    }

    .form-control::placeholder {
        color: var(--muted-light);
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper .form-control {
        padding-right: 52px;
    }

    .password-toggle {
        position: absolute;
        top: 50%;
        right: 14px;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: var(--muted);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px;
    }

    .password-toggle:hover {
        color: var(--text);
    }

    .password-toggle svg {
        width: 20px;
        height: 20px;
    }

    .password-toggle .eye-off {
        display: none;
    }

    .password-toggle.is-visible .eye {
        display: none;
    }

    .password-toggle.is-visible .eye-off {
        display: block;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    /* TABLES */
    .table-container {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        margin-bottom: 24px;
    }

    .table-container-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .table-container-header h2 {
        font-size: 18px;
        font-weight: 700;
        color: var(--text);
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    table th {
        background: #F8FAFC;
        padding: 14px 20px;
        font-size: 13px;
        font-weight: 600;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--border);
    }

    table td {
        padding: 16px 20px;
        font-size: 14px;
        color: var(--text);
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }

    table tr:last-child td {
        border-bottom: none;
    }

    table tr:hover td {
        background: #F8FAFC;
    }

    /* BADGES */
    .badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .badge-success {
        background: var(--success-soft);
        color: var(--success-text);
    }

    .badge-danger {
        background: var(--danger-soft);
        color: var(--danger-text);
    }

    .badge-warning {
        background: var(--warning-soft);
        color: var(--warning-text);
    }

    .badge-info {
        background: var(--info-soft);
        color: var(--info-text);
    }

    /* ALERTS */
    .alert {
        padding: 16px 20px;
        border-radius: var(--radius-md);
        border: 1px solid transparent;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        font-weight: 500;
    }

    .alert-success {
        background: var(--success-soft);
        border-color: #A7F3D0;
        color: var(--success-text);
    }

    .alert-danger {
        background: var(--danger-soft);
        border-color: #FCA5A5;
        color: var(--danger-text);
    }

    /* FOOTER */
    .footer {
        text-align: center;
        padding-top: 30px;
        margin-top: auto;
        color: var(--muted-light);
        font-size: 13px;
        border-top: 1px solid var(--border);
    }

    /* RESPONSIVE DESIGN */
    @media(max-width: 992px) {
        :root {
            --sidebar-width: 0px;
        }

        .main-content {
            margin-left: 0;
            padding: 24px;
        }

        .form-grid-2 {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 576px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .btn {
            width: 100%;
        }
    }

    /* CONFIRMATION MODAL */
    .confirm-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 20px;
    }

    .confirm-modal-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        width: 100%;
        max-width: 440px;
        box-shadow: var(--shadow-xl);
        overflow: hidden;
        animation: modalFadeIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes modalFadeIn {
        from {
            transform: scale(0.95);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    .confirm-modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .confirm-modal-header h3 {
        font-size: 16px;
        font-weight: 700;
        color: var(--text);
    }

    .confirm-modal-close-btn {
        background: none;
        border: none;
        font-size: 24px;
        color: var(--muted);
        cursor: pointer;
        line-height: 1;
        padding: 4px;
        transition: var(--transition);
    }

    .confirm-modal-close-btn:hover {
        color: var(--text);
    }

    .confirm-modal-body {
        padding: 24px;
        font-size: 14px;
        color: var(--muted);
        line-height: 1.5;
    }

    .confirm-modal-footer {
        padding: 16px 24px;
        background: #F8FAFC;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
</style>

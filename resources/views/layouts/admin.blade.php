<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin Dashboard' }}</title>
    @stack('styles')
    <style>
        :root {
            --background: #ffffff;
            --foreground: #202432;
            --muted: #f4f5f7;
            --muted-foreground: #6b7280;
            --border: #e5e7eb;
            --accent: #eef2ff;
            --accent-foreground: #1f2937;
            --sidebar: #fafafa;
            --sidebar-foreground: #202432;
            --sidebar-border: #e5e7eb;
            --sidebar-accent: #f3f4f6;
            --sidebar-accent-foreground: #111827;
            --sidebar-primary: #2563eb;
            --sidebar-primary-foreground: #ffffff;
            --ring: rgba(37, 99, 235, 0.18);
            --shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
            --radius: 16px;
            --sidebar-width: 16rem;
            --sidebar-width-collapsed: 4.5rem;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
        }

        body {
            background: var(--sidebar);
            color: var(--foreground);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        button,
        input,
        textarea,
        select {
            font: inherit;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
            background: var(--sidebar);
        }

        .sidebar-gap {
            width: var(--sidebar-width);
            transition: width 0.2s ease;
            flex: 0 0 auto;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 30;
            width: var(--sidebar-width);
            padding: 8px;
            transition: width 0.2s ease, transform 0.2s ease;
        }

        .sidebar-inner {
            display: flex;
            height: calc(100vh - 16px);
            flex-direction: column;
            background: var(--sidebar);
            color: var(--sidebar-foreground);
            border: 1px solid var(--sidebar-border);
            border-radius: 18px;
            box-shadow: var(--shadow);
        }

        .sidebar-header,
        .sidebar-footer {
            padding: 8px;
        }

        .sidebar-content {
            flex: 1;
            overflow: auto;
            padding: 0 8px 8px;
        }

        .brand-button,
        .menu-button,
        .user-button {
            display: flex;
            width: 100%;
            align-items: center;
            gap: 12px;
            border-radius: 12px;
            text-decoration: none;
            color: inherit;
        }

        .brand-button {
            min-height: 48px;
            padding: 8px;
        }

        .brand-icon {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: var(--sidebar-primary);
            color: var(--sidebar-primary-foreground);
            flex: 0 0 auto;
        }

        .brand-text,
        .menu-text,
        .user-text,
        .group-label,
        .menu-chevron {
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .brand-title {
            display: block;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.2;
        }

        .group {
            padding: 8px 0 0;
        }

        .group-label {
            display: flex;
            height: 32px;
            align-items: center;
            padding: 0 10px;
            color: rgba(32, 36, 50, 0.7);
            font-size: 12px;
            font-weight: 600;
        }

        .menu {
            display: grid;
            gap: 2px;
        }

        .menu-button {
            min-height: 36px;
            padding: 8px 10px;
            font-size: 14px;
        }

        .menu-button:hover,
        .user-button:hover,
        .brand-button:hover {
            background: var(--sidebar-accent);
            color: var(--sidebar-accent-foreground);
        }

        .menu-button.active {
            background: var(--sidebar-accent);
            color: var(--sidebar-accent-foreground);
            font-weight: 600;
        }

        .menu-icon,
        .user-avatar {
            width: 20px;
            height: 20px;
            flex: 0 0 auto;
        }

        .menu-icon svg,
        .user-avatar svg,
        .brand-icon svg {
            display: block;
            width: 100%;
            height: 100%;
        }

        .menu-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .menu-chevron {
            margin-left: auto;
            color: var(--muted-foreground);
            font-size: 12px;
        }

        .user-button {
            min-height: 48px;
            padding: 8px;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 999px;
            background: #e5e7eb;
        }

        .user-name {
            display: block;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.2;
        }

        .user-meta {
            display: block;
            margin-top: 2px;
            color: var(--muted-foreground);
            font-size: 12px;
        }

        .logout-form {
            margin-top: 8px;
        }

        .logout-btn {
            width: 100%;
            min-height: 36px;
            border: 0;
            border-radius: 12px;
            background: transparent;
            color: var(--muted-foreground);
            text-align: left;
            padding: 8px 10px;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: var(--sidebar-accent);
            color: var(--sidebar-accent-foreground);
        }

        .main-area {
            flex: 1;
            min-width: 0;
        }

        .main-inset {
            position: relative;
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            background: var(--background);
            margin: 8px 8px 8px 0;
            border-radius: 20px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .topbar {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 64px;
            padding: 0 24px;
            border-bottom: 1px solid rgba(229, 231, 235, 0.7);
        }

        .sidebar-trigger {
            width: 32px;
            height: 32px;
            border: 0;
            border-radius: 10px;
            background: transparent;
            display: inline-grid;
            place-items: center;
            cursor: pointer;
            color: var(--foreground);
        }

        .sidebar-trigger:hover {
            background: var(--muted);
        }

        .breadcrumbs {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            font-size: 14px;
        }

        .breadcrumbs a {
            color: var(--muted-foreground);
            text-decoration: none;
        }

        .breadcrumbs strong {
            font-weight: 500;
        }

        .content-wrap {
            flex: 1;
            padding: 16px;
            overflow-x: auto;
        }

        body.sidebar-collapsed .sidebar-gap,
        body.sidebar-collapsed .sidebar {
            width: var(--sidebar-width-collapsed);
        }

        body.sidebar-collapsed .brand-text,
        body.sidebar-collapsed .menu-text,
        body.sidebar-collapsed .user-text,
        body.sidebar-collapsed .group-label,
        body.sidebar-collapsed .menu-chevron,
        body.sidebar-collapsed .logout-btn span {
            opacity: 0;
            transform: translateX(-6px);
            pointer-events: none;
            width: 0;
            overflow: hidden;
        }

        body.sidebar-collapsed .menu-button,
        body.sidebar-collapsed .brand-button,
        body.sidebar-collapsed .user-button {
            justify-content: center;
            gap: 0;
        }

        body.sidebar-collapsed .logout-btn {
            text-align: center;
        }

        body.sidebar-collapsed .logout-btn::before {
            content: "⎋";
            color: var(--foreground);
        }

        @media (max-width: 768px) {
            .sidebar-gap {
                display: none;
            }

            .sidebar {
                transform: translateX(-100%);
                width: min(18rem, calc(100vw - 24px));
            }

            body.sidebar-open .sidebar {
                transform: translateX(0);
            }

            .main-inset {
                margin: 0;
                min-height: 100vh;
                border-radius: 0;
                border: 0;
            }

            .topbar {
                padding: 0 16px;
            }

            .content-wrap {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <div class="sidebar-gap" aria-hidden="true"></div>

        <aside class="sidebar">
            <div class="sidebar-inner">
                <div class="sidebar-header">
                    <a class="brand-button" href="{{ route('admin.home') }}">
                        <span class="brand-icon" aria-hidden="true">
                            <svg viewBox="0 0 40 42" xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M17.2 5.63325L8.6 0.855469L0 5.63325V32.1434L16.2 41.1434L32.4 32.1434V23.699L40 19.4767V9.85547L31.4 5.07769L22.8 9.85547V18.2999L17.2 21.411V5.63325ZM38 18.2999L32.4 21.411V15.2545L38 12.1434V18.2999ZM36.9409 10.4439L31.4 13.5221L25.8591 10.4439L31.4 7.36561L36.9409 10.4439ZM24.8 18.2999V12.1434L30.4 15.2545V21.411L24.8 18.2999ZM23.8 20.0323L29.3409 23.1105L16.2 30.411L10.6591 27.3328L23.8 20.0323ZM7.6 27.9212L15.2 32.1434V38.2999L2 30.9666V7.92116L7.6 11.0323V27.9212ZM8.6 9.29991L3.05913 6.22165L8.6 3.14339L14.1409 6.22165L8.6 9.29991ZM30.4 24.8101L17.2 32.1434V38.2999L30.4 30.9666V24.8101ZM9.6 11.0323L15.2 7.92117V22.5221L9.6 25.6333V11.0323Z"/>
                            </svg>
                        </span>
                        <span class="brand-text">
                            <span class="brand-title">Dashboard Palangka</span>
                        </span>
                    </a>
                </div>

                <div class="sidebar-content">
                    <div class="group">
                        <div class="group-label">Platform</div>
                        <nav class="menu">
                            <a class="menu-button {{ request()->routeIs('admin.home') ? 'active' : '' }}" href="{{ route('admin.home') }}">
                                <span class="menu-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 3 3 10h2v10h5v-6h4v6h5V10h2l-9-7Z"/>
                                    </svg>
                                </span>
                                <span class="menu-text">Beranda</span>
                            </a>
                            <a class="menu-button" href="{{ route('admin.dashboard') }}" target="_blank" rel="noopener noreferrer">
                                <span class="menu-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M3 13h8V3H3v10Zm10 8h8V11h-8v10ZM3 21h8v-6H3v6Zm10-18v6h8V3h-8Z"/>
                                    </svg>
                                </span>
                                <span class="menu-text">Dashboard</span>
                                <span class="menu-chevron">New</span>
                            </a>
                            <a class="menu-button {{ request()->routeIs('admin.data-admin.*') ? 'active' : '' }}" href="{{ route('admin.data-admin.index') }}">
                                <span class="menu-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M4 5a2 2 0 0 1 2-2h9l5 5v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5Zm8 0v4h4"/>
                                        <path d="M8 13h8v2H8Zm0-4h5v2H8Zm0 8h8v2H8Z"/>
                                    </svg>
                                </span>
                                <span class="menu-text">Data Admin</span>
                            </a>
                            <a class="menu-button {{ request()->routeIs('admin.data-crm.*') ? 'active' : '' }}" href="{{ route('admin.data-crm.index') }}">
                                <span class="menu-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M4 6a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2h2a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-4v-4H8v4H6a2 2 0 0 1-2-2V6Zm4 0v4h6V6H8Zm1 7h6v2H9Z"/>
                                    </svg>
                                </span>
                                <span class="menu-text">Data CRM</span>
                            </a>
                            <a class="menu-button {{ request()->routeIs('admin.data-keuangan.*') ? 'active' : '' }}" href="{{ route('admin.data-keuangan.index') }}">
                                <span class="menu-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M3 6a3 3 0 0 1 3-3h12a3 3 0 1 1 0 6H6a1 1 0 0 0 0 2h11a4 4 0 1 1 0 8H7a4 4 0 1 1 0-8h1v2H7a2 2 0 1 0 0 4h10a2 2 0 1 0 0-4H6a3 3 0 1 1 0-6h12a1 1 0 1 0 0-2H6a1 1 0 1 0 0 2H4a3 3 0 0 1-1-2Z"/>
                                    </svg>
                                </span>
                                <span class="menu-text">Data Keuangan</span>
                            </a>
                            <a class="menu-button {{ request()->routeIs('admin.data-legal.*') ? 'active' : '' }}" href="{{ route('admin.data-legal.index') }}">
                                <span class="menu-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M6 2h9l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Zm8 1.5V8h4.5L14 3.5ZM8 11h8v2H8v-2Zm0 4h8v2H8v-2Z"/>
                                    </svg>
                                </span>
                                <span class="menu-text">Data Legal</span>
                            </a>
                            <a class="menu-button {{ request()->routeIs('admin.data-lapangan.*') ? 'active' : '' }}" href="{{ route('admin.data-lapangan.index') }}">
                                <span class="menu-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2 1 21h22L12 2Zm0 5.2L18.6 19H5.4L12 7.2ZM11 10h2v5h-2v-5Zm0 6.5h2v2h-2v-2Z"/>
                                    </svg>
                                </span>
                                <span class="menu-text">Data Lapangan</span>
                            </a>
                            <a class="menu-button" href="javascript:void(0)">
                                <span class="menu-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm-8 9a8 8 0 1 1 16 0H4Z"/>
                                    </svg>
                                </span>
                                <span class="menu-text">User Management</span>
                            </a>
                            <a class="menu-button" href="javascript:void(0)">
                                <span class="menu-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M4 5h16v4H4V5Zm0 5h10v9H4v-9Zm11 2h5v7h-5v-7Z"/>
                                    </svg>
                                </span>
                                <span class="menu-text">Reports</span>
                            </a>
                            <a class="menu-button" href="javascript:void(0)">
                                <span class="menu-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M5 4h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H9l-6 4V6a2 2 0 0 1 2-2Z"/>
                                    </svg>
                                </span>
                                <span class="menu-text">Settings</span>
                            </a>
                        </nav>
                    </div>
                </div>

                <div class="sidebar-footer">
                    <div class="user-button">
                        <span class="user-avatar" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm-8 9a8 8 0 1 1 16 0H4Z"/>
                            </svg>
                        </span>
                        <span class="user-text">
                            <span class="user-name">{{ auth()->user()->name }}</span>
                            <span class="user-meta">{{ '@' . auth()->user()->username }}</span>
                        </span>
                        <span class="menu-chevron">⋮</span>
                    </div>
                    <form class="logout-form" method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout-btn" type="submit"><span>Logout</span></button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="main-area">
            <main class="main-inset">
                <header class="topbar">
                    <button class="sidebar-trigger" type="button" aria-label="Toggle Sidebar" onclick="toggleSidebar()">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 5h18M3 12h18M3 19h18"/>
                        </svg>
                    </button>
                    <nav class="breadcrumbs" aria-label="Breadcrumb">
                        <a href="{{ route('admin.home') }}">Beranda</a>
                        <span>/</span>
                        <strong>{{ $title ?? 'Admin Dashboard' }}</strong>
                    </nav>
                </header>

                <div class="content-wrap">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            if (window.innerWidth <= 768) {
                document.body.classList.toggle('sidebar-open');
                return;
            }

            document.body.classList.toggle('sidebar-collapsed');
        }
    </script>
    @stack('scripts')
</body>
</html>

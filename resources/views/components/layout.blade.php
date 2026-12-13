<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'School Management System' }}</title>
    <style>
        {!! file_exists(resource_path('css/app.css')) ? file_get_contents(resource_path('css/app.css')) : '' !!}
        {!! file_exists(resource_path('css/popups.css')) ? file_get_contents(resource_path('css/popups.css')) : '' !!}
    </style>
    <style>
        :root {
            --bg-main: #f4f6f9;
            --surface-card: #ffffff;
            --surface-muted: #f8fafc;
            --surface-hover: #f1f5f9;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #94a3b8;
            --border-color: #e2e8f0;
            --accent: #5b5ce6;
            --accent-hover: #4b4cd4;
            --accent-soft: rgba(91, 92, 230, 0.12);
            --sidebar-bg: #ffffff;
            --sidebar-text: #475569;
            --sidebar-text-active: #ffffff;
            --sidebar-border: #e2e8f0;
            --danger: #ef4444;
            --danger-soft: rgba(239, 68, 68, 0.12);
        }

        html.dark {
            --bg-main: #0d1122;
            --surface-card: #161c36;
            --surface-muted: #1b2240;
            --surface-hover: #222a4e;
            --text-primary: #f1f5f9;
            --text-secondary: #9aa5c4;
            --text-muted: #6c789c;
            --border-color: #252e54;
            --accent: #5b5ce6;
            --accent-hover: #6c6df2;
            --accent-soft: rgba(91, 92, 230, 0.22);
            --sidebar-bg: #11162c;
            --sidebar-text: #9aa5c4;
            --sidebar-text-active: #ffffff;
            --sidebar-border: #1e2647;
            --danger: #f87171;
            --danger-soft: rgba(248, 113, 113, 0.14);
        }

        html, body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg-main);
            color: var(--text-primary);
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .global-layout-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            padding: 2rem;
            margin-left: 260px;
            transition: margin-left 0.3s ease;
            min-width: 0;
        }

        .sidebar.collapsed ~ .main-content {
            margin-left: 72px;
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(5, 8, 20, 0.6);
            z-index: 999;
            display: none;
        }

        .overlay.active {
            display: block;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0 !important;
                padding: 1.25rem;
            }
        }
    </style>
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body>
    <div class="global-layout-wrapper">
        @include('partials.navbar')
        <div class="main-content">
            {{ $slot }}
        </div>
    </div>
    <div class="overlay" id="sidebarOverlay"></div>
</body>
</html>
@php
    $authUser = auth()->user();
    $roleLower = strtolower((string) ($authUser?->role ?? ''));
    $isTeacherUser = $roleLower === 'teacher'
        || (\Illuminate\Support\Facades\Gate::allows('isTeacher') && !\Illuminate\Support\Facades\Gate::allows('isAdmin'));
    $isGuardianUser = in_array($roleLower, ['parent', 'guardian'], true);
@endphp

<aside class="sidebar" id="sidebar">
    <div class="header">
        <div class="header-top">
            @php
                $badgePath = $school?->badge_path;
                $hasBadge = $badgePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($badgePath);
            @endphp
            <img src="{{ $hasBadge ? asset('storage/' . $badgePath) : asset('images/default-badge.png') }}" class="logo-img" alt="School Badge">
            <span class="school-name">{{ $school?->school_name ?? 'Default School' }}</span>
        </div>
        <button type="button" id="toggleSidebar" aria-label="Toggle sidebar" data-label="Toggle Menu" class="sidebar-toggle-btn">☰</button>
    </div>

    <nav class="nav-links">
        @if($isTeacherUser)
            <div class="nav-category">Teacher Menu</div>
            <a href="/teacher-dashboard" data-label="Dashboard" class="link {{ Request::is('teacher-dashboard') ? 'active' : '' }}">
                <span class="icon">🏠</span> <span class="link-text">Dashboard</span>
            </a>
            <a href="/teacher-dashboard#teacher-periods" data-label="Timetable" class="link">
                <span class="icon">🗓️</span> <span class="link-text">Timetable</span>
            </a>
            <a href="/teacher-dashboard#teacher-students" data-label="My Students" class="link">
                <span class="icon">🎓</span> <span class="link-text">My Students</span>
            </a>
            <a href="/teacher-dashboard#assign-marks" data-label="Assign Marks" class="link">
                <span class="icon">📊</span> <span class="link-text">Assign Marks</span>
            </a>
            <a href="/announcements" data-label="Announcements" class="link {{ Request::is('announcements*') ? 'active' : '' }}">
                <span class="icon">📢</span> <span class="link-text">Announcements</span>
            </a>
        @elseif($isGuardianUser)
            <div class="nav-category">Guardian Portal</div>
            <a href="/guardian-dashboard" data-label="My Ward" class="link {{ Request::is('guardian-dashboard') ? 'active' : '' }}">
                <span class="icon">🏠</span> <span class="link-text">My Ward</span>
            </a>
            <a href="/guardian-dashboard#ward-marks" data-label="Exam Marks" class="link">
                <span class="icon">📊</span> <span class="link-text">Exam Marks</span>
            </a>
            <a href="/guardian-dashboard#ward-attendance" data-label="Attendance" class="link">
                <span class="icon">📝</span> <span class="link-text">Attendance</span>
            </a>
            <a href="/guardian-dashboard#ward-discipline" data-label="Discipline" class="link">
                <span class="icon">⚖️</span> <span class="link-text">Discipline</span>
            </a>
            <a href="/guardian-dashboard#raise-concern" data-label="Raise Concern" class="link">
                <span class="icon">💬</span> <span class="link-text">Raise Concern</span>
            </a>
        @else
            <div class="nav-category">Overview</div>
            <a href="/dashboard" data-label="Dashboard" class="link {{ Request::is('dashboard') ? 'active' : '' }}">
                <span class="icon">🏠</span> <span class="link-text">Dashboard</span>
            </a>
            <a href="/graph" data-label="Analysis" class="link {{ Request::is('graph*') ? 'active' : '' }}">
                <span class="icon">📈</span> <span class="link-text">Analysis</span>
            </a>

            <div class="nav-category">People</div>
            <a href="/teachers/show" data-label="Teachers" class="link {{ Request::is('teachers/*') ? 'active' : '' }}">
                <span class="icon">👨‍🏫</span> <span class="link-text">Teachers</span>
            </a>
            <a href="/students/show" data-label="Students" class="link {{ Request::is('students/*') ? 'active' : '' }}">
                <span class="icon">🎓</span> <span class="link-text">Students</span>
            </a>
            <a href="/guardians/index" data-label="Guardians" class="link {{ Request::is('guardians/*') ? 'active' : '' }}">
                <span class="icon">👪</span> <span class="link-text">Guardians</span>
            </a>

            <div class="nav-category">Academics</div>
            <a href="/courses/show" data-label="Courses" class="link {{ Request::is('courses/*') ? 'active' : '' }}">
                <span class="icon">📚</span> <span class="link-text">Courses</span>
            </a>
            <a href="{{ route('courses-rooms.index') }}" data-label="Courses & Rooms" class="link {{ Request::is('courses-rooms*') ? 'active' : '' }}">
                <span class="icon">🏫</span> <span class="link-text">Courses &amp; Rooms</span>
            </a>
            <a href="{{ route('timetable.index') }}" data-label="Timetable" class="link {{ Request::is('timetable*') ? 'active' : '' }}">
                <span class="icon">🗓️</span> <span class="link-text">Timetable</span>
            </a>
            <a href="{{ route('library.index') }}" data-label="Library" class="link {{ Request::is('library*') ? 'active' : '' }}">
                <span class="icon">📖</span> <span class="link-text">Library</span>
            </a>
            <a href="/attendance" data-label="Attendance" class="link {{ Request::is('attendance*') ? 'active' : '' }}">
                <span class="icon">📝</span> <span class="link-text">Attendance</span>
            </a>
            <a href="/exam-results" data-label="Exam Results" class="link {{ Request::is('exam-results*') ? 'active' : '' }}">
                <span class="icon">📊</span> <span class="link-text">Exam Results</span>
            </a>
            <a href="/fees" data-label="Fees" class="link {{ Request::is('fees*') ? 'active' : '' }}">
                <span class="icon">💳</span> <span class="link-text">Fees</span>
            </a>

            <div class="nav-category">System</div>
            <a href="/announcements" data-label="Announcements" class="link {{ Request::is('announcements*') ? 'active' : '' }}">
                <span class="icon">📢</span> <span class="link-text">Announcements</span>
            </a>
            <a href="{{ route('discipline.index') }}" data-label="Discipline" class="link {{ Request::is('discipline*') ? 'active' : '' }}">
                <span class="icon">⚖️</span> <span class="link-text">Discipline</span>
            </a>
            <a href="{{ route('admin.actions.index') }}" data-label="Actions" class="link {{ Request::is('admin/actions*') ? 'active' : '' }}">
                <span class="icon">⚡</span> <span class="link-text">Actions</span>
            </a>
            <a href="/admin/dashboard" data-label="Admin" class="link {{ Request::is('admin/*') ? 'active' : '' }}">
                <span class="icon">🛡️</span> <span class="link-text">Admin</span>
            </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <button type="button" id="themeToggleBtn" data-label="Dark Mode" class="theme-toggle-btn">
            <span class="icon" id="themeIcon">🌙</span> <span class="link-text" id="themeLabel">Dark Mode</span>
        </button>
        @unless($isTeacherUser || $isGuardianUser)
            <a href="{{ route('school.settings') }}" data-label="Settings" class="link settings {{ Request::is('settings*') ? 'active' : '' }}">
                <span class="icon">⚙️</span> <span class="link-text">Settings</span>
            </a>
        @endunless
        <form method="POST" action="/logout">
            @csrf
            @method('DELETE')
            <button type="submit" data-label="Log out" class="logout-btn">
                <span class="icon">🚪</span> <span class="link-text">Log out</span>
            </button>
        </form>
    </div>
</aside>
<style>
    .sidebar {
        width: 260px;
        background-color: var(--sidebar-bg, #11162c);
        border-right: 1px solid var(--sidebar-border, #1e2647);
        display: flex;
        flex-direction: column;
        transition: width 0.3s ease, transform 0.3s ease, background-color 0.25s ease, border-color 0.25s ease;
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        z-index: 1000;
        box-sizing: border-box;
    }

    .sidebar.collapsed {
        width: 72px;
    }

    .header {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 16px;
        border-bottom: 1px solid var(--sidebar-border, #1e2647);
        position: relative;
        background-color: transparent;
        flex-shrink: 0;
    }

    .header-top {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 8px;
        width: 100%;
        overflow: hidden;
    }

    .logo-img {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        object-fit: cover;
        border: 1px solid var(--sidebar-border, #1e2647);
    }

    .school-name {
        font-size: 13px;
        font-weight: 700;
        color: var(--text-primary, #f1f5f9);
        text-align: center;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
    }

    .sidebar-toggle-btn {
        position: absolute;
        top: 12px;
        right: 12px;
        background: transparent;
        border: none;
        font-size: 18px;
        cursor: pointer;
        color: var(--sidebar-text, #9aa5c4);
        padding: 4px 6px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .sidebar-toggle-btn:hover {
        background-color: var(--surface-hover, rgba(255, 255, 255, 0.08));
        color: var(--text-primary, #ffffff);
    }

    .sidebar.collapsed .header-top {
        display: none;
    }

    .sidebar.collapsed .header {
        justify-content: center;
        height: 70px;
    }

    .sidebar.collapsed .sidebar-toggle-btn {
        position: static;
    }

    .sidebar.collapsed .link-text,
    .sidebar.collapsed .nav-category {
        display: none;
    }

    .sidebar.collapsed .nav-links {
        overflow-x: visible;
    }

    .nav-links {
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding: 12px;
        overflow-y: auto;
        flex-grow: 1;
        background-color: transparent;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .nav-links::-webkit-scrollbar {
        width: 0;
        height: 0;
        display: none;
    }

    .nav-category {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-muted, #6c789c);
        padding: 12px 10px 4px 10px;
        font-weight: 700;
    }

    .nav-links .link,
    .sidebar-footer .link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 8px;
        color: var(--sidebar-text, #9aa5c4);
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
        background-color: transparent;
        position: relative;
    }

    .nav-links .link:hover,
    .sidebar-footer .link:hover {
        background-color: var(--surface-hover, rgba(255, 255, 255, 0.08));
        color: var(--text-primary, #ffffff);
    }

    .nav-links .link.active {
        background-color: var(--accent, #5b5ce6);
        color: #ffffff;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(91, 92, 230, 0.35);
    }

    .icon {
        font-size: 18px;
        min-width: 24px;
        text-align: center;
        flex-shrink: 0;
    }

    .sidebar-footer {
        padding: 12px;
        border-top: 1px solid var(--sidebar-border, #1e2647);
        background-color: transparent;
        display: flex;
        flex-direction: column;
        gap: 4px;
        flex-shrink: 0;
    }

    .theme-toggle-btn {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 10px 12px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--sidebar-border, #1e2647);
        border-radius: 8px;
        color: var(--text-primary, #f1f5f9);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-align: left;
        transition: background-color 0.2s ease, border-color 0.2s ease;
        white-space: nowrap;
        position: relative;
    }

    .theme-toggle-btn:hover {
        background-color: rgba(255, 255, 255, 0.1);
    }

    .logout-btn {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 10px 12px;
        background: transparent;
        border: none;
        border-radius: 8px;
        color: var(--danger, #f87171);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-align: left;
        transition: background-color 0.2s ease;
        white-space: nowrap;
        position: relative;
    }

    .logout-btn:hover {
        background-color: var(--danger-soft, rgba(248, 113, 113, 0.14));
    }

    /* Hover label tooltip when sidebar is collapsed to icons */
    .sidebar.collapsed [data-label]:hover::after {
        content: attr(data-label);
        position: fixed;
        left: 80px;
        background-color: var(--tooltip-bg, #0f172a);
        color: var(--tooltip-text, #f8fafc);
        border: 1px solid var(--sidebar-border, #1e2647);
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 600;
        white-space: nowrap;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
        z-index: 2000;
        pointer-events: none;
    }

    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }
        .sidebar.mobile-open {
            transform: translateX(0);
        }
    }
</style>

<script>
    (() => {
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const themeBtn = document.getElementById('themeToggleBtn');
        const themeIcon = document.getElementById('themeIcon');
        const themeLabel = document.getElementById('themeLabel');

        function syncThemeUI() {
            const isDark = document.documentElement.classList.contains('dark');
            const modeText = isDark ? 'Light Mode' : 'Dark Mode';
            if (themeIcon) themeIcon.textContent = isDark ? '☀️' : '🌙';
            if (themeLabel) themeLabel.textContent = modeText;
            if (themeBtn) themeBtn.setAttribute('data-label', modeText);
        }

        syncThemeUI();

        themeBtn?.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
            const isDark = document.documentElement.classList.contains('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            syncThemeUI();
        });

        toggleBtn?.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('mobile-open');
                overlay?.classList.toggle('active');
            } else {
                sidebar.classList.toggle('collapsed');
            }
        });

        overlay?.addEventListener('click', () => {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');
        });
    })();
</script>
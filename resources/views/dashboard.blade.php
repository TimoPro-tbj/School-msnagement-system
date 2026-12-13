<x-layout>
    <style>
        .dash-page {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .welcome-banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            background: linear-gradient(135deg, #16233b 0%, #0b1324 100%);
            color: #ffffff;
            padding: 1.35rem 1.75rem;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(11, 19, 36, 0.18);
        }

        .welcome-banner h1 {
            margin: 0 0 0.3rem 0;
            font-size: 1.4rem;
            font-weight: 700;
            color: #ffffff;
        }

        .welcome-banner p {
            margin: 0;
            font-size: 0.88rem;
            color: #cbd5e1;
        }

        .welcome-clock {
            text-align: right;
        }

        .welcome-clock .time {
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            line-height: 1.15;
        }

        .welcome-clock .date {
            font-size: 0.8rem;
            color: #cbd5e1;
            margin-top: 0.2rem;
        }

        .kpi-row-top,
        .kpi-row-bottom {
            display: grid;
            grid-template-columns: repeat(5, minmax(170px, 1fr));
            gap: 0.9rem;
        }

        @media (max-width: 1200px) {
            .kpi-row-top, .kpi-row-bottom {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

        .kpi-tile {
            border-radius: 10px;
            padding: 0.95rem 1rem;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 92px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .kpi-tile:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.18);
        }

        .tile-navy { background: linear-gradient(135deg, #16284c 0%, #1e3a6e 100%); }
        .tile-emerald { background: linear-gradient(135deg, #109b63 0%, #16b979 100%); }
        .tile-azure { background: linear-gradient(135deg, #1d70b8 0%, #2b8ae0 100%); }
        .tile-violet { background: linear-gradient(135deg, #6d3fd8 0%, #8354eb 100%); }
        .tile-magenta { background: linear-gradient(135deg, #c92a7c 0%, #e13d92 100%); }
        .tile-green { background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%); }
        .tile-crimson { background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%); }
        .tile-amber { background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%); }
        .tile-cyan { background: linear-gradient(135deg, #0284c7 0%, #0ea5e9 100%); }
        .tile-red { background: linear-gradient(135deg, #e11d48 0%, #f43f5e 100%); }

        .kpi-main {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem;
        }

        .kpi-num {
            font-size: 1.45rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .kpi-title {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            opacity: 0.92;
            margin-top: 0.2rem;
        }

        .kpi-pill {
            color: #ffffff;
            text-decoration: none;
            font-size: 0.7rem;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.18);
            padding: 0.22rem 0.5rem;
            border-radius: 5px;
            white-space: nowrap;
            transition: background 0.2s ease;
        }

        .kpi-pill:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .kpi-sub {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 0.65rem;
            font-size: 0.72rem;
            opacity: 0.92;
        }

        .notice-strip {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            background: var(--surface-card);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            border-left: 4px solid #f59e0b;
            border-radius: 10px;
            padding: 0.85rem 1.15rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .notice-actions {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .notice-btn {
            background: #f59e0b;
            color: #ffffff;
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0.38rem 0.75rem;
            border-radius: 6px;
            white-space: nowrap;
        }

        .notice-btn:hover {
            background: #d97706;
        }

        .dismiss-banner-btn {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            font-size: 1.25rem;
            line-height: 1;
            cursor: pointer;
            padding: 0 0.25rem;
        }

        .dismiss-banner-btn:hover {
            color: #ef4444;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(260px, 1fr));
            gap: 1.1rem;
        }

        @media (max-width: 1024px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
        }

        .chart-card {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.15rem 1.25rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .chart-title {
            margin: 0;
            font-size: 0.98rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .chart-subtitle {
            margin: 0.15rem 0 0.85rem 0;
            font-size: 0.76rem;
            color: var(--text-muted);
        }

        .chart-wrap {
            position: relative;
            height: 225px;
            width: 100%;
        }

        .discipline-box {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-left: 4px solid var(--accent, #2563eb);
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .discipline-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .discipline-head h3 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .discipline-head p {
            margin: 0.15rem 0 0 0;
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .discipline-link {
            background: var(--accent, #2563eb);
            color: #ffffff;
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0.42rem 0.85rem;
            border-radius: 7px;
            white-space: nowrap;
        }

        .discipline-link:hover {
            opacity: 0.92;
        }

        .discipline-metrics {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(135px, 1fr));
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .discipline-metric {
            background: var(--surface-muted);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 0.75rem 0.9rem;
        }

        .discipline-metric-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .discipline-metric-val {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-top: 0.2rem;
        }

        .discipline-list {
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
        }

        .discipline-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.6rem;
            background: var(--surface-muted);
            border: 1px solid var(--border-color);
            border-radius: 9px;
            padding: 0.65rem 0.9rem;
            font-size: 0.84rem;
        }

        .disc-badge {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
        }

        .disc-open { background: rgba(245, 158, 11, 0.16); color: #d97706; }
        .disc-escalated { background: rgba(239, 68, 68, 0.16); color: #ef4444; }
        .disc-resolved { background: rgba(22, 163, 74, 0.16); color: #16a34a; }

        .school-identity-box {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.15rem 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .school-identity-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 1.15rem;
        }

        .identity-item {
            background: var(--surface-muted);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 0.85rem 1rem;
            min-width: 0;
        }

        .identity-item h3 {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            margin: 0 0 0.4rem 0;
        }

        .identity-text {
            font-size: 0.92rem;
            font-weight: 700;
            line-height: 1.5;
            color: var(--text-primary);
            margin: 0;
            white-space: pre-line;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .identity-text.clamped {
            max-height: 88px;
            overflow-y: auto;
            padding-right: 4px;
            scrollbar-width: thin;
        }

        .identity-toggle-btn {
            margin-top: 0.45rem;
            background: transparent;
            border: none;
            padding: 0;
            color: var(--accent);
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
        }

        .identity-toggle-btn:hover {
            text-decoration: underline;
        }

        .fade-out-up {
            animation: fadeOutUp 0.4s ease forwards;
        }

        @keyframes fadeOutUp {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(-10px); }
        }

        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--surface-card);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            padding: 12px 18px;
            border-radius: 8px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
            animation: slideUp 0.4s ease forwards, fadeOut 4s ease forwards;
            z-index: 1200;
        }

        .toast-success { border-left: 4px solid #10b981; }
        .toast-error { border-left: 4px solid #ef4444; }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeOut {
            0%, 80% { opacity: 1; }
            100% { opacity: 0; transform: translateY(16px); }
        }
    </style>

    @php
        $anthemText = $school?->anthem ?? 'Hail our noble institution, beacon of hope...';
        $isLongAnthem = mb_strlen($anthemText) > 160 || substr_count($anthemText, "\n") >= 3;

        $schoolIdForDiscipline = $school?->id ?? ($user->school_id ?? null);
        $recentDisciplineCases = $disciplineCases ?? ($schoolIdForDiscipline
            ? \App\Models\Discipline::with('student')
                ->where('school_id', $schoolIdForDiscipline)
                ->latest('incident_date')
                ->latest('id')
                ->take(3)
                ->get()
            : collect());

        $disciplineStats = $disciplineStats ?? ($schoolIdForDiscipline
            ? [
                'total'     => \App\Models\Discipline::where('school_id', $schoolIdForDiscipline)->count(),
                'open'      => \App\Models\Discipline::where('school_id', $schoolIdForDiscipline)->where('status', 'open')->count(),
                'escalated' => \App\Models\Discipline::where('school_id', $schoolIdForDiscipline)->where('status', 'escalated')->count(),
                'resolved'  => \App\Models\Discipline::where('school_id', $schoolIdForDiscipline)->where('status', 'resolved')->count(),
            ]
            : ['total' => 0, 'open' => 0, 'escalated' => 0, 'resolved' => 0]);
    @endphp

    <div class="dash-page">
        <div class="welcome-banner">
            <div>
                <h1>Welcome back, {{ $user->name ?? 'Admin User' }}</h1>
                <p>Here's the complete picture of {{ $school?->school_name ?? 'your school' }} today — Role: {{ ucfirst($user->role ?? 'Admin') }}</p>
            </div>
            <div class="welcome-clock">
                <div class="time" id="liveClock">{{ now()->format('h:i:s A') }}</div>
                <div class="date">{{ now()->format('l, F j, Y') }}</div>
            </div>
        </div>

        <div class="kpi-row-top">
            <div class="kpi-tile tile-navy">
                <div class="kpi-main">
                    <div>
                        <div class="kpi-num">{{ $studentsCount ?? 0 }}</div>
                        <div class="kpi-title">Active Students</div>
                    </div>
                    @if($user->role === 'admin')
                        <a href="#student-popup" class="kpi-pill">+ Add Student</a>
                    @endif
                </div>
                <div class="kpi-sub">
                    <span>Students</span>
                    <a href="/students/show" class="kpi-pill">View</a>
                </div>
            </div>

            <div class="kpi-tile tile-emerald">
                <div class="kpi-main">
                    <div>
                        <div class="kpi-num">{{ $teachersCount ?? 0 }}</div>
                        <div class="kpi-title">Teachers</div>
                    </div>
                    @if($user->role === 'admin')
                        <a href="#teacher-popup" class="kpi-pill">+ Add Teacher</a>
                    @endif
                </div>
                <div class="kpi-sub">
                    <span>Teaching staff</span>
                    <a href="/teachers/show" class="kpi-pill">View</a>
                </div>
            </div>

            <div class="kpi-tile tile-azure">
                <div class="kpi-main">
                    <div>
                        <div class="kpi-num">{{ $coursesCount ?? 0 }}</div>
                        <div class="kpi-title">Classes & Courses</div>
                    </div>
                    @if($user->role === 'admin')
                        <a href="#course-popup" class="kpi-pill">+ Add Course</a>
                    @endif
                </div>
                <div class="kpi-sub">
                    <span>Courses</span>
                    <a href="/courses/show" class="kpi-pill">View</a>
                </div>
            </div>

            <div class="kpi-tile tile-violet">
                <div class="kpi-main">
                    <div>
                        <div class="kpi-num">{{ $timetables->count() ?? 0 }}</div>
                        <div class="kpi-title">Timetable Slots</div>
                    </div>
                    <a href="{{ route('terms-programs.index') }}" class="kpi-pill">Structure</a>
                </div>
                <div class="kpi-sub">
                    <span>Terms & programs</span>
                    <a href="{{ route('terms-programs.index') }}" class="kpi-pill">Open</a>
                </div>
            </div>

            <div class="kpi-tile tile-magenta">
                <div class="kpi-main">
                    <div>
                        <div class="kpi-num">{{ $guardiansCount ?? 0 }}</div>
                        <div class="kpi-title">Guardians</div>
                    </div>
                    <a href="/guardians/index" class="kpi-pill">Manage</a>
                </div>
                <div class="kpi-sub">
                    <span>Parents & contacts</span>
                    <a href="/guardians/index" class="kpi-pill">View</a>
                </div>
            </div>
        </div>

        <div class="kpi-row-bottom">
            <div class="kpi-tile tile-green">
                <div class="kpi-main">
                    <div>
                        <div class="kpi-num">{{ number_format($totalFeesCollected ?? 0, 2) }}</div>
                        <div class="kpi-title">Fees Collected</div>
                    </div>
                    <a href="/fees" class="kpi-pill">+ Record</a>
                </div>
                <div class="kpi-sub">
                    <span>{{ $paidFeesCount ?? 0 }} paid</span>
                    <a href="/fees" class="kpi-pill">Fees</a>
                </div>
            </div>

            <div class="kpi-tile tile-crimson">
                <div class="kpi-main">
                    <div>
                        <div class="kpi-num">{{ number_format($totalFeesPending ?? 0, 2) }}</div>
                        <div class="kpi-title">Outstanding Balance</div>
                    </div>
                </div>
                <div class="kpi-sub">
                    <span>{{ $pendingFeesCount ?? 0 }} open</span>
                    <a href="/fees" class="kpi-pill">Review</a>
                </div>
            </div>

            <div class="kpi-tile tile-amber">
                <div class="kpi-main">
                    <div>
                        <div class="kpi-num">{{ $presentTodayCount ?? 0 }}/{{ $studentsCount ?? 0 }}</div>
                        <div class="kpi-title">Today's Attendance</div>
                    </div>
                    <a href="/attendance" class="kpi-pill">Mark Now</a>
                </div>
                <div class="kpi-sub">
                    <span>{{ $absentTodayCount ?? 0 }} absent, {{ $lateTodayCount ?? 0 }} late</span>
                </div>
            </div>

            <div class="kpi-tile tile-cyan">
                <div class="kpi-main">
                    <div>
                        <div class="kpi-num">{{ $examResults->count() ?? 0 }}</div>
                        <div class="kpi-title">Exam Results</div>
                    </div>
                    <a href="/exam-results" class="kpi-pill">Grades</a>
                </div>
                <div class="kpi-sub">
                    <span>Avg score: {{ $averageExamScore ?? 0 }}%</span>
                </div>
            </div>

            <div class="kpi-tile tile-red">
                <div class="kpi-main">
                    <div>
                        <div class="kpi-num">{{ $announcements->count() ?? 0 }}</div>
                        <div class="kpi-title">Announcements</div>
                    </div>
                    <a href="/announcements" class="kpi-pill">Notices</a>
                </div>
                <div class="kpi-sub">
                    <span>School board</span>
                    <a href="/announcements" class="kpi-pill">Open</a>
                </div>
            </div>
        </div>

        @if(!empty($latestAnnouncement))
            <div id="announcement-banner" class="notice-strip">
                <div>
                    <strong>Notice Board:</strong> {{ $latestAnnouncement }}
                </div>
                <div class="notice-actions">
                    <a href="/announcements" class="notice-btn">View Notices</a>
                    @if($user->role === 'admin')
                        <button type="button" class="dismiss-banner-btn" aria-label="Dismiss">&times;</button>
                    @endif
                </div>
            </div>
        @endif

        <div class="charts-grid">
            <div class="chart-card">
                <h3 class="chart-title">Attendance — Last 7 Days</h3>
                <p class="chart-subtitle">Present, late, and absent counts</p>
                <div class="chart-wrap">
                    <canvas id="attendanceBarChart"></canvas>
                </div>
            </div>

            <div class="chart-card">
                <h3 class="chart-title">Fee Collection — Last 7 Days</h3>
                <p class="chart-subtitle">Recorded fee payments over the past week</p>
                <div class="chart-wrap">
                    <canvas id="feeLineChart"></canvas>
                </div>
            </div>

            <div class="chart-card">
                <h3 class="chart-title">Student Gender Mix</h3>
                <p class="chart-subtitle">Distribution across enrolled students</p>
                <div class="chart-wrap">
                    <canvas id="genderDoughnutChart"></canvas>
                </div>
            </div>
        </div>

        <div class="discipline-box">
            <div class="discipline-head">
                <div>
                    <h3>⚖️ Discipline Cases</h3>
                    <p>Summary of student conduct cases for {{ $school?->school_name ?? 'your school' }}</p>
                </div>
                <a href="{{ route('discipline.index') }}" class="discipline-link">Manage Cases →</a>
            </div>

            <div class="discipline-metrics">
                <div class="discipline-metric">
                    <div class="discipline-metric-label">Total Cases</div>
                    <div class="discipline-metric-val">{{ $disciplineStats['total'] }}</div>
                </div>
                <div class="discipline-metric">
                    <div class="discipline-metric-label">Open</div>
                    <div class="discipline-metric-val" style="color:#d97706;">{{ $disciplineStats['open'] }}</div>
                </div>
                <div class="discipline-metric">
                    <div class="discipline-metric-label">Escalated</div>
                    <div class="discipline-metric-val" style="color:#ef4444;">{{ $disciplineStats['escalated'] }}</div>
                </div>
                <div class="discipline-metric">
                    <div class="discipline-metric-label">Resolved</div>
                    <div class="discipline-metric-val" style="color:#16a34a;">{{ $disciplineStats['resolved'] }}</div>
                </div>
            </div>

            <div class="discipline-list">
                @forelse($recentDisciplineCases as $dCase)
                    <div class="discipline-item">
                        <div>
                            <strong>{{ $dCase->student?->name ?? 'Student #' . $dCase->student_id }}</strong>
                            <span>— {{ $dCase->incident_type }}</span>
                            <span style="color:var(--text-muted); font-size:0.78rem;">
                                ({{ $dCase->incident_date?->format('Y-m-d') ?? $dCase->incident_date }})
                            </span>
                        </div>
                        <span class="disc-badge disc-{{ $dCase->status }}">{{ $dCase->status }}</span>
                    </div>
                @empty
                    <div style="color:var(--text-muted); font-size:0.84rem;">
                        No discipline cases recorded yet.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="school-identity-box">
            <div class="school-identity-grid">
                <div class="identity-item">
                    <h3>Vision</h3>
                    <p class="identity-text">{{ $school?->vision ?? 'Empowering academic brilliance and character.' }}</p>
                </div>
                <div class="identity-item">
                    <h3>Motto</h3>
                    <p class="identity-text">{{ $school?->motto ?? 'Knowledge, Integrity, Excellence' }}</p>
                </div>
                <div class="identity-item">
                    <h3>School Anthem</h3>
                    <p id="anthemBody" class="identity-text {{ $isLongAnthem ? 'clamped' : '' }}">{{ $anthemText }}</p>
                    @if($isLongAnthem)
                        <button type="button" id="anthemToggleBtn" class="identity-toggle-btn" onclick="toggleAnthemExpand()">Expand Anthem</button>
                    @endif
                </div>
                <div class="identity-item">
                    <h3>School Code</h3>
                    <p class="identity-text">{{ $school?->school_code ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($user->role === 'admin')
        <div class="card-grid">
            @include('create.teachers')
            @include('create.courses')
            @include('create.students')
        </div>
    @endif

    @if(session('success'))
        <div id="toast" class="toast toast-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div id="toast" class="toast toast-error">
            {{ $errors->first() }}
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        function toggleAnthemExpand() {
            const body = document.getElementById("anthemBody");
            const btn = document.getElementById("anthemToggleBtn");
            if (!body || !btn) return;
            const isClamped = body.classList.toggle("clamped");
            btn.textContent = isClamped ? "Expand Anthem" : "Collapse Anthem";
        }

        document.addEventListener("DOMContentLoaded", () => {
            const clockEl = document.getElementById("liveClock");
            if (clockEl) {
                setInterval(() => {
                    clockEl.textContent = new Date().toLocaleTimeString([], {
                        hour: "2-digit",
                        minute: "2-digit",
                        second: "2-digit"
                    });
                }, 1000);
            }

            const banner = document.getElementById("announcement-banner");
            if (banner) {
                const dismissBtn = banner.querySelector(".dismiss-banner-btn");
                if (dismissBtn) {
                    const message = banner.textContent;
                    if (localStorage.getItem("dismissed_announcement") === message) {
                        banner.style.display = "none";
                    }
                    dismissBtn.addEventListener("click", () => {
                        banner.classList.add("fade-out-up");
                        setTimeout(() => {
                            banner.style.display = "none";
                            localStorage.setItem("dismissed_announcement", message);
                        }, 400);
                    });
                }
            }

            if (typeof Chart === "undefined") return;

            const isDark = () => document.documentElement.classList.contains("dark");
            const gridColor = () => isDark() ? "rgba(154, 165, 196, 0.14)" : "rgba(15, 23, 42, 0.08)";
            const tickColor = () => isDark() ? "#9aa5c4" : "#475569";

            const labels = @json($chartLabels);
            const presentData = @json($presentSeries);
            const lateData = @json($lateSeries);
            const absentData = @json($absentSeries);
            const feeData = @json($feeSeries);
            const genderData = @json([$maleCount, $femaleCount, $otherGenderCount]);

            const charts = [];

            const barCanvas = document.getElementById("attendanceBarChart");
            if (barCanvas) {
                charts.push(new Chart(barCanvas, {
                    type: "bar",
                    data: {
                        labels,
                        datasets: [
                            { label: "Present", data: presentData, backgroundColor: "#16a34a", borderRadius: 4 },
                            { label: "Late", data: lateData, backgroundColor: "#f59e0b", borderRadius: 4 },
                            { label: "Absent", data: absentData, backgroundColor: "#ef4444", borderRadius: 4 }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: { stacked: true, grid: { display: false }, ticks: { color: tickColor() } },
                            y: { stacked: true, beginAtZero: true, grid: { color: gridColor() }, ticks: { color: tickColor(), precision: 0 } }
                        },
                        plugins: { legend: { position: "bottom", labels: { color: tickColor(), boxWidth: 10 } } }
                    }
                }));
            }

            const lineCanvas = document.getElementById("feeLineChart");
            if (lineCanvas) {
                charts.push(new Chart(lineCanvas, {
                    type: "line",
                    data: {
                        labels,
                        datasets: [{
                            label: "Collected",
                            data: feeData,
                            borderColor: "#16a34a",
                            backgroundColor: "rgba(22, 163, 74, 0.14)",
                            fill: true,
                            tension: 0.35,
                            pointRadius: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: { grid: { display: false }, ticks: { color: tickColor() } },
                            y: { beginAtZero: true, grid: { color: gridColor() }, ticks: { color: tickColor() } }
                        },
                        plugins: { legend: { display: false } }
                    }
                }));
            }

            const doughnutCanvas = document.getElementById("genderDoughnutChart");
            if (doughnutCanvas) {
                charts.push(new Chart(doughnutCanvas, {
                    type: "doughnut",
                    data: {
                        labels: ["Male", "Female", "Other"],
                        datasets: [{
                            data: genderData,
                            backgroundColor: ["#1e3a6e", "#e13d92", "#94a3b8"],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: "66%",
                        plugins: { legend: { position: "bottom", labels: { color: tickColor(), boxWidth: 10 } } }
                    }
                }));
            }

            document.getElementById("themeToggleBtn")?.addEventListener("click", () => {
                setTimeout(() => {
                    charts.forEach((chart) => {
                        if (chart.options.scales?.x?.ticks) chart.options.scales.x.ticks.color = tickColor();
                        if (chart.options.scales?.y?.ticks) chart.options.scales.y.ticks.color = tickColor();
                        if (chart.options.scales?.y?.grid) chart.options.scales.y.grid.color = gridColor();
                        if (chart.options.plugins?.legend?.labels) chart.options.plugins.legend.labels.color = tickColor();
                        chart.update();
                    });
                }, 50);
            });
        });
    </script>
</x-layout>
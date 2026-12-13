<x-layout>
@php
    $allowedCourseIds = $courses->pluck('id')->map(fn ($id) => (int) $id)->values();
    $defaultCourse = $courses->first();

    $dayOrder = [
        'Sunday' => 0,
        'Monday' => 1,
        'Tuesday' => 2,
        'Wednesday' => 3,
        'Thursday' => 4,
        'Friday' => 5,
        'Saturday' => 6,
    ];

    $now = now();
    $currentDayIdx = $dayOrder[$now->format('l')] ?? 1;
    $currentTimeStr = $now->format('H:i:s');

    $sortedPeriods = ($periods ?? collect())->sortBy(function ($p) use ($dayOrder, $currentDayIdx, $currentTimeStr) {
        $pDayIdx = $dayOrder[$p->day_of_week] ?? 7;
        $pStart = strlen((string) $p->start_time) === 5 ? $p->start_time . ':00' : (string) $p->start_time;

        $dayDiff = ($pDayIdx - $currentDayIdx + 7) % 7;
        if ($dayDiff === 0 && $pStart < $currentTimeStr) {
            $dayDiff = 7;
        }

        return sprintf('%02d-%s', $dayDiff, $pStart);
    })->values();

    $upcomingPeriod = $sortedPeriods->first();
@endphp

<style>
.td-shell {
    --surface: var(--bg-surface, var(--card-bg, #ffffff));
    --surface-subtle: var(--bg-subtle, var(--surface-2, #f8fafc));
    --surface-header: var(--table-header-bg, var(--bg-muted, #f1f5f9));
    --text-main: var(--text-primary, var(--text-color, #0f172a));
    --text-body: var(--text-secondary, #1e293b);
    --text-muted: var(--text-muted, #64748b);
    --border-subtle: var(--border-color, var(--border, #e2e8f0));
    --border-input: var(--input-border, var(--border-color, #cbd5e1));
    --accent-color: var(--accent, #2563eb);
    --accent-ring: color-mix(in srgb, var(--accent-color) 18%, transparent);
    --btn-text: var(--btn-primary-text, #ffffff);

    max-width: 1240px;
    margin: 1.5rem auto;
    padding: 0 1rem 2.5rem;
    color: var(--text-body);
}

:root[data-theme="dark"] .td-shell,
:root.dark .td-shell,
body.dark .td-shell,
body[data-theme="dark"] .td-shell,
.dark .td-shell,
[data-theme="dark"] .td-shell {
    --surface: #0b1120;
    --surface-subtle: #111827;
    --surface-header: #1e293b;
    --text-main: #f8fafc;
    --text-body: #e2e8f0;
    --text-muted: #94a3b8;
    --border-subtle: #1e293b;
    --border-input: #334155;
}

.td-shell input,
.td-shell select,
.td-shell option {
    background-color: var(--surface);
    color: var(--text-main);
}

/* Announcement Banner */
.announcement-banner {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    color: #ffffff;
    padding: 14px 44px 14px 20px;
    border-radius: 14px;
    margin-bottom: 1.25rem;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
    gap: 12px;
    border-left: 4px solid var(--accent-color);
}

.announcement-tag {
    background: rgba(59, 130, 246, 0.25);
    color: #93c5fd;
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.announcement-text p {
    margin: 0;
    font-weight: 600;
    font-size: 0.92rem;
}

.announcement-time {
    font-size: 0.78rem;
    color: #cbd5e1;
}

.dismiss-banner-btn {
    position: absolute;
    top: 8px;
    right: 12px;
    background: transparent;
    border: none;
    color: #fff;
    font-size: 1.35rem;
    line-height: 1;
    font-weight: bold;
    cursor: pointer;
    padding: 2px 6px;
    border-radius: 6px;
}

.dismiss-banner-btn:hover {
    color: #f87171;
    background: rgba(255, 255, 255, 0.08);
}

.restore-banner-btn {
    display: none;
    margin-bottom: 1rem;
    background: var(--surface);
    color: var(--accent-color);
    border: 1px solid var(--border-subtle);
    border-radius: 8px;
    padding: 0.45rem 0.85rem;
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
}

.fade-out-up {
    animation: fadeOutUp 0.35s ease forwards;
}

@keyframes fadeOutUp {
    from { opacity: 1; transform: translateY(0); }
    to { opacity: 0; transform: translateY(-12px); }
}

/* Header & Shortcuts */
.dashboard-header {
    margin-bottom: 1.5rem;
    padding: 1.35rem 1.5rem 1.35rem 2rem;
    position: relative;
    background: var(--surface);
    border: 1px solid var(--border-subtle);
    border-radius: 16px;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
}

.animated-line {
    width: 6px;
    height: calc(100% - 2rem);
    background: linear-gradient(180deg, #ef4444, #f59e0b, #10b981, #3b82f6, #8b5cf6);
    border-radius: 6px;
    position: absolute;
    left: 14px;
    top: 1rem;
    animation: pulseLine 4s linear infinite;
}

@keyframes pulseLine {
    0% { opacity: 0.65; }
    50% { opacity: 1; }
    100% { opacity: 0.65; }
}

.dashboard-header h1 {
    font-size: 1.8rem;
    font-weight: 800;
    color: var(--accent-color);
    margin: 0 0 0.25rem 0;
}

.dashboard-header h2 {
    font-size: 1.12rem;
    font-weight: 700;
    color: var(--text-main);
    margin: 0 0 0.2rem 0;
}

.dashboard-header p {
    margin: 0;
    font-size: 0.86rem;
    color: var(--text-muted);
}

.shortcuts-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 0.65rem;
    margin-top: 1.1rem;
}

.shortcut-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.5rem 0.9rem;
    border-radius: 10px;
    font-size: 0.82rem;
    font-weight: 700;
    text-decoration: none;
    background: var(--surface-subtle);
    color: var(--text-main);
    border: 1px solid var(--border-subtle);
    cursor: pointer;
    transition: transform 0.15s ease, border-color 0.15s ease;
}

.shortcut-pill:hover {
    transform: translateY(-1px);
    border-color: var(--accent-color);
}

.shortcut-pill.primary {
    background: var(--accent-color);
    color: var(--btn-text);
    border-color: var(--accent-color);
}

/* Upcoming Lesson Highlight */
.upcoming-card {
    background: linear-gradient(135deg, color-mix(in srgb, var(--accent-color) 12%, var(--surface)) 0%, var(--surface-subtle) 100%);
    border: 1px solid color-mix(in srgb, var(--accent-color) 38%, var(--border-subtle));
    border-radius: 16px;
    padding: 1.3rem 1.5rem;
    margin-bottom: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.upcoming-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    background: var(--accent-color);
    color: var(--btn-text);
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
    margin-bottom: 0.45rem;
}

.upcoming-title {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--text-main);
}

.upcoming-meta {
    margin-top: 0.3rem;
    font-size: 0.88rem;
    color: var(--text-muted);
    font-weight: 600;
}

/* KPI Grid */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.1rem;
    margin-bottom: 1.5rem;
}

.stat-card {
    background: var(--surface);
    border: 1px solid var(--border-subtle);
    border-radius: 14px;
    padding: 1.2rem;
    text-align: center;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
}

.stat-title {
    font-size: 0.75rem;
    color: var(--text-muted);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 0.4rem;
}

.stat-value {
    font-size: 1.65rem;
    font-weight: 800;
    color: var(--accent-color);
}

/* Panels & Tables */
.panel-box {
    background: var(--surface);
    border: 1px solid var(--border-subtle);
    border-radius: 16px;
    padding: 1.4rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
}

.panel-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.6rem;
    margin-bottom: 1rem;
    padding-bottom: 0.7rem;
    border-bottom: 1px solid var(--border-subtle);
}

.panel-head h3 {
    margin: 0;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--text-main);
}

.readonly-badge {
    font-size: 0.72rem;
    font-weight: 700;
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
    background: var(--surface-header);
    color: var(--text-muted);
    border: 1px solid var(--border-subtle);
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.88rem;
}

.data-table th {
    text-align: left;
    padding: 0.75rem 0.9rem;
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--text-muted);
    background: var(--surface-header);
    border-bottom: 1px solid var(--border-subtle);
}

.data-table td {
    padding: 0.8rem 0.9rem;
    border-bottom: 1px solid var(--border-subtle);
    color: var(--text-body);
}

.data-table tr.upcoming-row td {
    background: color-mix(in srgb, var(--accent-color) 10%, transparent);
    font-weight: 600;
}

.marks-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
    gap: 0.9rem;
}

.field-col label {
    display: block;
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--text-muted);
    margin-bottom: 0.3rem;
}

.field-col select,
.field-col input {
    width: 100%;
    padding: 0.6rem 0.75rem;
    border-radius: 8px;
    border: 1px solid var(--border-input);
    background: var(--surface-subtle);
    color: var(--text-main);
    font-size: 0.88rem;
    box-sizing: border-box;
}

.field-col select:focus,
.field-col input:focus {
    outline: none;
    border-color: var(--accent-color);
    box-shadow: 0 0 0 3px var(--accent-ring);
}

.btn-save-marks {
    margin-top: 1rem;
    background: var(--accent-color);
    color: var(--btn-text);
    border: none;
    border-radius: 9px;
    padding: 0.65rem 1.3rem;
    font-weight: 700;
    font-size: 0.9rem;
    cursor: pointer;
}

.btn-mini-mark {
    background: var(--surface-subtle);
    color: var(--accent-color);
    border: 1px solid color-mix(in srgb, var(--accent-color) 40%, var(--border-subtle));
    border-radius: 7px;
    padding: 0.35rem 0.65rem;
    font-size: 0.76rem;
    font-weight: 700;
    cursor: pointer;
}

/* Popup Modal */
.td-modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(2, 6, 23, 0.65);
    backdrop-filter: blur(2px);
    z-index: 3000;
    justify-content: center;
    align-items: center;
    padding: 1rem;
}

.td-modal-backdrop.open {
    display: flex;
}

.td-modal-card {
    width: 100%;
    max-width: 540px;
    background: var(--surface);
    color: var(--text-body);
    border: 1px solid var(--border-subtle);
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 24px 48px rgba(0, 0, 0, 0.35);
    position: relative;
}

.td-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 0.75rem;
    margin-bottom: 1rem;
    border-bottom: 1px solid var(--border-subtle);
}

.td-modal-header h3 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 800;
    color: var(--text-main);
}

.td-modal-close {
    background: transparent;
    border: none;
    color: var(--text-muted);
    font-size: 1.4rem;
    cursor: pointer;
    line-height: 1;
}

.td-modal-close:hover {
    color: var(--text-main);
}

.ann-stack {
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
}

.ann-row {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    padding: 0.75rem 1rem;
    border-radius: 10px;
    background: var(--surface-subtle);
    border: 1px solid var(--border-subtle);
}
</style>

<div class="td-shell">
    @if(session('success'))
        <div style="background:rgba(22,163,74,0.14); border:1px solid rgba(22,163,74,0.35); color:#16a34a; padding:0.75rem 1rem; border-radius:10px; margin-bottom:1rem; font-weight:700;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:rgba(220,38,38,0.14); border:1px solid rgba(220,38,38,0.35); color:#ef4444; padding:0.75rem 1rem; border-radius:10px; margin-bottom:1rem; font-weight:700;">
            {{ $errors->first() }}
        </div>
    @endif

    <button type="button" id="restoreAnnouncementBtn" class="restore-banner-btn" onclick="restoreAnnouncementBanner()">
        📢 Show Latest Notice Board
    </button>

    <!-- Announcement Banner -->
    <div id="announcement-banner" class="announcement-banner">
        <div style="display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap;">
            <span class="announcement-tag">Notice Board</span>
            <div class="announcement-text">
                <p id="announcementBannerText">{{ $latestAnnouncement ?? 'No announcements yet' }}</p>
            </div>
        </div>
        <div class="announcement-action">
            <span class="announcement-time">{{ $announcements->first()?->created_at?->diffForHumans() ?? 'Latest Update' }}</span>
        </div>
        <button type="button" class="dismiss-banner-btn" aria-label="Dismiss">&times;</button>
    </div>

    <!-- Dashboard Header & Quick Shortcuts -->
    <div class="dashboard-header">
        <div class="animated-line"></div>
        <h1>{{ $school?->school_name ?? $school?->schoolname ?? 'No school' }}</h1>
        <h2>Welcome, {{ $teacher->teacher_name ?? auth()->user()?->name }}</h2>
        <p>
            Staff ID: <strong>{{ $teacher->staff_id ?? 'N/A' }}</strong>
            &bull; Subject: <strong>{{ $courses->pluck('course_name')->join(', ') ?: 'Not Assigned' }}</strong>
        </p>

        <div class="shortcuts-bar">
            <button type="button" class="shortcut-pill primary" onclick="openMarksModal()">
                ✏️ Quick Marks Popup
            </button>
            <a href="#upcoming-lesson" class="shortcut-pill">⏰ Upcoming Lesson</a>
            <a href="#teacher-periods" class="shortcut-pill">🗓️ My Periods</a>
            <a href="#teacher-students" class="shortcut-pill">🎓 My Students</a>
            <a href="#teacher-announcements" class="shortcut-pill">📢 Announcements</a>
        </div>
    </div>

    <!-- Upcoming Lesson Highlight -->
    <div class="upcoming-card" id="upcoming-lesson">
        <div>
            <span class="upcoming-badge">⏰ Upcoming Lesson</span>
            @if($upcomingPeriod)
                <h3 class="upcoming-title">
                    {{ $upcomingPeriod->course?->course_name ?? 'Assigned Lesson' }}
                </h3>
                <div class="upcoming-meta">
                    <strong>{{ $upcomingPeriod->day_of_week }}</strong>
                    &bull; {{ substr((string) $upcomingPeriod->start_time, 0, 5) }} - {{ substr((string) $upcomingPeriod->end_time, 0, 5) }}
                    &bull; Room/Stream: <strong>{{ $upcomingPeriod->courseRoom?->room_name ?? $upcomingPeriod->room ?? 'N/A' }}</strong>
                </div>
            @else
                <h3 class="upcoming-title">No Upcoming Lesson Scheduled</h3>
                <div class="upcoming-meta">Your timetable periods will appear here once assigned.</div>
            @endif
        </div>
        @if($upcomingPeriod)
            <button type="button" class="shortcut-pill primary" onclick="openMarksModal({{ $upcomingPeriod->course_id ?? 'null' }})">
                Record Subject Marks
            </button>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="dashboard-grid">
        <div class="stat-card">
            <div class="stat-title">Assigned Subject(s)</div>
            <div class="stat-value">{{ $courses->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-title">Timetable Periods</div>
            <div class="stat-value">{{ $periods->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-title">Class Students</div>
            <div class="stat-value">{{ $students->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-title">Recorded Marks</div>
            <div class="stat-value">{{ $examResults->count() }}</div>
        </div>
    </div>

    <!-- Read-Only Timetable Periods -->
    <div class="panel-box" id="teacher-periods">
        <div class="panel-head">
            <h3>Your Timetable Periods</h3>
            <span class="readonly-badge">Read-Only (Cannot Edit Timetable)</span>
        </div>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Subject</th>
                        <th>Room / Stream</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sortedPeriods as $period)
                        @php $isUpcoming = $upcomingPeriod && (int) $upcomingPeriod->id === (int) $period->id; @endphp
                        <tr class="{{ $isUpcoming ? 'upcoming-row' : '' }}">
                            <td><strong>{{ $period->day_of_week }}</strong></td>
                            <td>{{ substr((string) $period->start_time, 0, 5) }} - {{ substr((string) $period->end_time, 0, 5) }}</td>
                            <td>{{ $period->course?->course_name ?? 'N/A' }}</td>
                            <td>{{ $period->courseRoom?->room_name ?? $period->room ?? 'N/A' }}</td>
                            <td>
                                @if($isUpcoming)
                                    <span class="upcoming-badge" style="margin:0;">Next Up</span>
                                @else
                                    <span style="color:var(--text-muted); font-size:0.8rem;">Scheduled</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; color:var(--text-muted); padding:1.5rem;">
                                No timetable periods assigned yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Students in Teacher's Class -->
    <div class="panel-box" id="teacher-students">
        <div class="panel-head">
            <h3>Students in Your Class</h3>
            <span style="font-size:0.82rem; color:var(--text-muted); font-weight:700;">{{ $students->count() }} Students</span>
        </div>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Subject</th>
                        <th>Room / Stream</th>
                        <th>Latest Score</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        @php
                            $latestResult = $student->examResults
                                ->whereIn('course_id', $allowedCourseIds)
                                ->sortByDesc('created_at')
                                ->first();
                        @endphp
                        <tr>
                            <td><strong>{{ $student->name }}</strong></td>
                            <td>{{ $student->course?->course_name ?? ($defaultCourse?->course_name ?? 'N/A') }}</td>
                            <td>{{ $student->courseRoom?->room_name ?? 'N/A' }}</td>
                            <td>
                                @if($latestResult)
                                    <strong>{{ $latestResult->score }}</strong> / {{ $latestResult->max_score }}
                                    <span style="color:var(--text-muted); font-size:0.78rem;">({{ $latestResult->exam_name }})</span>
                                @else
                                    <span style="color:var(--text-muted);">No score yet</span>
                                @endif
                            </td>
                            <td>
                                <button
                                    type="button"
                                    class="btn-mini-mark"
                                    onclick="openMarksModal({{ $student->course_id ?? ($defaultCourse?->id ?? 'null') }}, {{ $student->id }})"
                                >
                                    + Give Marks
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; color:var(--text-muted); padding:1.5rem;">
                                No students found for your assigned subject or class.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Inline Marks Form (Strictly Restricted to Teacher's Own Subject(s)) -->
    <div class="panel-box" id="assign-marks">
        <div class="panel-head">
            <h3>Assign Marks (Your Subject Only)</h3>
            <span style="font-size:0.8rem; color:var(--text-muted);">Visible on main admin dashboard</span>
        </div>

        @if($courses->isEmpty())
            <p style="color:var(--text-muted); margin:0;">No subject is assigned to your teacher profile yet. Contact an admin to assign your subject.</p>
        @else
            <form action="{{ route('exam_results.store') }}" method="POST" id="inlineMarksForm">
                @csrf
                <div class="marks-grid">
                    <div class="field-col">
                        <label for="inlineStudent">Student</label>
                        <select id="inlineStudent" name="student_id" required>
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">
                                    {{ $student->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field-col">
                        <label for="inlineCourse">Your Subject (Locked)</label>
                        <select id="inlineCourse" name="course_id" required>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" selected>{{ $course->course_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field-col">
                        <label for="inlineExam">Exam Name</label>
                        <input id="inlineExam" type="text" name="exam_name" placeholder="e.g. End of Term" required>
                    </div>

                    <div class="field-col">
                        <label for="inlineTerm">Term</label>
                        <input id="inlineTerm" type="text" name="term" placeholder="e.g. Term 3 2026" required>
                    </div>

                    <div class="field-col">
                        <label for="inlineScore">Score</label>
                        <input id="inlineScore" type="number" step="0.01" min="0" name="score" placeholder="80" required>
                    </div>

                    <div class="field-col">
                        <label for="inlineMaxScore">Max Score</label>
                        <input id="inlineMaxScore" type="number" step="0.01" min="1" name="max_score" value="100" required>
                    </div>
                </div>

                <button type="submit" class="btn-save-marks">Save Marks</button>
            </form>
        @endif
    </div>

    <!-- School Announcements -->
    <div class="panel-box" id="teacher-announcements">
        <div class="panel-head">
            <h3>School Announcements</h3>
        </div>
        <div class="ann-stack">
            @forelse($announcements as $ann)
                <div class="ann-row">
                    <span>{{ $ann->message }}</span>
                    <span style="color:var(--text-muted); font-size:0.8rem; white-space:nowrap;">
                        {{ $ann->created_at?->diffForHumans() }}
                    </span>
                </div>
            @empty
                <div style="color:var(--text-muted);">No announcements available.</div>
            @endforelse
        </div>
    </div>
</div>

<!-- Assign Marks Popup Modal -->
<div id="marksModal" class="td-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="marksModalTitle">
    <div class="td-modal-card">
        <div class="td-modal-header">
            <h3 id="marksModalTitle">✏️ Assign Subject Marks</h3>
            <button type="button" class="td-modal-close" aria-label="Close popup" onclick="closeMarksModal()">&times;</button>
        </div>

        @if($courses->isEmpty())
            <p style="color:var(--text-muted); margin:0;">You do not have an assigned subject yet.</p>
        @else
            <form action="{{ route('exam_results.store') }}" method="POST" id="popupMarksForm">
                @csrf
                <div class="marks-grid">
                    <div class="field-col">
                        <label for="modalStudent">Student</label>
                        <select id="modalStudent" name="student_id" required>
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field-col">
                        <label for="modalCourse">Subject (Your Subject Only)</label>
                        <select id="modalCourse" name="course_id" required>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field-col">
                        <label for="modalExam">Exam Name</label>
                        <input id="modalExam" type="text" name="exam_name" placeholder="e.g. Midterm" required>
                    </div>

                    <div class="field-col">
                        <label for="modalTerm">Term</label>
                        <input id="modalTerm" type="text" name="term" placeholder="e.g. Term 3 2026" required>
                    </div>

                    <div class="field-col">
                        <label for="modalScore">Score</label>
                        <input id="modalScore" type="number" step="0.01" min="0" name="score" required>
                    </div>

                    <div class="field-col">
                        <label for="modalMaxScore">Max Score</label>
                        <input id="modalMaxScore" type="number" step="0.01" min="1" name="max_score" value="100" required>
                    </div>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:0.6rem; margin-top:1.1rem;">
                    <button type="button" class="shortcut-pill" onclick="closeMarksModal()">Cancel</button>
                    <button type="submit" class="btn-save-marks" style="margin-top:0;">Publish Marks</button>
                </div>
            </form>
        @endif
    </div>
</div>

<script>
const ALLOWED_COURSE_IDS = @json($allowedCourseIds);
const DEFAULT_COURSE_ID = {{ $defaultCourse?->id ?? 'null' }};

function openMarksModal(courseId = null, studentId = null) {
    const modal = document.getElementById('marksModal');
    const courseSelect = document.getElementById('modalCourse');
    const studentSelect = document.getElementById('modalStudent');

    if (!modal) return;

    if (studentSelect && studentId) {
        studentSelect.value = String(studentId);
    }

    if (courseSelect) {
        const numericCourseId = Number(courseId);
        const validCourseId = ALLOWED_COURSE_IDS.includes(numericCourseId)
            ? numericCourseId
            : DEFAULT_COURSE_ID;

        if (validCourseId) {
            courseSelect.value = String(validCourseId);
        }
    }

    modal.classList.add('open');
}

function closeMarksModal() {
    document.getElementById('marksModal')?.classList.remove('open');
}

function restoreAnnouncementBanner() {
    localStorage.removeItem('dismissed_teacher_announcement');
    const banner = document.getElementById('announcement-banner');
    const restoreBtn = document.getElementById('restoreAnnouncementBtn');
    if (banner) {
        banner.classList.remove('fade-out-up');
        banner.style.display = 'flex';
    }
    if (restoreBtn) {
        restoreBtn.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const banner = document.getElementById('announcement-banner');
    const dismissBtn = banner?.querySelector('.dismiss-banner-btn');
    const restoreBtn = document.getElementById('restoreAnnouncementBtn');
    const message = document.getElementById('announcementBannerText')?.textContent?.trim() || '';

    if (banner && message && localStorage.getItem('dismissed_teacher_announcement') === message) {
        banner.style.display = 'none';
        if (restoreBtn) restoreBtn.style.display = 'inline-flex';
    }

    dismissBtn?.addEventListener('click', () => {
        if (!banner) return;
        banner.classList.add('fade-out-up');
        setTimeout(() => {
            banner.style.display = 'none';
            localStorage.setItem('dismissed_teacher_announcement', message);
            if (restoreBtn) restoreBtn.style.display = 'inline-flex';
        }, 350);
    });

    const modal = document.getElementById('marksModal');
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) closeMarksModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeMarksModal();
    });

    // Guard inline and popup forms so only teacher's own subject IDs can be submitted
    ['inlineMarksForm', 'popupMarksForm'].forEach((formId) => {
        const form = document.getElementById(formId);
        form?.addEventListener('submit', (e) => {
            const selectedCourse = Number(form.querySelector('[name="course_id"]')?.value);
            if (!ALLOWED_COURSE_IDS.includes(selectedCourse)) {
                e.preventDefault();
                alert('You can only assign marks for your own assigned subject.');
            }
        });
    });
});
</script>
</x-layout>
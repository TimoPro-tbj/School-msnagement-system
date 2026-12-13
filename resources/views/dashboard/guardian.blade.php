<x-layout>
<style>
.gd-shell {
    --surface: var(--surface-card, var(--card-bg, #ffffff));
    --surface-subtle: var(--surface-muted, #f8fafc);
    --surface-header: #f1f5f9;
    --text-main: var(--text-primary, #0f172a);
    --text-body: var(--text-secondary, #1e293b);
    --text-muted: var(--text-muted, #64748b);
    --border-subtle: var(--border-color, #e2e8f0);
    --accent-color: var(--accent, #2563eb);

    max-width: 1240px;
    margin: 1.5rem auto;
    padding: 0 1rem 2.5rem;
    color: var(--text-body);
}

:root[data-theme="dark"] .gd-shell,
:root.dark .gd-shell,
body.dark .gd-shell,
.dark .gd-shell {
    --surface: #0b1120;
    --surface-subtle: #111827;
    --surface-header: #1e293b;
    --text-main: #f8fafc;
    --text-body: #e2e8f0;
    --text-muted: #94a3b8;
    --border-subtle: #1e293b;
}

.gd-banner {
    background: linear-gradient(135deg, #16233b 0%, #0b1324 100%);
    color: #ffffff;
    border-radius: 16px;
    padding: 1.4rem 1.75rem;
    margin-bottom: 1.25rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.gd-banner h1 {
    margin: 0 0 0.25rem;
    font-size: 1.45rem;
    font-weight: 800;
}

.gd-banner p {
    margin: 0;
    font-size: 0.86rem;
    color: #cbd5e1;
}

.student-switcher {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.student-tab {
    padding: 0.5rem 0.95rem;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 700;
    text-decoration: none;
    background: rgba(255, 255, 255, 0.12);
    color: #e2e8f0;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.student-tab.active {
    background: var(--accent-color);
    color: #ffffff;
    border-color: var(--accent-color);
}

.gd-grid-top {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 1rem;
    margin-bottom: 1.25rem;
}

.gd-card {
    background: var(--surface);
    border: 1px solid var(--border-subtle);
    border-radius: 14px;
    padding: 1.15rem 1.25rem;
}

.gd-card-label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--text-muted);
    margin-bottom: 0.35rem;
}

.gd-card-val {
    font-size: 1.2rem;
    font-weight: 800;
    color: var(--text-main);
}

.gd-card-sub {
    font-size: 0.8rem;
    color: var(--text-muted);
    margin-top: 0.25rem;
}

.gd-panel {
    background: var(--surface);
    border: 1px solid var(--border-subtle);
    border-radius: 14px;
    padding: 1.3rem;
    margin-bottom: 1.25rem;
}

.gd-panel-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 0.95rem;
    padding-bottom: 0.65rem;
    border-bottom: 1px solid var(--border-subtle);
}

.gd-panel-head h3 {
    margin: 0;
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--text-main);
}

.gd-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.86rem;
}

.gd-table th {
    text-align: left;
    padding: 0.7rem 0.85rem;
    font-size: 0.72rem;
    text-transform: uppercase;
    color: var(--text-muted);
    background: var(--surface-header);
    border-bottom: 1px solid var(--border-subtle);
}

.gd-table td {
    padding: 0.75rem 0.85rem;
    border-bottom: 1px solid var(--border-subtle);
    color: var(--text-body);
}

.pill {
    display: inline-block;
    padding: 0.2rem 0.6rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
}

.pill-present, .pill-resolved { background: rgba(22, 163, 74, 0.16); color: #16a34a; }
.pill-late, .pill-open { background: rgba(245, 158, 11, 0.16); color: #d97706; }
.pill-absent, .pill-escalated { background: rgba(239, 68, 68, 0.16); color: #ef4444; }

.gd-input, .gd-textarea {
    width: 100%;
    padding: 0.6rem 0.75rem;
    border-radius: 8px;
    border: 1px solid var(--border-subtle);
    background: var(--surface-subtle);
    color: var(--text-main);
    font-size: 0.88rem;
    box-sizing: border-box;
}

.gd-btn {
    background: var(--accent-color);
    color: #ffffff;
    border: none;
    border-radius: 9px;
    padding: 0.65rem 1.25rem;
    font-weight: 700;
    font-size: 0.88rem;
    cursor: pointer;
}
</style>

<div class="gd-shell">
    @if(session('success'))
        <div style="background:rgba(22,163,74,0.14); border:1px solid rgba(22,163,74,0.35); color:#16a34a; padding:0.75rem 1rem; border-radius:10px; margin-bottom:1rem; font-weight:700;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:rgba(239,68,68,0.14); border:1px solid rgba(239,68,68,0.35); color:#ef4444; padding:0.75rem 1rem; border-radius:10px; margin-bottom:1rem; font-weight:700;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="gd-banner">
        <div>
            <h1>Welcome, {{ $guardian->guardian_name }}</h1>
            <p>{{ $school?->school_name ?? 'School Portal' }} &bull; Relationship: {{ $guardian->relationship }}</p>
        </div>

        @if($students->count() > 0)
            <div class="student-switcher">
                @foreach($students as $ward)
                    <a
                        href="{{ route('guardian.dashboard', ['student_id' => $ward->id]) }}"
                        class="student-tab {{ $activeStudent && (int) $activeStudent->id === (int) $ward->id ? 'active' : '' }}"
                    >
                        🎓 {{ $ward->name }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    @if(!$activeStudent)
        <div class="gd-panel">
            <p style="margin:0; color:var(--text-muted);">No student is linked to your guardian profile yet. Please contact the school office.</p>
        </div>
    @else
        <!-- Ward Profile, Class Teacher & Summary Cards -->
        <div class="gd-grid-top">
            <div class="gd-card">
                <div class="gd-card-label">Student Profile</div>
                <div class="gd-card-val">{{ $activeStudent->name }}</div>
                <div class="gd-card-sub">
                    Class / Course: <strong>{{ $activeStudent->course?->course_name ?? 'Not Assigned' }}</strong>
                    @if($activeStudent->courseRoom)
                        &bull; Room: <strong>{{ $activeStudent->courseRoom->room_name }}</strong>
                    @endif
                </div>
            </div>

            <div class="gd-card">
                <div class="gd-card-label">Class Teacher</div>
                <div class="gd-card-val">{{ $classTeacher?->teacher_name ?? $classTeacher?->user?->name ?? 'Not Assigned' }}</div>
                <div class="gd-card-sub">
                    @if($classTeacher)
                        Email: {{ $classTeacher->email ?? $classTeacher->user?->email ?? 'N/A' }}
                        @if(!empty($classTeacher->phone))
                            &bull; Tel: {{ $classTeacher->phone }}
                        @endif
                    @else
                        Contact school admin for teacher assignment
                    @endif
                </div>
            </div>

            <div class="gd-card">
                <div class="gd-card-label">Attendance Summary</div>
                <div class="gd-card-val" style="color:#16a34a;">
                    {{ $attendanceSummary['present'] }} Present
                </div>
                <div class="gd-card-sub">
                    {{ $attendanceSummary['late'] }} Late &bull; {{ $attendanceSummary['absent'] }} Absent (Last {{ $attendanceSummary['total'] }} records)
                </div>
            </div>

            <div class="gd-card">
                <div class="gd-card-label">Discipline Record</div>
                <div class="gd-card-val" style="color:{{ $disciplineCases->where('status', '!=', 'resolved')->count() > 0 ? '#ef4444' : '#16a34a' }};">
                    {{ $disciplineCases->count() }} Case(s)
                </div>
                <div class="gd-card-sub">
                    {{ $disciplineCases->where('status', 'open')->count() }} Open &bull; {{ $disciplineCases->where('status', 'escalated')->count() }} Escalated
                </div>
            </div>
        </div>

        <!-- Student Marks -->
        <div class="gd-panel" id="ward-marks">
            <div class="gd-panel-head">
                <h3>📊 {{ $activeStudent->name }}'s Exam Marks</h3>
                <span style="font-size:0.8rem; color:var(--text-muted); font-weight:700;">
                    {{ $activeStudent->examResults->count() }} Result(s)
                </span>
            </div>
            <div style="overflow-x:auto;">
                <table class="gd-table">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Exam</th>
                            <th>Term</th>
                            <th>Score</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeStudent->examResults->sortByDesc('created_at') as $result)
                            @php
                                $pct = ($result->max_score ?? 0) > 0
                                    ? round(($result->score / $result->max_score) * 100, 1)
                                    : 0;
                            @endphp
                            <tr>
                                <td><strong>{{ $result->course?->course_name ?? 'Subject' }}</strong></td>
                                <td>{{ $result->exam_name }}</td>
                                <td>{{ $result->term }}</td>
                                <td><strong>{{ $result->score }}</strong> / {{ $result->max_score }}</td>
                                <td><strong>{{ $pct }}%</strong></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; color:var(--text-muted); padding:1.25rem;">
                                    No exam marks recorded yet for {{ $activeStudent->name }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Student Attendance -->
        <div class="gd-panel" id="ward-attendance">
            <div class="gd-panel-head">
                <h3>📝 Recent Attendance</h3>
                <span style="font-size:0.8rem; color:var(--text-muted); font-weight:700;">Last 20 entries</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="gd-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeStudent->attendances as $att)
                            @php $st = strtolower((string) ($att->status ?? 'present')); @endphp
                            <tr>
                                <td><strong>{{ $att->date ?? $att->created_at?->format('Y-m-d') }}</strong></td>
                                <td><span class="pill pill-{{ $st }}">{{ ucfirst($st) }}</span></td>
                                <td>{{ $att->remarks ?? $att->note ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align:center; color:var(--text-muted); padding:1.25rem;">
                                    No attendance records found yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Student Discipline Details -->
        <div class="gd-panel" id="ward-discipline">
            <div class="gd-panel-head">
                <h3>⚖️ Discipline Details</h3>
                <span style="font-size:0.8rem; color:var(--text-muted); font-weight:700;">Conduct &amp; Behavioral Records</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="gd-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Incident Type</th>
                            <th>Description</th>
                            <th>Action Taken</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($disciplineCases as $case)
                            <tr>
                                <td style="white-space:nowrap;">{{ $case->incident_date?->format('Y-m-d') ?? $case->incident_date }}</td>
                                <td><strong>{{ $case->incident_type }}</strong></td>
                                <td>{{ $case->description }}</td>
                                <td>{{ $case->action_taken ?? 'Pending review' }}</td>
                                <td><span class="pill pill-{{ $case->status }}">{{ $case->status }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; color:#16a34a; font-weight:700; padding:1.25rem;">
                                    Clean discipline record — no incidents logged.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Raise a Concern to School Administration -->
        <div class="gd-panel" id="raise-concern">
            <div class="gd-panel-head">
                <h3>💬 Raise a Concern / Complaint</h3>
                <span style="font-size:0.8rem; color:var(--text-muted);">Sent directly to school administration</span>
            </div>

            <form action="{{ route('guardian.concerns.store') }}" method="POST">
                @csrf
                <input type="hidden" name="student_id" value="{{ $activeStudent->id }}">

                <div style="margin-bottom:0.85rem;">
                    <label style="display:block; font-size:0.76rem; font-weight:700; color:var(--text-muted); margin-bottom:0.35rem;">
                        Subject (Regarding {{ $activeStudent->name }})
                    </label>
                    <input
                        type="text"
                        name="subject"
                        class="gd-input"
                        placeholder="e.g. Exam marks clarification, Attendance inquiry, Discipline follow-up"
                        required
                    >
                </div>

                <div style="margin-bottom:0.85rem;">
                    <label style="display:block; font-size:0.76rem; font-weight:700; color:var(--text-muted); margin-bottom:0.35rem;">
                        Details
                    </label>
                    <textarea
                        name="message"
                        rows="3"
                        class="gd-textarea"
                        placeholder="Write your message or concern for the school..."
                        required
                    ></textarea>
                </div>

                <button type="submit" class="gd-btn">Submit Concern</button>
            </form>

            @if($concerns->isNotEmpty())
                <div style="margin-top:1.25rem; padding-top:1rem; border-top:1px solid var(--border-subtle);">
                    <div style="font-size:0.82rem; font-weight:800; color:var(--text-main); margin-bottom:0.6rem;">
                        Your Previous Submissions
                    </div>
                    @foreach($concerns as $concern)
                        <div style="background:var(--surface-subtle); border:1px solid var(--border-subtle); border-radius:10px; padding:0.75rem 0.95rem; margin-bottom:0.55rem;">
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem;">
                                <strong style="color:var(--text-main);">{{ $concern->subject }}</strong>
                                <span class="pill pill-{{ $concern->status ?? 'open' }}">{{ $concern->status ?? 'open' }}</span>
                            </div>
                            <p style="margin:0.35rem 0 0; font-size:0.84rem;">{{ $concern->message }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
</x-layout>
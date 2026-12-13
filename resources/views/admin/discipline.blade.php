<x-layout>
<style>
.disc-shell {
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

:root[data-theme="dark"] .disc-shell,
:root.dark .disc-shell,
body.dark .disc-shell,
body[data-theme="dark"] .disc-shell,
.dark .disc-shell,
[data-theme="dark"] .disc-shell {
    --surface: #0b1120;
    --surface-subtle: #111827;
    --surface-header: #1e293b;
    --text-main: #f8fafc;
    --text-body: #e2e8f0;
    --text-muted: #94a3b8;
    --border-subtle: #1e293b;
    --border-input: #334155;
}

.disc-shell input,
.disc-shell select,
.disc-shell textarea,
.disc-shell option {
    background-color: var(--surface);
    color: var(--text-main);
}

.disc-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    background: var(--surface);
    border: 1px solid var(--border-subtle);
    border-radius: 16px;
    padding: 1.25rem 1.5rem;
    margin-bottom: 1.25rem;
}

.disc-head h2 {
    margin: 0;
    font-size: 1.45rem;
    font-weight: 800;
    color: var(--text-main);
}

.disc-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
    gap: 1rem;
    margin-bottom: 1.25rem;
}

.disc-stat {
    background: var(--surface);
    border: 1px solid var(--border-subtle);
    border-radius: 14px;
    padding: 1rem 1.2rem;
}

.disc-stat-label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--text-muted);
}

.disc-stat-val {
    font-size: 1.55rem;
    font-weight: 800;
    color: var(--text-main);
    margin-top: 0.25rem;
}

.disc-panel {
    background: var(--surface);
    border: 1px solid var(--border-subtle);
    border-radius: 16px;
    padding: 1.35rem;
    margin-bottom: 1.25rem;
}

.disc-panel h3 {
    margin: 0 0 1rem 0;
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--text-main);
}

.disc-form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 0.9rem;
}

.disc-field label {
    display: block;
    font-size: 0.76rem;
    font-weight: 700;
    color: var(--text-muted);
    margin-bottom: 0.35rem;
}

.disc-field input,
.disc-field select,
.disc-field textarea {
    width: 100%;
    padding: 0.6rem 0.75rem;
    border-radius: 8px;
    border: 1px solid var(--border-input);
    background: var(--surface-subtle);
    color: var(--text-main);
    font-size: 0.88rem;
    box-sizing: border-box;
}

.disc-field textarea {
    min-height: 76px;
    resize: vertical;
}

.disc-field input:focus,
.disc-field select:focus,
.disc-field textarea:focus {
    outline: none;
    border-color: var(--accent-color);
    box-shadow: 0 0 0 3px var(--accent-ring);
}

.disc-btn {
    background: var(--accent-color);
    color: var(--btn-text);
    border: none;
    border-radius: 9px;
    padding: 0.65rem 1.25rem;
    font-weight: 700;
    font-size: 0.88rem;
    cursor: pointer;
}

.disc-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.86rem;
}

.disc-table th {
    text-align: left;
    padding: 0.7rem 0.85rem;
    font-size: 0.72rem;
    text-transform: uppercase;
    color: var(--text-muted);
    background: var(--surface-header);
    border-bottom: 1px solid var(--border-subtle);
}

.disc-table td {
    padding: 0.75rem 0.85rem;
    border-bottom: 1px solid var(--border-subtle);
    color: var(--text-body);
    vertical-align: top;
}

.status-pill {
    display: inline-block;
    padding: 0.22rem 0.6rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
}

.status-open {
    background: rgba(245, 158, 11, 0.16);
    color: #d97706;
}

.status-resolved {
    background: rgba(22, 163, 74, 0.16);
    color: #16a34a;
}

.status-escalated {
    background: rgba(239, 68, 68, 0.16);
    color: #ef4444;
}

.inline-update-form {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
    align-items: center;
}

.inline-update-form input,
.inline-update-form select {
    padding: 0.35rem 0.5rem;
    border-radius: 7px;
    border: 1px solid var(--border-input);
    background: var(--surface-subtle);
    color: var(--text-main);
    font-size: 0.78rem;
}

.btn-sm-save {
    background: var(--accent-color);
    color: var(--btn-text);
    border: none;
    border-radius: 7px;
    padding: 0.38rem 0.65rem;
    font-size: 0.76rem;
    font-weight: 700;
    cursor: pointer;
}

.btn-sm-del {
    background: rgba(239, 68, 68, 0.14);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.35);
    border-radius: 7px;
    padding: 0.35rem 0.6rem;
    font-size: 0.76rem;
    font-weight: 700;
    cursor: pointer;
}
</style>

<div class="disc-shell">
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

    <div class="disc-head">
        <div>
            <h2>⚖️ Student Discipline &amp; Cases</h2>
            <div style="font-size:0.84rem; color:var(--text-muted); margin-top:0.2rem;">
                {{ $school?->school_name ?? 'School' }} &bull; Track, update, and resolve student conduct cases
            </div>
        </div>
    </div>

    <div class="disc-stats">
        <div class="disc-stat">
            <div class="disc-stat-label">Total Cases</div>
            <div class="disc-stat-val">{{ $stats['total'] }}</div>
        </div>
        <div class="disc-stat">
            <div class="disc-stat-label">Open</div>
            <div class="disc-stat-val" style="color:#d97706;">{{ $stats['open'] }}</div>
        </div>
        <div class="disc-stat">
            <div class="disc-stat-label">Escalated</div>
            <div class="disc-stat-val" style="color:#ef4444;">{{ $stats['escalated'] }}</div>
        </div>
        <div class="disc-stat">
            <div class="disc-stat-label">Resolved</div>
            <div class="disc-stat-val" style="color:#16a34a;">{{ $stats['resolved'] }}</div>
        </div>
    </div>

    <div class="disc-panel">
        <h3>Log New Case</h3>
        <form action="{{ route('discipline.store') }}" method="POST">
            @csrf
            <div class="disc-form-grid">
                <div class="disc-field">
                    <label for="discStudent">Student</label>
                    <select id="discStudent" name="student_id" required>
                        <option value="">Select Student</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ (string) old('student_id') === (string) $student->id ? 'selected' : '' }}>
                                {{ $student->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="disc-field">
                    <label for="discType">Incident Type</label>
                    <input id="discType" type="text" name="incident_type" value="{{ old('incident_type') }}" placeholder="e.g. Late Arrival, Misconduct" required>
                </div>

                <div class="disc-field">
                    <label for="discDate">Incident Date</label>
                    <input id="discDate" type="date" name="incident_date" value="{{ old('incident_date', now()->toDateString()) }}" required>
                </div>

                <div class="disc-field">
                    <label for="discStatus">Status</label>
                    <select id="discStatus" name="status" required>
                        <option value="open" {{ old('status', 'open') === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="escalated" {{ old('status') === 'escalated' ? 'selected' : '' }}>Escalated</option>
                        <option value="resolved" {{ old('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                    </select>
                </div>

                <div class="disc-field">
                    <label for="discAction">Action Taken (Optional)</label>
                    <input id="discAction" type="text" name="action_taken" value="{{ old('action_taken') }}" placeholder="e.g. Warning letter, Guardian call">
                </div>
            </div>

            <div class="disc-field" style="margin-top:0.85rem;">
                <label for="discDesc">Incident Details</label>
                <textarea id="discDesc" name="description" placeholder="Describe what happened..." required>{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="disc-btn" style="margin-top:0.9rem;">Save Discipline Case</button>
        </form>
    </div>

    <div class="disc-panel">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem; margin-bottom:1rem;">
            <h3 style="margin:0;">Recorded Cases</h3>
            <form method="GET" action="{{ route('discipline.index') }}" style="display:flex; flex-wrap:wrap; gap:0.5rem; align-items:center;">
                <select name="status" style="padding:0.4rem 0.65rem; border-radius:8px; border:1px solid var(--border-input); background:var(--surface-subtle); color:var(--text-main); font-size:0.82rem;">
                    <option value="">All Statuses</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                    <option value="escalated" {{ request('status') === 'escalated' ? 'selected' : '' }}>Escalated</option>
                    <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                </select>
                <select name="student_id" style="padding:0.4rem 0.65rem; border-radius:8px; border:1px solid var(--border-input); background:var(--surface-subtle); color:var(--text-main); font-size:0.82rem;">
                    <option value="">All Students</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ (string) request('student_id') === (string) $student->id ? 'selected' : '' }}>
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn-sm-save">Filter</button>
                @if(request()->anyFilled(['status', 'student_id']))
                    <a href="{{ route('discipline.index') }}" style="font-size:0.8rem; color:var(--text-muted); text-decoration:none; font-weight:700;">Reset</a>
                @endif
            </form>
        </div>

        <div style="overflow-x:auto;">
            <table class="disc-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Incident</th>
                        <th>Status</th>
                        <th>Update Status / Action</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cases as $case)
                        <tr>
                            <td style="white-space:nowrap;">{{ $case->incident_date?->format('Y-m-d') ?? $case->incident_date }}</td>
                            <td><strong>{{ $case->student?->name ?? 'Student #' . $case->student_id }}</strong></td>
                            <td>
                                <div style="font-weight:700; color:var(--text-main);">{{ $case->incident_type }}</div>
                                <div style="font-size:0.82rem; margin-top:0.2rem;">{{ $case->description }}</div>
                                @if($case->action_taken)
                                    <div style="font-size:0.78rem; color:var(--text-muted); margin-top:0.2rem;">
                                        Action: {{ $case->action_taken }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="status-pill status-{{ $case->status }}">{{ $case->status }}</span>
                            </td>
                            <td>
                                <form action="{{ route('discipline.update', $case) }}" method="POST" class="inline-update-form">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status">
                                        <option value="open" {{ $case->status === 'open' ? 'selected' : '' }}>Open</option>
                                        <option value="escalated" {{ $case->status === 'escalated' ? 'selected' : '' }}>Escalated</option>
                                        <option value="resolved" {{ $case->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    </select>
                                    <input type="text" name="action_taken" value="{{ $case->action_taken }}" placeholder="Action note...">
                                    <button type="submit" class="btn-sm-save">Update</button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('discipline.destroy', $case) }}" method="POST" onsubmit="return confirm('Delete this discipline record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm-del">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:var(--text-muted); padding:1.5rem;">
                                No discipline cases recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($cases->hasPages())
            <div style="margin-top:1rem;">
                {{ $cases->links() }}
            </div>
        @endif
    </div>
</div>
</x-layout>
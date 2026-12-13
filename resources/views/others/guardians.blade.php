<x-layout>
<style>
.gdn-shell {
    --surface: var(--surface-card, var(--card-bg, #ffffff));
    --surface-subtle: var(--surface-muted, #f8fafc);
    --surface-header: #f1f5f9;
    --text-main: var(--text-primary, #0f172a);
    --text-body: var(--text-secondary, #1e293b);
    --text-muted: var(--text-muted, #64748b);
    --border-subtle: var(--border-color, #e2e8f0);
    --accent-color: var(--accent, #2563eb);

    max-width: 1260px;
    margin: 1.5rem auto;
    padding: 0 1rem 2.5rem;
    color: var(--text-body);
}

:root[data-theme="dark"] .gdn-shell,
:root.dark .gdn-shell,
body.dark .gdn-shell,
.dark .gdn-shell {
    --surface: #0b1120;
    --surface-subtle: #111827;
    --surface-header: #1e293b;
    --text-main: #f8fafc;
    --text-body: #e2e8f0;
    --text-muted: #94a3b8;
    --border-subtle: #1e293b;
}

.gdn-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    background: var(--surface);
    border: 1px solid var(--border-subtle);
    border-radius: 14px;
    padding: 1.25rem 1.5rem;
    margin-bottom: 1.25rem;
}

.gdn-head h2 {
    margin: 0;
    font-size: 1.45rem;
    font-weight: 800;
    color: var(--text-main);
}

.gdn-head p {
    margin: 0.2rem 0 0;
    font-size: 0.85rem;
    color: var(--text-muted);
}

.gdn-btn-primary {
    background: var(--accent-color);
    color: #ffffff;
    text-decoration: none;
    border: none;
    border-radius: 9px;
    padding: 0.6rem 1.1rem;
    font-size: 0.86rem;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
}

.gdn-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 1.25rem;
}

.gdn-stat {
    background: var(--surface);
    border: 1px solid var(--border-subtle);
    border-radius: 12px;
    padding: 1rem 1.15rem;
}

.gdn-stat-label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--text-muted);
}

.gdn-stat-val {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--text-main);
    margin-top: 0.25rem;
}

.gdn-panel {
    background: var(--surface);
    border: 1px solid var(--border-subtle);
    border-radius: 14px;
    padding: 1.3rem;
    margin-bottom: 1.25rem;
}

.gdn-filter-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 0.65rem;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1rem;
}

.gdn-filter-group {
    display: flex;
    flex-wrap: wrap;
    gap: 0.55rem;
    align-items: center;
}

.gdn-input,
.gdn-select,
.gdn-textarea {
    padding: 0.52rem 0.75rem;
    border-radius: 8px;
    border: 1px solid var(--border-subtle);
    background: var(--surface-subtle);
    color: var(--text-main);
    font-size: 0.85rem;
    box-sizing: border-box;
}

.gdn-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.86rem;
}

.gdn-table th {
    text-align: left;
    padding: 0.72rem 0.85rem;
    font-size: 0.72rem;
    text-transform: uppercase;
    color: var(--text-muted);
    background: var(--surface-header);
    border-bottom: 1px solid var(--border-subtle);
}

.gdn-table td {
    padding: 0.78rem 0.85rem;
    border-bottom: 1px solid var(--border-subtle);
    vertical-align: top;
}

.student-tag {
    display: inline-block;
    background: var(--surface-subtle);
    border: 1px solid var(--border-subtle);
    color: var(--text-main);
    border-radius: 999px;
    padding: 0.2rem 0.6rem;
    font-size: 0.76rem;
    font-weight: 600;
    margin: 0.12rem 0.2rem 0.12rem 0;
}

.gdn-actions {
    display: flex;
    gap: 0.4rem;
    flex-wrap: wrap;
}

.btn-edit {
    background: rgba(37, 99, 235, 0.14);
    color: var(--accent-color);
    border: 1px solid rgba(37, 99, 235, 0.35);
    border-radius: 7px;
    padding: 0.35rem 0.65rem;
    font-size: 0.78rem;
    font-weight: 700;
    cursor: pointer;
}

.btn-del {
    background: rgba(239, 68, 68, 0.14);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.35);
    border-radius: 7px;
    padding: 0.35rem 0.65rem;
    font-size: 0.78rem;
    font-weight: 700;
    cursor: pointer;
}

/* Update Guardian Modal */
.gdn-modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.72);
    backdrop-filter: blur(3px);
    z-index: 3000;
    justify-content: center;
    align-items: center;
    padding: 1rem;
    overflow-y: auto;
}

.gdn-modal.open {
    display: flex;
}

.gdn-modal-card {
    background: #ffffff;
    color: #0f172a;
    border: 1px solid #cbd5e1;
    border-radius: 16px;
    width: 100%;
    max-width: 560px;
    padding: 1.5rem 1.65rem;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
    box-sizing: border-box;
    animation: gdnModalPop 0.16s ease-out;
}

:root[data-theme="dark"] .gdn-modal-card,
:root.dark .gdn-modal-card,
body.dark .gdn-modal-card,
.dark .gdn-modal-card {
    background: #0f172a;
    color: #f8fafc;
    border-color: #334155;
}

@keyframes gdnModalPop {
    from { opacity: 0; transform: translateY(8px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.gdn-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 0.85rem;
    margin-bottom: 1.15rem;
    border-bottom: 1px solid #e2e8f0;
}

.dark .gdn-modal-header {
    border-bottom-color: #1e293b;
}

.gdn-modal-header h3 {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 800;
}

.gdn-modal-close {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    color: #475569;
    font-size: 1.25rem;
    line-height: 1;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.dark .gdn-modal-close {
    background: #1e293b;
    border-color: #334155;
    color: #cbd5e1;
}

.gdn-modal-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.9rem;
}

@media (max-width: 560px) {
    .gdn-modal-grid {
        grid-template-columns: 1fr;
    }
}

.gdn-field {
    margin-bottom: 0.9rem;
}

.gdn-field label {
    display: block;
    font-size: 0.78rem;
    font-weight: 700;
    color: #475569;
    margin-bottom: 0.35rem;
}

.dark .gdn-field label {
    color: #94a3b8;
}

.gdn-modal-card .gdn-input,
.gdn-modal-card .gdn-select {
    width: 100%;
    padding: 0.65rem 0.8rem;
    border-radius: 9px;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    color: #0f172a;
    font-size: 0.9rem;
    box-sizing: border-box;
}

.dark .gdn-modal-card .gdn-input,
.dark .gdn-modal-card .gdn-select {
    background: #1e293b;
    border-color: #334155;
    color: #f8fafc;
}

.gdn-modal-card .gdn-input:focus,
.gdn-modal-card .gdn-select:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
}

.gdn-modal-card select[multiple].gdn-select {
    min-height: 120px;
    padding: 0.45rem;
}

.gdn-modal-card select[multiple].gdn-select option {
    padding: 0.4rem 0.6rem;
    border-radius: 6px;
    margin-bottom: 2px;
}

.gdn-modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 0.65rem;
    margin-top: 1.15rem;
    padding-top: 0.95rem;
    border-top: 1px solid #e2e8f0;
}

.dark .gdn-modal-footer {
    border-top-color: #1e293b;
}

.gdn-btn-cancel {
    padding: 0.6rem 1.05rem;
    border-radius: 9px;
    border: 1px solid #cbd5e1;
    background: transparent;
    color: #334155;
    font-size: 0.86rem;
    font-weight: 700;
    cursor: pointer;
}

.dark .gdn-btn-cancel {
    border-color: #334155;
    color: #cbd5e1;
}

.gdn-btn-save {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #ffffff;
    border: none;
    border-radius: 10px;
    padding: 0.65rem 1.35rem;
    font-size: 0.88rem;
    font-weight: 700;
    letter-spacing: 0.01em;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
    box-shadow: 0 6px 16px rgba(37, 99, 235, 0.32);
    transition: transform 0.15s ease, box-shadow 0.2s ease, filter 0.2s ease;
}

.gdn-btn-save:hover {
    filter: brightness(1.06);
    transform: translateY(-1px);
    box-shadow: 0 10px 22px rgba(37, 99, 235, 0.42);
}

.gdn-btn-save:active {
    transform: translateY(0);
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.28);
}

.gdn-btn-save:focus-visible {
    outline: none;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.45), 0 6px 16px rgba(37, 99, 235, 0.32);
}

.complaint-card {
    background: var(--surface-subtle);
    border: 1px solid var(--border-subtle);
    border-radius: 10px;
    padding: 0.8rem 1rem;
    margin-bottom: 0.65rem;
}

.status-pill {
    display: inline-block;
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
    padding: 0.2rem 0.55rem;
    border-radius: 999px;
    background: rgba(245, 158, 11, 0.16);
    color: #d97706;
}

.status-pill.resolved {
    background: rgba(22, 163, 74, 0.16);
    color: #16a34a;
}
</style>

<div class="gdn-shell">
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

    <div class="gdn-head">
        <div>
            <h2>👪 Guardians &amp; Concerns</h2>
            <p>{{ $school?->school_name ?? 'School' }} &bull; Contacts, relationships, linked students, and concerns</p>
        </div>
        <a href="/guardians/create" class="gdn-btn-primary">+ Add Guardian</a>
    </div>

    <div class="gdn-stats">
        <div class="gdn-stat">
            <div class="gdn-stat-label">Guardians Shown</div>
            <div class="gdn-stat-val">{{ $guardians->count() }}</div>
        </div>
        <div class="gdn-stat">
            <div class="gdn-stat-label">Linked Students</div>
            <div class="gdn-stat-val">{{ $guardians->sum(fn ($g) => $g->students->count()) }}</div>
        </div>
        <div class="gdn-stat">
            <div class="gdn-stat-label">Complaints / Concerns</div>
            <div class="gdn-stat-val">{{ $complaints->count() }}</div>
        </div>
    </div>

    <div class="gdn-panel">
        <div class="gdn-filter-bar">
            <h3 style="margin:0; font-size:1.05rem; font-weight:800; color:var(--text-main);">Guardian Directory</h3>

            <form method="GET" action="/guardians/index" class="gdn-filter-group">
                <input
                    type="text"
                    name="q"
                    value="{{ $search ?? '' }}"
                    placeholder="Search guardian, phone, student..."
                    class="gdn-input"
                >

                <select name="course_id" class="gdn-select" onchange="this.form.submit()">
                    <option value="">All Courses</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ (string) ($courseId ?? '') === (string) $course->id ? 'selected' : '' }}>
                            {{ $course->course_name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="gdn-btn-primary" style="padding:0.5rem 0.9rem;">Filter</button>

                @if(!empty($courseId) || !empty($search))
                    <a href="/guardians/index" style="font-size:0.82rem; font-weight:700; color:var(--text-muted); text-decoration:none;">Reset</a>
                @endif
            </form>
        </div>

        <div style="overflow-x:auto;">
            <table class="gdn-table">
                <thead>
                    <tr>
                        <th>Guardian</th>
                        <th>Relationship</th>
                        <th>Contact</th>
                        <th>Students &amp; Courses</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($guardians as $guardian)
                        @php
                            $matchingStudents = !empty($courseId)
                                ? $guardian->students->where('course_id', (int) $courseId)
                                : $guardian->students;
                        @endphp
                        <tr>
                            <td>
                                <div style="font-weight:700; color:var(--text-main);">{{ $guardian->guardian_name }}</div>
                                <div style="font-size:0.78rem; color:var(--text-muted);">{{ $guardian->user?->email ?? 'No email' }}</div>
                            </td>
                            <td>
                                <span class="student-tag">{{ $guardian->relationship }}</span>
                            </td>
                            <td>
                                <div>📞 {{ $guardian->phone }}</div>
                                @if($guardian->address)
                                    <div style="font-size:0.78rem; color:var(--text-muted); margin-top:0.2rem;">📍 {{ $guardian->address }}</div>
                                @endif
                            </td>
                            <td>
                                @forelse($matchingStudents as $student)
                                    <span class="student-tag">
                                        {{ $student->name }}
                                        @if($student->course)
                                            <span style="color:var(--text-muted);">({{ $student->course->course_name }})</span>
                                        @endif
                                    </span>
                                @empty
                                    <span style="color:var(--text-muted); font-size:0.8rem;">No linked students</span>
                                @endforelse
                            </td>
                            <td>
                                <div class="gdn-actions">
                                    <button
                                        type="button"
                                        class="btn-edit"
                                        data-id="{{ $guardian->id }}"
                                        data-name="{{ e($guardian->guardian_name) }}"
                                        data-email="{{ e($guardian->user?->email ?? '') }}"
                                        data-phone="{{ e($guardian->phone) }}"
                                        data-relationship="{{ e($guardian->relationship) }}"
                                        data-address="{{ e($guardian->address ?? '') }}"
                                        data-students='@json($guardian->students->pluck("id")->values())'
                                        onclick="openGuardianEditModal(this)"
                                    >
                                        Update
                                    </button>

                                    <form method="POST" action="/guardians/{{ $guardian->id }}" onsubmit="return confirm('Delete this guardian?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-del">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; color:var(--text-muted); padding:1.5rem;">
                                No guardians found for the selected filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Guardian Complaints & Concerns -->
    <div class="gdn-panel" id="guardian-complaints">
        <div class="gdn-filter-bar" style="margin-bottom:0.85rem;">
            <div>
                <h3 style="margin:0; font-size:1.05rem; font-weight:800; color:var(--text-main);">💬 Guardian Complaints &amp; Concerns</h3>
                <div style="font-size:0.8rem; color:var(--text-muted);">Concerns raised by parents/guardians (filtered by course when selected)</div>
            </div>
        </div>

        @forelse($complaints as $item)
            <div class="complaint-card">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem;">
                    <div>
                        <strong style="color:var(--text-main);">{{ $item->subject }}</strong>
                        <span style="font-size:0.8rem; color:var(--text-muted);">
                            &bull; From <strong>{{ $item->guardian_name }}</strong> regarding <strong>{{ $item->student_name }}</strong>
                            ({{ $item->course_name }})
                        </span>
                    </div>
                    <span class="status-pill {{ ($item->status ?? '') === 'resolved' ? 'resolved' : '' }}">
                        {{ $item->status ?? 'open' }}
                    </span>
                </div>
                @if(!empty($item->message))
                    <p style="margin:0.45rem 0 0; font-size:0.85rem; color:var(--text-body);">{{ $item->message }}</p>
                @endif
            </div>
        @empty
            <p style="margin:0; font-size:0.85rem; color:var(--text-muted);">
                No guardian complaints or concerns recorded yet. Once your Guardian Dashboard concern submission is connected, items will appear here automatically.
            </p>
        @endforelse
    </div>
</div>

<!-- Update Guardian Modal -->
<div id="guardianEditModal" class="gdn-modal" role="dialog" aria-modal="true" aria-labelledby="guardianModalTitle">
    <div class="gdn-modal-card">
        <div class="gdn-modal-header">
            <h3 id="guardianModalTitle">Update Guardian Details</h3>
            <button type="button" class="gdn-modal-close" onclick="closeGuardianEditModal()" aria-label="Close">&times;</button>
        </div>

        <form id="guardianEditForm" method="POST" action="">
            @csrf
            @method('PATCH')

            <div class="gdn-modal-grid">
                <div class="gdn-field">
                    <label for="editGuardianName">Guardian Name</label>
                    <input id="editGuardianName" type="text" name="guardian_name" class="gdn-input" required>
                </div>

                <div class="gdn-field">
                    <label for="editGuardianEmail">Email</label>
                    <input id="editGuardianEmail" type="email" name="email" class="gdn-input" required>
                </div>
            </div>

            <div class="gdn-modal-grid">
                <div class="gdn-field">
                    <label for="editGuardianPhone">Phone</label>
                    <input id="editGuardianPhone" type="text" name="phone" class="gdn-input" required>
                </div>

                <div class="gdn-field">
                    <label for="editGuardianRelationship">Relationship</label>
                    <input id="editGuardianRelationship" type="text" name="relationship" class="gdn-input" required>
                </div>
            </div>

            <div class="gdn-field">
                <label for="editGuardianAddress">Address</label>
                <input id="editGuardianAddress" type="text" name="address" class="gdn-input">
            </div>

            <div class="gdn-field">
                <label for="editGuardianStudents">Linked Students (Hold Ctrl/Cmd to select multiple)</label>
                <select id="editGuardianStudents" name="student_ids[]" class="gdn-select" multiple required>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">
                            {{ $student->name }} {{ $student->course ? '(' . $student->course->course_name . ')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="gdn-modal-footer">
                <button type="button" onclick="closeGuardianEditModal()" class="gdn-btn-cancel">Cancel</button>
                <button type="submit" class="gdn-btn-save">✓ Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function openGuardianEditModal(btn) {
    const modal = document.getElementById('guardianEditModal');
    const form = document.getElementById('guardianEditForm');
    if (!modal || !form) return;

    const id = btn.dataset.id;
    form.action = `/guardians/${id}`;

    document.getElementById('editGuardianName').value = btn.dataset.name || '';
    document.getElementById('editGuardianEmail').value = btn.dataset.email || '';
    document.getElementById('editGuardianPhone').value = btn.dataset.phone || '';
    document.getElementById('editGuardianRelationship').value = btn.dataset.relationship || '';
    document.getElementById('editGuardianAddress').value = btn.dataset.address || '';

    let selectedIds = [];
    try {
        selectedIds = JSON.parse(btn.dataset.students || '[]').map(String);
    } catch (_) {
        selectedIds = [];
    }

    const selectEl = document.getElementById('editGuardianStudents');
    if (selectEl) {
        Array.from(selectEl.options).forEach((opt) => {
            opt.selected = selectedIds.includes(String(opt.value));
        });
    }

    modal.classList.add('open');
}

function closeGuardianEditModal() {
    document.getElementById('guardianEditModal')?.classList.remove('open');
}

document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('guardianEditModal');
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) closeGuardianEditModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeGuardianEditModal();
    });
});
</script>
</x-layout>
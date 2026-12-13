<x-layout>
<style>
.adm-shell {
    --surface: var(--bg-surface, var(--card-bg, #ffffff));
    --surface-subtle: var(--bg-subtle, var(--surface-2, #f8fafc));
    --surface-header: var(--table-header-bg, var(--bg-muted, #f1f5f9));
    --text-main: var(--text-primary, var(--text-color, #0f172a));
    --text-body: var(--text-secondary, #1e293b);
    --text-muted: var(--text-muted, #64748b);
    --border-subtle: var(--border-color, var(--border, #e2e8f0));
    --accent-color: var(--accent, #2563eb);

    max-width: 1180px;
    margin: 2rem auto;
    padding: 1.75rem;
    background: var(--surface);
    color: var(--text-body);
    border-radius: 16px;
    border: 1px solid var(--border-subtle);
    box-shadow: var(--shadow-md, 0 10px 25px rgba(15, 23, 42, 0.06));
}
:root[data-theme="dark"] .adm-shell,
.dark .adm-shell,
[data-theme="dark"] .adm-shell {
    --surface: #0b1120;
    --surface-subtle: #111827;
    --surface-header: #1e293b;
    --text-main: #f8fafc;
    --text-body: #e2e8f0;
    --text-muted: #94a3b8;
    --border-subtle: #1e293b;
}
.adm-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    padding-bottom: 1rem;
    margin-bottom: 1.5rem;
    border-bottom: 1px solid var(--border-subtle);
}
.adm-head h2 {
    margin: 0;
    font-size: 1.45rem;
    font-weight: 800;
    color: var(--text-main);
}
.adm-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1.75rem;
}
.adm-stat {
    background: var(--surface-subtle);
    border: 1px solid var(--border-subtle);
    border-radius: 12px;
    padding: 1rem 1.2rem;
}
.adm-stat-label {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--text-muted);
}
.adm-stat-val {
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--text-main);
    margin-top: 0.25rem;
}
.adm-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
}
.adm-panel {
    background: var(--surface-subtle);
    border: 1px solid var(--border-subtle);
    border-radius: 12px;
    padding: 1.25rem;
}
.adm-panel h3 {
    margin: 0 0 1rem 0;
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--text-main);
}
.adm-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.88rem;
}
.adm-table th {
    text-align: left;
    padding: 0.65rem 0.75rem;
    font-size: 0.73rem;
    text-transform: uppercase;
    color: var(--text-muted);
    background: var(--surface-header);
    border-bottom: 1px solid var(--border-subtle);
}
.adm-table td {
    padding: 0.7rem 0.75rem;
    border-bottom: 1px solid var(--border-subtle);
    color: var(--text-body);
}
@media (max-width: 900px) {
    .adm-grid { grid-template-columns: 1fr; }
}
</style>

<div class="adm-shell">
    <div class="adm-head">
        <h2>🛡️ Admin Overview</h2>
        <a href="/announcements" style="color:var(--accent-color); font-weight:700; text-decoration:none; font-size:0.9rem;">
            Manage Announcements →
        </a>
    </div>

    <div class="adm-stats">
        <div class="adm-stat">
            <div class="adm-stat-label">School Teachers</div>
            <div class="adm-stat-val">{{ $teachers->count() }}</div>
        </div>
        <div class="adm-stat">
            <div class="adm-stat-label">Recent Admin Actions</div>
            <div class="adm-stat-val">{{ $actions->total() }}</div>
        </div>
        <div class="adm-stat">
            <div class="adm-stat-label">Announcements</div>
            <div class="adm-stat-val">{{ $announcementsCount }}</div>
        </div>
    </div>

    <div class="adm-grid">
        <div class="adm-panel">
            <h3>Staff &amp; Teachers</h3>
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Staff ID</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $teacher)
                        <tr>
                            <td>{{ $teacher->teacher_name ?? $teacher->user?->name ?? 'Staff' }}</td>
                            <td>{{ $teacher->staff_id ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" style="text-align:center; color:var(--text-muted); padding:1.25rem;">
                                No teachers found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="adm-panel">
            <h3>Recent Actions</h3>
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>When</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($actions as $action)
                        <tr>
                            <td>{{ $action->description ?? $action->action ?? 'Action recorded' }}</td>
                            <td style="color:var(--text-muted); font-size:0.8rem;">{{ $action->created_at?->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" style="text-align:center; color:var(--text-muted); padding:1.25rem;">
                                No recent actions logged.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($actions->hasPages())
                <div style="margin-top:0.9rem;">
                    {{ $actions->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
</x-layout>

<x-layout>
<style>
.ann-shell {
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

    max-width: 1120px;
    margin: 2rem auto;
    padding: 1.75rem;
    background: var(--surface);
    color: var(--text-body);
    border-radius: 16px;
    border: 1px solid var(--border-subtle);
    box-shadow: var(--shadow-md, 0 10px 25px rgba(15, 23, 42, 0.06));
}
:root[data-theme="dark"] .ann-shell,
.dark .ann-shell,
[data-theme="dark"] .ann-shell {
    --surface: #0b1120;
    --surface-subtle: #111827;
    --surface-header: #1e293b;
    --text-main: #f8fafc;
    --text-body: #e2e8f0;
    --text-muted: #94a3b8;
    --border-subtle: #1e293b;
    --border-input: #334155;
}
.ann-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    padding-bottom: 1rem;
    margin-bottom: 1.5rem;
    border-bottom: 1px solid var(--border-subtle);
}
.ann-head h2 {
    margin: 0;
    font-size: 1.45rem;
    font-weight: 800;
    color: var(--text-main);
}
.ann-form-card {
    background: var(--surface-subtle);
    border: 1px solid var(--border-subtle);
    border-radius: 12px;
    padding: 1.25rem;
    margin-bottom: 1.75rem;
}
.ann-form-row {
    display: flex;
    gap: 0.75rem;
    flex-wrap: wrap;
    align-items: center;
}
.ann-input {
    flex: 1;
    min-width: 240px;
    padding: 0.65rem 0.9rem;
    border-radius: 8px;
    border: 1px solid var(--border-input);
    background: var(--surface);
    color: var(--text-main);
    font-size: 0.92rem;
    outline: none;
}
.ann-input:focus {
    border-color: var(--accent-color);
    box-shadow: 0 0 0 3px var(--accent-ring);
}
.ann-btn {
    background: var(--accent-color);
    color: var(--btn-text);
    border: none;
    border-radius: 8px;
    padding: 0.65rem 1.25rem;
    font-weight: 700;
    font-size: 0.9rem;
    cursor: pointer;
}
.ann-meta {
    display: flex;
    justify-content: space-between;
    font-size: 0.78rem;
    color: var(--text-muted);
    margin-top: 0.45rem;
}
.ann-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}
.ann-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    padding: 0.95rem 1.15rem;
    border-radius: 10px;
    background: var(--surface-subtle);
    border: 1px solid var(--border-subtle);
}
.ann-msg {
    font-weight: 600;
    color: var(--text-main);
    font-size: 0.95rem;
}
.ann-time {
    font-size: 0.78rem;
    color: var(--text-muted);
    margin-top: 0.2rem;
}
.ann-del-btn {
    background: rgba(220, 38, 38, 0.14);
    color: #ef4444;
    border: 1px solid rgba(220, 38, 38, 0.35);
    border-radius: 7px;
    padding: 0.4rem 0.75rem;
    font-size: 0.78rem;
    font-weight: 700;
    cursor: pointer;
}
.alert-ok {
    background: rgba(22, 163, 74, 0.14);
    border: 1px solid rgba(22, 163, 74, 0.35);
    color: #16a34a;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
    font-weight: 600;
}
.alert-err {
    background: rgba(220, 38, 38, 0.14);
    border: 1px solid rgba(220, 38, 38, 0.35);
    color: #ef4444;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
    font-weight: 600;
}
</style>

<div class="ann-shell">
    <div class="ann-head">
        <h2>📢 Announcements</h2>
        <span style="font-size:0.85rem; color:var(--text-muted); font-weight:600;">
            Total: {{ $announcements->total() }}
        </span>
    </div>

    @if(session('success'))
        <div class="alert-ok">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-err">{{ $errors->first() }}</div>
    @endif

    <div class="ann-form-card">
        <form action="/announcements" method="POST">
            @csrf
            <div class="ann-form-row">
                <input
                    type="text"
                    id="announcementMessage"
                    name="message"
                    value="{{ old('message') }}"
                    maxlength="75"
                    placeholder="Write a short school announcement (max 75 chars)..."
                    class="ann-input"
                    required
                >
                <button type="submit" class="ann-btn">Post Announcement</button>
            </div>
            <div class="ann-meta">
                <span>Displayed to your school</span>
                <span id="charCounter">0 / 75</span>
            </div>
        </form>
    </div>

    <div class="ann-list">
        @forelse($announcements as $item)
            <div class="ann-item">
                <div>
                    <div class="ann-msg">{{ $item->message }}</div>
                    <div class="ann-time">{{ $item->created_at?->diffForHumans() }}</div>
                </div>
                <form action="/announcements/{{ $item->id }}" method="POST" onsubmit="return confirm('Delete this announcement?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="ann-del-btn">Delete</button>
                </form>
            </div>
        @empty
            <div style="text-align:center; padding:2rem; color:var(--text-muted);">
                No announcements posted yet.
            </div>
        @endforelse
    </div>

    @if($announcements->hasPages())
        <div style="margin-top:1.25rem;">
            {{ $announcements->links() }}
        </div>
    @endif
</div>

<script>
const msgInput = document.getElementById('announcementMessage');
const counter = document.getElementById('charCounter');
function updateCount() {
    if (!msgInput || !counter) return;
    counter.textContent = `${msgInput.value.length} / 75`;
}
msgInput?.addEventListener('input', updateCount);
updateCount();
</script>
</x-layout>

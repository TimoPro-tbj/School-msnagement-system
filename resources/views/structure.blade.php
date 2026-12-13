<x-layout>
<style>
.structure-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 2rem;
}
.structure-card {
    background: #fff;
    border-radius: 14px;
    padding: 1.75rem;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
    border: 1px solid #e2e8f0;
}
.structure-card h2 {
    font-size: 1.2rem;
    font-weight: 800;
    color: var(--accent, #2563eb);
    margin-top: 0;
    margin-bottom: 1.25rem;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 0.75rem;
}
.form-row-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.85rem;
}
@media (max-width: 520px) {
    .form-row-2 {
        grid-template-columns: 1fr;
    }
}
.form-group {
    margin-bottom: 1rem;
}
.form-group label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: #475569;
    margin-bottom: 0.35rem;
}
.form-group input, .form-group textarea {
    width: 100%;
    padding: 0.55rem 0.85rem;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    font-size: 0.9rem;
    outline: none;
    box-sizing: border-box;
}
.form-group input:focus, .form-group textarea:focus {
    border-color: var(--accent, #2563eb);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
.btn-save {
    background: var(--accent, #2563eb);
    color: #fff;
    border: none;
    padding: 0.65rem 1.2rem;
    border-radius: 8px;
    font-weight: 700;
    font-size: 0.85rem;
    cursor: pointer;
    width: 100%;
}
.btn-activate {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    padding: 0.25rem 0.65rem;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 700;
    cursor: pointer;
}
.item-list {
    margin-top: 1.5rem;
    border-top: 1px solid #f1f5f9;
    padding-top: 1rem;
    max-height: 260px;
    overflow-y: auto;
}
.list-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 10px;
    background: #f8fafc;
    border-radius: 8px;
    margin-bottom: 8px;
    font-size: 0.9rem;
    gap: 0.5rem;
}
.badge-active {
    background: #dcfce7;
    color: #15803d;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
}
.badge-expired {
    background: #fee2e2;
    color: #b91c1c;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
}
.alert-success {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #86efac;
    padding: 0.75rem 1rem;
    border-radius: 10px;
    margin-bottom: 1rem;
    font-weight: 600;
    font-size: 0.9rem;
}
.alert-error {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
    padding: 0.85rem 1rem;
    border-radius: 10px;
    margin-bottom: 1rem;
    font-size: 0.9rem;
}
</style>

<div style="margin-bottom: 1.5rem;">
    <h1 style="font-size: 1.5rem; font-weight: 800; color: #1e293b; margin: 0;">School Structure & Terms</h1>
    <p style="color: #64748b; font-size: 0.9rem; margin-top: 4px;">Organize academic terms, semesters, and study programs.</p>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert-error">
        <strong style="display:block; margin-bottom:0.35rem;">Please fix the following:</strong>
        <ul style="margin: 0; padding-left: 1.2rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="structure-grid">
    {{-- Academic Terms Section --}}
    <div class="structure-card">
        <h2>📅 Academic Terms</h2>
        <form action="{{ route('terms-programs.terms.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="term_name">Term Name</label>
                <input id="term_name" type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Term 1 or Semester 1" required>
            </div>
            <div class="form-group">
                <label for="term_year">Academic Year</label>
                <input id="term_year" type="text" name="year" value="{{ old('year', date('Y')) }}" placeholder="e.g. 2026" required>
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="starts_at">Start Date</label>
                    <input id="starts_at" type="date" name="starts_at" value="{{ old('starts_at') }}" required>
                </div>
                <div class="form-group">
                    <label for="ends_at">End Date</label>
                    <input id="ends_at" type="date" name="ends_at" value="{{ old('ends_at') }}" required>
                </div>
            </div>
            <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} style="width: auto;">
                <label for="is_active" style="margin: 0; cursor: pointer;">Set as Active Term</label>
            </div>
            <button type="submit" class="btn-save">Add Term</button>
        </form>

        <div class="item-list">
            @forelse($terms as $term)
            <div class="list-row">
                <div>
                    <strong>{{ $term->name }}</strong> ({{ $term->year }})
                    @if($term->starts_at && $term->ends_at)
                        <div style="font-size: 0.75rem; color: #64748b;">
                            {{ $term->starts_at->format('M d, Y') }} – {{ $term->ends_at->format('M d, Y') }}
                        </div>
                    @endif
                </div>
                <div style="display: flex; align-items: center; gap: 6px;">
                    @if($term->is_active)
                        <span class="badge-active">Active</span>
                    @elseif($term->isExpired())
                        <span class="badge-expired">Expired</span>
                    @else
                        <form action="{{ route('terms-programs.terms.activate', $term->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-activate">Activate</button>
                        </form>
                    @endif
                </div>
            </div>
            @empty
            <p style="text-align: center; color: #94a3b8; font-size: 0.85rem;">No terms added yet.</p>
            @endforelse
        </div>
    </div>

    {{-- Study Programs Section --}}
    <div class="structure-card">
        <h2>🎓 Study Programs / Departments</h2>
        <form action="{{ route('terms-programs.programs.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="program_name">Program Name</label>
                <input id="program_name" type="text" name="program_name" value="{{ old('program_name') }}" placeholder="e.g. Science Department / Grade 10" required>
            </div>
            <div class="form-group">
                <label for="program_description">Description (Optional)</label>
                <textarea id="program_description" name="description" rows="2" placeholder="Brief overview of the program...">{{ old('description') }}</textarea>
            </div>
            <button type="submit" class="btn-save">Add Program</button>
        </form>

        <div class="item-list">
            @forelse($programs as $program)
            <div class="list-row" style="flex-direction: column; align-items: flex-start; gap: 4px;">
                <strong>{{ $program->program_name }}</strong>
                @if($program->description)
                    <span style="color: #64748b; font-size: 0.8rem;">{{ $program->description }}</span>
                @endif
            </div>
            @empty
            <p style="text-align: center; color: #94a3b8; font-size: 0.85rem;">No programs added yet.</p>
            @endforelse
        </div>
    </div>
</div>
</x-layout>
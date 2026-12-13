<x-layout>
<style>
.rooms-shell {
    max-width: 1220px;
    margin: 2rem auto;
    padding: 1.75rem;
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
}
.rooms-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    padding-bottom: 1rem;
    margin-bottom: 1.5rem;
    border-bottom: 1px solid #e2e8f0;
}
.rooms-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
    gap: 1.25rem;
    margin-bottom: 1.75rem;
}
.panel-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 1.2rem;
}
.panel-box h3 {
    margin: 0 0 0.9rem 0;
    font-size: 1rem;
    font-weight: 800;
    color: #0f172a;
}
.field-row {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
    margin-bottom: 0.85rem;
}
.field-row label {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #475569;
}
.field-row input, .field-row select {
    padding: 0.55rem 0.75rem;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 0.88rem;
    background: #fff;
    color: #0f172a;
}
.btn-primary {
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 0.6rem 1rem;
    font-weight: 700;
    font-size: 0.86rem;
    cursor: pointer;
}
.btn-danger-sm {
    background: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fecaca;
    border-radius: 6px;
    padding: 0.35rem 0.65rem;
    font-size: 0.76rem;
    font-weight: 700;
    cursor: pointer;
}
.rooms-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.88rem;
}
.rooms-table th {
    text-align: left;
    padding: 0.8rem 1rem;
    background: #f1f5f9;
    color: #475569;
    font-size: 0.74rem;
    text-transform: uppercase;
    border-bottom: 1px solid #e2e8f0;
}
.rooms-table td {
    padding: 0.85rem 1rem;
    border-bottom: 1px solid #f1f5f9;
    color: #1e293b;
    vertical-align: middle;
}
</style>

<div class="rooms-shell">
    <div class="rooms-head">
        <div>
            <h2 style="margin:0; font-size:1.5rem; font-weight:800; color:#0f172a;">Courses &amp; Streams / Rooms</h2>
            <div style="font-size:0.85rem; color:#64748b;">Divide courses into rooms (e.g. Medicine A, Medicine B), assign class teachers, and manage rooms.</div>
        </div>
        <a href="{{ route('timetable.index') }}" style="background:#0f172a; color:#fff; padding:0.55rem 1rem; border-radius:8px; text-decoration:none; font-weight:700; font-size:0.85rem;">
            Open Timetable
        </a>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7; border:1px solid #86efac; color:#166534; padding:0.75rem 1rem; border-radius:10px; margin-bottom:1rem; font-weight:700;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#fee2e2; border:1px solid #fca5a5; color:#991b1b; padding:0.75rem 1rem; border-radius:10px; margin-bottom:1rem; font-weight:700;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="rooms-grid">
        <div class="panel-box">
            <h3>Create Course &amp; Streams</h3>
            <form action="{{ route('courses-rooms.courses.store') }}" method="POST">
                @csrf
                <div class="field-row">
                    <label>Course Name</label>
                    <input type="text" name="course_name" placeholder="e.g. Medicine" required>
                </div>
                <div class="field-row">
                    <label>Number of Rooms / Streams (Default 2: A &amp; B)</label>
                    <input type="number" name="room_count" min="1" max="26" value="2" required>
                </div>
                <button type="submit" class="btn-primary">Create Course &amp; Rooms</button>
            </form>
        </div>

        <div class="panel-box">
            <h3>Add Extra Room to Course</h3>
            <form action="{{ route('courses-rooms.rooms.store') }}" method="POST">
                @csrf
                <div class="field-row">
                    <label>Course</label>
                    <select name="course_id" required>
                        <option value="">Choose course...</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}">{{ $c->course_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field-row">
                    <label>Room Name</label>
                    <input type="text" name="room_name" placeholder="e.g. Medicine C" required>
                </div>
                <div class="field-row">
                    <label>Class Teacher (Optional)</label>
                    <select name="class_teacher_id">
                        <option value="">Unassigned</option>
                        @foreach($teachers as $t)
                            <option value="{{ $t->id }}">{{ $t->teacher_name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn-primary">Add Room</button>
            </form>
        </div>
    </div>

    <form method="GET" action="{{ route('courses-rooms.index') }}" style="display:flex; gap:0.75rem; align-items:center; margin-bottom:1rem;">
        <label style="font-size:0.8rem; font-weight:700; color:#475569;">Filter by Course:</label>
        <select name="course_id" onchange="this.form.submit()" style="padding:0.5rem 0.75rem; border:1px solid #cbd5e1; border-radius:8px;">
            <option value="">All Courses</option>
            @foreach($courses as $c)
                <option value="{{ $c->id }}" {{ (string) $selectedCourseId === (string) $c->id ? 'selected' : '' }}>
                    {{ $c->course_name }}
                </option>
            @endforeach
        </select>
    </form>

    <div style="overflow-x:auto; border:1px solid #e2e8f0; border-radius:12px;">
        <table class="rooms-table">
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Room</th>
                    <th>Students</th>
                    <th>Class Teacher</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                    <tr>
                        <td><strong>{{ $room->course?->course_name ?? '-' }}</strong></td>
                        <td>{{ $room->room_name }}</td>
                        <td>{{ $room->students_count }}</td>
                        <td>
                            <form action="{{ route('courses-rooms.rooms.teacher', $room->id) }}" method="POST" style="display:flex; gap:0.4rem; align-items:center;">
                                @csrf
                                @method('PATCH')
                                <select name="class_teacher_id" style="padding:0.35rem 0.5rem; border:1px solid #cbd5e1; border-radius:6px; font-size:0.82rem;">
                                    <option value="">-- None --</option>
                                    @foreach($teachers as $t)
                                        <option value="{{ $t->id }}" {{ $room->class_teacher_id == $t->id ? 'selected' : '' }}>
                                            {{ $t->teacher_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" style="background:#0f172a; color:#fff; border:none; border-radius:6px; padding:0.38rem 0.65rem; font-size:0.78rem; font-weight:700; cursor:pointer;">
                                    Assign
                                </button>
                            </form>
                        </td>
                        <td>
                            <form action="{{ route('courses-rooms.rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Delete {{ $room->room_name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748b; padding:1.5rem;">No rooms found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-layout>
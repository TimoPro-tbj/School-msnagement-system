<x-layout>
<style>
.tt-page {
    max-width: 1280px;
    margin: 1.75rem auto;
    padding: 1.5rem;
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05);
}
.tt-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1.25rem;
}
.tt-title {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    font-size: 1.35rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0;
}
.tt-actions {
    display: flex;
    gap: 0.65rem;
}
.btn-print {
    background: #2563eb;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    padding: 0.55rem 1rem;
    font-weight: 700;
    font-size: 0.85rem;
    cursor: pointer;
}
.btn-save {
    background: #4ade80;
    color: #052e16;
    border: none;
    border-radius: 8px;
    padding: 0.55rem 1.1rem;
    font-weight: 800;
    font-size: 0.85rem;
    cursor: pointer;
}
.tt-class-box {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 1rem 1.25rem;
    margin-bottom: 1.25rem;
    background: #ffffff;
}
.tt-class-box label {
    display: block;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    color: #475569;
    margin-bottom: 0.45rem;
}
.tt-class-box select {
    width: 100%;
    padding: 0.65rem 0.85rem;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 0.9rem;
    color: #0f172a;
    background: #fff;
}
.tt-matrix-wrap {
    overflow-x: auto;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
}
.tt-matrix {
    width: 100%;
    min-width: 960px;
    border-collapse: collapse;
}
.tt-matrix thead th {
    background: #0b1938;
    color: #ffffff;
    font-size: 0.76rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding: 0.85rem 0.75rem;
    text-align: left;
}
.tt-matrix tbody tr:nth-child(even) {
    background: #f8fafc;
}
.tt-matrix tbody td {
    padding: 0.85rem 0.75rem;
    border-bottom: 1px solid #e2e8f0;
    vertical-align: top;
}
.period-code {
    font-weight: 800;
    color: #0f172a;
    font-size: 0.9rem;
}
.period-time {
    font-size: 0.75rem;
    color: #64748b;
    margin-top: 0.15rem;
}
.cell-stack {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}
.cell-select {
    width: 100%;
    padding: 0.42rem 0.55rem;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 0.8rem;
    background: #ffffff;
    color: #1e293b;
}
.cell-dur-row {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.72rem;
    color: #64748b;
}
.cell-dur-input {
    width: 58px;
    padding: 0.22rem 0.35rem;
    border: 1px solid #cbd5e1;
    border-radius: 5px;
    font-size: 0.74rem;
    color: #0f172a;
}
@media print {
    .tt-actions, .cell-dur-row, .no-print { display: none !important; }
    .tt-page { box-shadow: none; border: none; margin: 0; padding: 0; }
}
</style>

<div class="tt-page">
    <div class="tt-topbar">
        <h2 class="tt-title"><span>🗓️</span> Timetable</h2>
        <div class="tt-actions">
            <button type="button" class="btn-print" onclick="window.print()">🖨️ Print</button>
            <button type="submit" form="timetable-grid-form" class="btn-save">💾 Save Timetable</button>
        </div>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7; border:1px solid #86efac; color:#166534; padding:0.75rem 1rem; border-radius:8px; margin-bottom:1rem; font-weight:700;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#fee2e2; border:1px solid #fca5a5; color:#991b1b; padding:0.75rem 1rem; border-radius:8px; margin-bottom:1rem; font-weight:700;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="tt-class-box">
        <form method="GET" action="{{ route('timetable.index') }}">
            <label for="room-selector">COURSE ROOM / STREAM *</label>
            <select id="room-selector" name="course_room_id" onchange="this.form.submit()">
                @forelse($rooms as $room)
                    <option value="{{ $room->id }}" {{ (string) $selectedRoomId === (string) $room->id ? 'selected' : '' }}>
                        {{ $room->room_name }} ({{ $room->course?->course_name ?? 'Course' }})
                    </option>
                @empty
                    <option value="">No rooms created yet — visit Courses &amp; Rooms first</option>
                @endforelse
            </select>
        </form>
    </div>

    <form id="timetable-grid-form" action="{{ route('timetable.store') }}" method="POST">
        @csrf
        <input type="hidden" name="course_room_id" value="{{ $selectedRoomId }}">

        <div class="tt-matrix-wrap">
            <table class="tt-matrix">
                <thead>
                    <tr>
                        <th style="width:120px;">PERIOD</th>
                        @foreach($days as $day)
                            <th>{{ strtoupper($day) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($periods as $pIndex => $period)
                        <tr>
                            <td>
                                <div class="period-code">{{ $period['code'] }}</div>
                                <div class="period-time">{{ $period['start'] }} - {{ $period['end'] }}</div>
                            </td>

                            @foreach($days as $day)
                                @php
                                    $existing = $slotMap[$day][$period['start']] ?? null;
                                    $selectedCourseId = old("grid.{$day}.{$pIndex}.course_id", $existing?->course_id);
                                    $selectedTeacherId = old("grid.{$day}.{$pIndex}.teacher_id", $existing?->teacher_id);
                                    $durationVal = old("grid.{$day}.{$pIndex}.duration_hours", $existing?->duration_hours ?? $period['duration']);
                                @endphp
                                <td>
                                    <div class="cell-stack">
                                        <input type="hidden" name="grid[{{ $day }}][{{ $pIndex }}][start_time]" value="{{ $period['start'] }}">

                                        <select
                                            name="grid[{{ $day }}][{{ $pIndex }}][course_id]"
                                            class="cell-select tt-course-select"
                                            data-target-teacher="teacher-{{ $day }}-{{ $pIndex }}"
                                        >
                                            <option value="">-- Course --</option>
                                            @foreach($courses as $course)
                                                <option value="{{ $course->id }}" {{ (string) $selectedCourseId === (string) $course->id ? 'selected' : '' }}>
                                                    {{ $course->course_name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <select
                                            id="teacher-{{ $day }}-{{ $pIndex }}"
                                            name="grid[{{ $day }}][{{ $pIndex }}][teacher_id]"
                                            class="cell-select tt-teacher-select"
                                            data-selected="{{ $selectedTeacherId }}"
                                        >
                                            <option value="">-- Teacher --</option>
                                            @foreach($teachers as $teacher)
                                                <option
                                                    value="{{ $teacher->id }}"
                                                    data-course-id="{{ $teacher->course_id }}"
                                                    {{ (string) $selectedTeacherId === (string) $teacher->id ? 'selected' : '' }}
                                                >
                                                    {{ $teacher->teacher_name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <div class="cell-dur-row">
                                            <span>Hrs:</span>
                                            <input
                                                type="number"
                                                step="0.5"
                                                min="0.5"
                                                max="8"
                                                name="grid[{{ $day }}][{{ $pIndex }}][duration_hours]"
                                                value="{{ $durationVal }}"
                                                class="cell-dur-input"
                                            >
                                        </div>
                                    </div>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function filterTeachersForCourse(courseSelect, teacherSelect, preserveValue) {
        const chosenCourseId = courseSelect.value;
        const currentVal = preserveValue ? (teacherSelect.dataset.selected || teacherSelect.value) : '';

        Array.from(teacherSelect.options).forEach((opt) => {
            if (!opt.value) {
                opt.hidden = false;
                return;
            }
            const teacherCourseId = opt.dataset.courseId || '';
            // Show teacher if no course is chosen yet, teacher has no fixed course, or teacher's course matches
            const matches = !chosenCourseId || !teacherCourseId || teacherCourseId === chosenCourseId;
            opt.hidden = !matches;
        });

        if (currentVal) {
            const matchingOpt = Array.from(teacherSelect.options).find(
                (o) => o.value === String(currentVal) && !o.hidden
            );
            teacherSelect.value = matchingOpt ? matchingOpt.value : '';
        } else {
            teacherSelect.value = '';
        }
    }

    document.querySelectorAll('.tt-course-select').forEach((courseSelect) => {
        const teacherSelect = document.getElementById(courseSelect.dataset.targetTeacher);
        if (!teacherSelect) return;

        filterTeachersForCourse(courseSelect, teacherSelect, true);

        courseSelect.addEventListener('change', function () {
            teacherSelect.dataset.selected = '';
            filterTeachersForCourse(courseSelect, teacherSelect, false);
        });
    });
});
</script>
</x-layout>
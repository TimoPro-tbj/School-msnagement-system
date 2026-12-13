v<x-layout>
<style>
.results-wrapper {
    --surface: var(--bg-surface, var(--card-bg, #ffffff));
    --surface-subtle: var(--bg-subtle, var(--surface-2, #f8fafc));
    --surface-header: var(--table-header-bg, var(--bg-muted, #f1f5f9));
    --text-main: var(--text-primary, var(--text-color, #0f172a));
    --text-body: var(--text-secondary, #1e293b);
    --text-muted: var(--text-muted, #64748b);
    --border-subtle: var(--border-color, var(--border, #e2e8f0));
    --border-input: var(--input-border, var(--border-color, #cbd5e1));
    --accent-color: var(--accent, #2563eb);
    --accent-ring: color-mix(in srgb, var(--accent-color) 16%, transparent);
    --primary-btn-text: var(--btn-primary-text, #ffffff);
    --secondary-btn-bg: var(--btn-secondary-bg, #0f172a);
    --secondary-btn-text: var(--btn-secondary-text, #ffffff);

    background: var(--surface);
    color: var(--text-body);
    border-radius: 14px;
    padding: 1.75rem;
    box-shadow: var(--shadow-md, 0 4px 16px rgba(15, 23, 42, 0.06));
    border: 1px solid var(--border-subtle);
}

:root[data-theme="dark"] .results-wrapper,
.dark .results-wrapper,
[data-theme="dark"] .results-wrapper {
    --surface: var(--bg-surface, var(--card-bg, #111827));
    --surface-subtle: var(--bg-subtle, var(--surface-2, #1e293b));
    --surface-header: var(--table-header-bg, var(--bg-muted, #1f2937));
    --text-main: var(--text-primary, var(--text-color, #f8fafc));
    --text-body: var(--text-secondary, #e2e8f0);
    --text-muted: var(--text-muted, #94a3b8);
    --border-subtle: var(--border-color, var(--border, #334155));
    --border-input: var(--input-border, var(--border-color, #475569));
    --secondary-btn-bg: var(--btn-secondary-bg, #334155);
    --secondary-btn-text: var(--btn-secondary-text, #f8fafc);
}

.results-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--border-subtle);
}
.results-header h2 {
    font-size: 1.4rem;
    font-weight: 800;
    color: var(--accent-color);
    margin: 0;
}
.results-count {
    font-size: 0.85rem;
    color: var(--text-muted);
    font-weight: 600;
}
.entry-card {
    background: var(--surface-subtle);
    border: 1px solid var(--border-subtle);
    border-radius: 12px;
    padding: 1.25rem;
    margin-bottom: 2rem;
}
.entry-card h3 {
    font-size: 1rem;
    font-weight: 700;
    color: var(--text-main);
    margin-top: 0;
    margin-bottom: 1rem;
}
.entry-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
}
.form-group label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--text-muted);
    margin-bottom: 0.35rem;
}
.form-group select,
.form-group input {
    width: 100%;
    padding: 0.55rem 0.85rem;
    border-radius: 8px;
    border: 1px solid var(--border-input);
    background: var(--surface);
    color: var(--text-main);
    font-size: 0.9rem;
    outline: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.form-group select:focus,
.form-group input:focus {
    border-color: var(--accent-color);
    box-shadow: 0 0 0 3px var(--accent-ring);
}
.course-hint {
    display: block;
    margin-top: 0.3rem;
    font-size: 0.76rem;
    color: var(--accent-color);
    font-weight: 600;
}
.btn-record {
    margin-top: 1rem;
    background: var(--accent-color);
    color: var(--primary-btn-text);
    border: none;
    padding: 0.65rem 1.35rem;
    border-radius: 8px;
    font-weight: 700;
    font-size: 0.9rem;
    cursor: pointer;
}
.btn-import {
    background: var(--secondary-btn-bg);
    color: var(--secondary-btn-text);
    border: 1px solid var(--border-subtle);
    padding: 0.65rem 1.25rem;
    border-radius: 8px;
    font-weight: 700;
    font-size: 0.9rem;
    cursor: pointer;
}
.btn-cancel {
    background: var(--surface-subtle);
    color: var(--text-body);
    border: 1px solid var(--border-input);
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
}
.btn-upload {
    background: var(--accent-color);
    color: var(--primary-btn-text);
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 700;
}
.filter-bar {
    display: flex;
    gap: 0.85rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
    align-items: center;
}
.filter-bar input,
.filter-bar select {
    padding: 0.52rem 0.9rem;
    border: 1px solid var(--border-input);
    border-radius: 8px;
    font-size: 0.85rem;
    background: var(--surface);
    color: var(--text-main);
}
.filter-bar input {
    min-width: 240px;
}
.table-scroll {
    overflow-x: auto;
    border: 1px solid var(--border-subtle);
    border-radius: 10px;
}
.results-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}
.results-table th {
    padding: 0.85rem 1rem;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--text-muted);
    background: var(--surface-header);
    border-bottom: 1px solid var(--border-subtle);
}
.results-table td {
    padding: 0.95rem 1rem;
    font-size: 0.9rem;
    color: var(--text-body);
    border-bottom: 1px solid var(--border-subtle);
}
.results-table tbody tr:last-child td {
    border-bottom: none;
}
.grade-pill {
    display: inline-block;
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
    font-weight: 700;
    font-size: 0.8rem;
}
.grade-A {
    background: rgba(22, 163, 74, 0.15);
    color: #15803d;
}
.grade-B {
    background: rgba(37, 99, 235, 0.15);
    color: #1d4ed8;
}
.grade-C {
    background: rgba(217, 119, 6, 0.16);
    color: #b45309;
}
.grade-D, .grade-F {
    background: rgba(220, 38, 38, 0.15);
    color: #b91c1c;
}
:root[data-theme="dark"] .grade-A, .dark .grade-A, [data-theme="dark"] .grade-A { color: #4ade80; }
:root[data-theme="dark"] .grade-B, .dark .grade-B, [data-theme="dark"] .grade-B { color: #60a5fa; }
:root[data-theme="dark"] .grade-C, .dark .grade-C, [data-theme="dark"] .grade-C { color: #fbbf24; }
:root[data-theme="dark"] .grade-D, .dark .grade-D, [data-theme="dark"] .grade-D,
:root[data-theme="dark"] .grade-F, .dark .grade-F, [data-theme="dark"] .grade-F { color: #f87171; }

.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(2, 6, 23, 0.65);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 3000;
    backdrop-filter: blur(4px);
}
.modal-overlay.active {
    display: flex;
}
.modal-box {
    background: var(--surface);
    width: 550px;
    max-width: 90%;
    border-radius: 14px;
    padding: 1.75rem;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    border: 1px solid var(--border-subtle);
    color: var(--text-body);
}
.modal-box h3 {
    margin-top: 0;
    color: var(--accent-color);
    font-size: 1.2rem;
}
.column-table {
    width: 100%;
    border-collapse: collapse;
    margin: 1rem 0;
    font-size: 0.85rem;
}
.column-table th, .column-table td {
    border: 1px solid var(--border-subtle);
    padding: 6px 10px;
    text-align: left;
}
.column-table th {
    background: var(--surface-header);
    color: var(--text-muted);
}
.alert-notice {
    background: rgba(245, 158, 11, 0.14);
    border-left: 4px solid #f59e0b;
    padding: 10px;
    font-size: 0.85rem;
    color: var(--text-main);
    border-radius: 4px;
    margin-bottom: 1rem;
}
</style>

<div class="results-wrapper">
    <div class="results-header">
        <h2>Exam Results &amp; Grading</h2>
        <span class="results-count">
            Total Records: {{ $results->count() }}
        </span>
    </div>

    @if(in_array(auth()->user()->role, ['admin', 'teacher']))
    <div style="margin-bottom: 1.5rem; display: flex; gap: 1rem;">
        <button type="button" class="btn-import" onclick="openImportModal()">Import Results via CSV</button>
    </div>

    <div class="entry-card">
        <h3>Record New Exam Score</h3>
        <form action="{{ route('exam_results.store') }}" method="POST" id="examScoreForm">
            @csrf
            <div class="entry-grid">
                <div class="form-group">
                    <label>Student</label>
                    <select name="student_id" id="studentSelect" required onchange="syncStudentCourse()">
                        <option value="" data-course-id="">Select Student</option>
                        @foreach($students as $student)
                            <option
                                value="{{ $student->id }}"
                                data-course-id="{{ $student->course_id }}"
                                data-course-name="{{ $student->course?->course_name ?? 'Unassigned' }}"
                            >
                                {{ $student->name }} ({{ $student->course?->course_name ?? 'No Course' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Course</label>
                    <select name="course_id" id="courseSelect" required>
                        <option value="">Select Student First</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                        @endforeach
                    </select>
                    <span id="studentCourseHint" class="course-hint">Only the student's assigned course can receive marks.</span>
                </div>

                <div class="form-group">
                    <label>Exam Name</label>
                    <input type="text" name="exam_name" placeholder="e.g. Midterm Exam" required>
                </div>

                <div class="form-group">
                    <label>Term</label>
                    <input type="text" name="term" placeholder="e.g. Term 1 2026" required>
                </div>

                <div class="form-group">
                    <label>Score Obtained</label>
                    <input type="number" step="0.01" name="score" placeholder="85" required>
                </div>

                <div class="form-group">
                    <label>Max Score</label>
                    <input type="number" step="0.01" name="max_score" value="100" required>
                </div>
            </div>
            <button type="submit" class="btn-record">Save Exam Result</button>
        </form>
    </div>

    <div id="importModal" class="modal-overlay">
        <div class="modal-box">
            <h3>Import Exam Results</h3>

            <div class="alert-notice">
                <strong>Important Notice:</strong> Each student can only be imported against their own assigned <code>course_id</code>.
            </div>

            <p style="font-size: 0.9rem; color: var(--text-muted);">Your CSV file must include a header row with the exact following columns:</p>

            <table class="column-table">
                <thead>
                    <tr>
                        <th>Column Name</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><code>student_id</code></td><td>Database ID of the student</td></tr>
                    <tr><td><code>course_id</code></td><td>Database ID of the student's assigned course</td></tr>
                    <tr><td><code>exam_name</code></td><td>Name of the test</td></tr>
                    <tr><td><code>term</code></td><td>Term name (e.g., Term 1 2026)</td></tr>
                    <tr><td><code>score</code></td><td>Marks obtained</td></tr>
                    <tr><td><code>max_score</code></td><td>Maximum possible marks</td></tr>
                </tbody>
            </table>

            <form action="{{ route('exam_results.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label>Select CSV File</label>
                    <input type="file" name="file" accept=".csv,.txt" required style="padding: 6px;">
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                    <button type="button" class="btn-cancel" onclick="closeImportModal()">Cancel</button>
                    <button type="submit" class="btn-upload">Upload &amp; Import</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <div class="filter-bar">
        <input type="text" id="resultSearch" placeholder="Search by student, exam, or term..." onkeyup="filterResults()">
        <select id="courseFilterSelect" onchange="filterResults()">
            <option value="">All Courses</option>
            @foreach($courses as $course)
                <option value="{{ strtolower($course->course_name) }}">{{ $course->course_name }}</option>
            @endforeach
        </select>
    </div>

    <div class="table-scroll">
        <table class="results-table" id="resultsTable">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Exam Name</th>
                    <th>Term</th>
                    <th>Score</th>
                    <th>Grade</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($results as $result)
                <tr data-course="{{ strtolower($result->course?->course_name ?? '') }}">
                    <td style="font-weight: 600;">{{ $result->student?->name ?? 'N/A' }}</td>
                    <td>{{ $result->course?->course_name ?? 'N/A' }}</td>
                    <td>{{ $result->exam_name }}</td>
                    <td>{{ $result->term }}</td>
                    <td><strong>{{ $result->score }}</strong> / {{ $result->max_score }}</td>
                    <td>
                        <span class="grade-pill grade-{{ $result->grade_letter }}">
                            {{ $result->grade_letter ?? '-' }}
                        </span>
                    </td>
                    <td style="color: var(--text-muted); font-size: 0.85rem;">{{ $result->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                        No exam results recorded yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function syncStudentCourse() {
    const studentSelect = document.getElementById('studentSelect');
    const courseSelect = document.getElementById('courseSelect');
    const hint = document.getElementById('studentCourseHint');

    if (!studentSelect || !courseSelect) return;

    const selectedOption = studentSelect.options[studentSelect.selectedIndex];
    const assignedCourseId = selectedOption?.dataset?.courseId || '';
    const assignedCourseName = selectedOption?.dataset?.courseName || '';

    Array.from(courseSelect.options).forEach(opt => {
        if (!opt.value) {
            opt.disabled = false;
            return;
        }
        opt.disabled = assignedCourseId !== '' && opt.value !== assignedCourseId;
    });

    if (assignedCourseId) {
        courseSelect.value = assignedCourseId;
        if (hint) {
            hint.textContent = 'Assigned course: ' + assignedCourseName;
        }
    } else {
        courseSelect.value = '';
        if (hint) {
            hint.textContent = "Only the student's assigned course can receive marks.";
        }
    }
}

document.getElementById('examScoreForm')?.addEventListener('submit', function(e) {
    const studentSelect = document.getElementById('studentSelect');
    const courseSelect = document.getElementById('courseSelect');
    const assignedCourseId = studentSelect?.options[studentSelect.selectedIndex]?.dataset?.courseId || '';

    if (!assignedCourseId || courseSelect.value !== assignedCourseId) {
        e.preventDefault();
        alert('This student can only be assigned marks for their own registered course.');
    }
});

function openImportModal() {
    document.getElementById('importModal').classList.add('active');
}
function closeImportModal() {
    document.getElementById('importModal').classList.remove('active');
}
function filterResults() {
    const query = (document.getElementById('resultSearch')?.value || '').toLowerCase();
    const selectedCourse = (document.getElementById('courseFilterSelect')?.value || '').toLowerCase();
    const rows = document.querySelectorAll('#resultsTable tbody tr[data-course]');

    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const rowCourse = (row.dataset.course || '').toLowerCase();
        const matchesText = text.includes(query);
        const matchesCourse = !selectedCourse || rowCourse === selectedCourse;
        row.style.display = (matchesText && matchesCourse) ? '' : 'none';
    });
}
</script>
</x-layout>
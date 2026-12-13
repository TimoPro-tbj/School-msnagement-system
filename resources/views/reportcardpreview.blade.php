<x-layout>
    <style>
        .preview-container {
            max-width: 800px; margin: 3rem auto; padding: 2.5rem;
            background: #fff; border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #2563eb; padding-bottom: 15px; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #1f2937; font-size: 1.5rem; }
        .btn-download { background: #2563eb; color: white; padding: 0.6rem 1.2rem; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.875rem; }
        .student-info { width: 100%; margin-bottom: 25px; border-collapse: collapse; }
        .student-info td { padding: 8px; font-size: 14px; vertical-align: top; }
        .student-info td.label { font-weight: bold; color: #4b5563; width: 30%; }
        .results-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .results-table th, .results-table td { border: 1px solid #d1d5db; padding: 10px; text-align: left; font-size: 13px; }
        .results-table th { background-color: #f3f4f6; color: #1f2937; font-weight: bold; }
    </style>

    <div class="preview-container">
        <div class="header">
            <h2>Academic Preview: {{ $student->name }}</h2>
            <a href="{{ route('students.report_card', $student->id) }}" class="btn-download">📥 Download Official PDF</a>
        </div>

        <table class="student-info">
            <tr>
                <td class="label">Admission Date:</td>
                <td>{{ $student->created_at->format('M d, Y') }}</td>
                <td class="label">Assigned Course:</td>
                <td>{{ $student->course->course_name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Admission Term:</td>
                <td>{{ $student->admission_term ?? 'N/A' }}</td>
                <td class="label">Current Term:</td>
                <td>{{ $student->term ?? 'N/A' }}</td>
            </tr>
        </table>

        <h3 style="color: #1f2937; border-bottom: 1px solid #e5e7eb; padding-bottom: 5px;">Exam Results</h3>

        <table class="results-table">
            <thead>
                <tr>
                    <th>Exam / Subject Title</th>
                    <th>Score</th>
                    <th>Grade</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @forelse($examResults as $result)
                    <tr>
                        <td>{{ $result->title ?? 'Standard Assessment' }}</td>
                        <td>{{ $result->score }}</td>
                        <td>{{ $result->grade ?? '-' }}</td>
                        <td>{{ $result->remarks ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #6b7280;">No exam results recorded for this student yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>

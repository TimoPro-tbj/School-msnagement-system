<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student Report Card</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; line-height: 1.5; margin: 0; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #2563eb; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { margin: 0; color: #1f2937; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; color: #6b7280; font-size: 14px; }
        
        .student-info { width: 100%; margin-bottom: 25px; border-collapse: collapse; }
        .student-info td { padding: 8px; font-size: 14px; vertical-align: top; }
        .student-info td.label { font-weight: bold; color: #4b5563; width: 30%; }
        
        .results-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .results-table th, .results-table td { border: 1px solid #d1d5db; padding: 10px; text-align: left; font-size: 13px; }
        .results-table th { background-color: #f3f4f6; color: #1f2937; font-weight: bold; }
        .results-table tr:nth-child(even) { background-color: #f9fafb; }
        
        .footer { margin-top: 40px; text-align: center; font-size: 12px; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Official Academic Report Card</h1>
        <p>School Management System Record</p>
    </div>

    <table class="student-info">
        <tr>
            <td class="label">Student Name:</td>
            <td>{{ $student->name }}</td>
            <td class="label">Admission Date:</td>
            <td>{{ $student->created_at->format('M d, Y') }}</td>
        </tr>
        <tr>
            <td class="label">Assigned Course:</td>
            <td>{{ $student->course->course_name ?? 'N/A' }}</td>
            <td class="label">Admission Term:</td>
            <td>{{ $student->admission_term ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Current Term:</td>
            <td>{{ $student->term ?? 'N/A' }}</td>
            <td class="label">Report Generated:</td>
            <td>{{ date('M d, Y') }}</td>
        </tr>
    </table>

    <h3 style="color: #1f2937; border-bottom: 1px solid #e5e7eb; padding-bottom: 5px;">Exam Results & Performance</h3>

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

    <div class="footer">
        <p>This is a computer-generated document. Valid without signature unless modified.</p>
    </div>

</body>
</html>
<x-layout>
<div style="max-width: 900px; margin: 2rem auto; background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
    <h2>Attendance Register</h2>

    <form method="GET" action="/attendance" style="display: flex; gap: 1rem; margin: 1.5rem 0; align-items: flex-end;">
        <div>
            <label for="course_id">Select Course</label>
            <select name="course_id" id="course_id" onchange="this.form.submit()" style="padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1;">
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" {{ $selectedCourseId == $course->id ? 'selected' : '' }}>
                        {{ $course->course_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="date">Select Date</label>
            <input type="date" name="date" id="date" value="{{ $selectedDate }}" onchange="this.form.submit()" style="padding: 7px; border-radius: 6px; border: 1px solid #cbd5e1;">
        </div>
    </form>

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif

    <form action="/attendance" method="POST">
        @csrf
        <input type="hidden" name="date" value="{{ $selectedDate }}">

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 1.5rem;">
            <thead>
                <tr style="background: #f1f5f9; text-align: left;">
                    <th style="padding: 10px; border-bottom: 1px solid #cbd5e1;">Student Name</th>
                    <th style="padding: 10px; border-bottom: 1px solid #cbd5e1; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    @php
                        $currentStatus = $student->attendances->first()?->status ?? 'Present';
                    @endphp
                    <tr>
                        <td style="padding: 10px; border-bottom: 1px solid #e2e8f0;">{{ $student->name }}</td>
                        <td style="padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: center;">
                            <label style="margin-right: 15px;">
                                <input type="radio" name="attendance[{{ $student->id }}]" value="Present" {{ $currentStatus === 'Present' ? 'checked' : '' }}> Present
                            </label>
                            <label style="margin-right: 15px;">
                                <input type="radio" name="attendance[{{ $student->id }}]" value="Absent" {{ $currentStatus === 'Absent' ? 'checked' : '' }}> Absent
                            </label>
                            <label>
                                <input type="radio" name="attendance[{{ $student->id }}]" value="Late" {{ $currentStatus === 'Late' ? 'checked' : '' }}> Late
                            </label>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" style="padding: 20px; text-align: center; color: #64748b;">No students found in this course.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($students->isNotEmpty())
            <button type="submit" style="padding: 10px 20px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">Save Attendance</button>
        @endif
    </form>
</div>
</x-layout>

<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $school = Auth::user()->school;
        $courses = Courses::where('school_id', $school->id)->get();

        $selectedCourseId = $request->input('course_id', $courses->first()?->id);
        $selectedDate = $request->input('date', date('Y-m-d'));

        $students = Student::where('school_id', $school->id)
            ->when($selectedCourseId, function ($query, $courseId) {
                return $query->where('course_id', $courseId);
            })
            ->with(['attendances' => function ($query) use ($selectedDate) {
                $query->where('date', $selectedDate);
            }])
            ->get();

        return view('attendances.index', compact('courses', 'students', 'selectedCourseId', 'selectedDate'));
    }

    public function store(Request $request)
    {
        $school = Auth::user()->school;
        $validated = $request->validate([
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*' => 'required|in:Present,Absent,Late',
        ]);

        foreach ($validated['attendance'] as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'student_id' => $studentId,
                    'date' => $validated['date'],
                ],
                [
                    'status' => $status,
                ]
            );
        }

        return redirect()->back()->with('success', 'Attendance saved successfully!');
    }
}

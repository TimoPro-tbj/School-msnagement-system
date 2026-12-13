<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Discipline;
use App\Models\Guardian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GuardianDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $school = $user->school;
        $schoolId = $school?->id ?? $user->school_id;

        $guardian = Guardian::with([
            'students' => function ($q) use ($schoolId) {
                $q->where('students.school_id', $schoolId)
                    ->with([
                        'course.teachers.user',
                        'courseRoom.classTeacher.user',
                        'examResults.course',
                        'attendances' => fn ($a) => $a->latest('date')->limit(20),
                    ]);
            },
        ])
            ->where('school_id', $schoolId)
            ->where('user_id', $user->id)
            ->first();

        if (!$guardian) {
            return redirect('/dashboard')->withErrors([
                'guardian' => 'No guardian profile is linked to your account.',
            ]);
        }

        $students = $guardian->students;
        $selectedStudentId = (int) $request->input('student_id', $students->first()?->id ?? 0);
        $activeStudent = $students->firstWhere('id', $selectedStudentId) ?? $students->first();

        $disciplineCases = collect();
        $attendanceSummary = ['present' => 0, 'late' => 0, 'absent' => 0, 'total' => 0];
        $classTeacher = null;

        if ($activeStudent) {
            $classTeacher = $activeStudent->courseRoom?->classTeacher
                ?? $activeStudent->course?->teachers?->first();

            if (Schema::hasTable('disciplines')) {
                $disciplineCases = Discipline::where('school_id', $schoolId)
                    ->where('student_id', $activeStudent->id)
                    ->latest('incident_date')
                    ->latest('id')
                    ->get();
            }

            $allAttendances = $activeStudent->attendances;
            $attendanceSummary = [
                'present' => $allAttendances->where('status', 'present')->count(),
                'late'    => $allAttendances->where('status', 'late')->count(),
                'absent'  => $allAttendances->where('status', 'absent')->count(),
                'total'   => $allAttendances->count(),
            ];
        }

        $announcements = Announcement::where('school_id', $schoolId)
            ->latest()
            ->take(5)
            ->get();

        $concerns = collect();
        if (Schema::hasTable('guardian_concerns')) {
            $concerns = DB::table('guardian_concerns')
                ->where('school_id', $schoolId)
                ->where('guardian_id', $guardian->id)
                ->orderByDesc('id')
                ->get();
        }

        return view('dashboard.guardian', compact(
            'user',
            'school',
            'guardian',
            'students',
            'activeStudent',
            'classTeacher',
            'disciplineCases',
            'attendanceSummary',
            'announcements',
            'concerns'
        ));
    }

    public function storeConcern(Request $request)
    {
        $user = Auth::user();
        $schoolId = $user->school?->id ?? $user->school_id;

        $guardian = Guardian::with('students')
            ->where('school_id', $schoolId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $validated = $request->validate([
            'student_id' => ['required', 'integer'],
            'subject'    => ['required', 'string', 'max:150'],
            'message'    => ['required', 'string', 'max:2000'],
        ]);

        $student = $guardian->students->firstWhere('id', (int) $validated['student_id']);
        if (!$student) {
            return back()->withErrors(['student_id' => 'Invalid student selected.']);
        }

        DB::table('guardian_concerns')->insert([
            'school_id'   => $schoolId,
            'guardian_id' => $guardian->id,
            'student_id'  => $student->id,
            'course_id'   => $student->course_id,
            'subject'     => trim($validated['subject']),
            'message'     => trim($validated['message']),
            'status'      => 'open',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect()
            ->route('guardian.dashboard', ['student_id' => $student->id])
            ->with('success', 'Your concern has been submitted to the school administration.');
    }
}
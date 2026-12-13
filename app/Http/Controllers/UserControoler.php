<?php

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Courses;
use App\Models\ExamResult;
use App\Models\Fee;
use App\Models\Guardian;
use App\Models\School;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserControoler extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $school = $user->school;

        if (!$school) {
            return redirect()->route('login');
        }

        $schoolId = $school->id;

        $announcements = Announcement::where('school_id', $schoolId)->latest()->get();
        $latestAnnouncement = $announcements->first()?->message;

        $students = Student::with(['course', 'guardians', 'fees', 'attendances', 'examResults'])
            ->where('school_id', $schoolId)
            ->latest()
            ->get();

        $teachers = Teacher::with(['user', 'course'])
            ->where('school_id', $schoolId)
            ->latest()
            ->get();

        $courses = Courses::withCount(['students', 'teachers'])
            ->where('school_id', $schoolId)
            ->get();

        $courseRooms = \App\Models\CourseRoom::with(['course', 'classTeacher'])
            ->where('school_id', $schoolId)
            ->orderBy('room_name')
            ->get();

        $guardians = Guardian::with('students')
            ->where('school_id', $schoolId)
            ->latest()
            ->get();

        $users = User::where('school_id', $schoolId)->latest()->get();

        $timetables = Timetable::with(['course', 'teacher'])
            ->where('school_id', $schoolId)
            ->get();

        $fees = Fee::with('student')
            ->where('school_id', $schoolId)
            ->latest()
            ->get();

        $examResults = ExamResult::with(['student', 'course'])
            ->where('school_id', $schoolId)
            ->latest()
            ->get();

        $todayAttendances = Attendance::with('student')
            ->where('school_id', $schoolId)
            ->whereDate('date', today())
            ->get();

        $recentActions = Action::with('admin')
            ->whereHas('admin', fn ($query) => $query->where('school_id', $schoolId))
            ->latest()
            ->take(15)
            ->get();

        $studentsCount = $students->count();
        $teachersCount = $teachers->count();
        $coursesCount = $courses->count();
        $guardiansCount = $guardians->count();
        $usersCount = $users->count();

        $totalFeesExpected = $fees->sum('amount');
        $totalFeesCollected = $fees->sum('amount_paid');
        $totalFeesPending = $totalFeesExpected - $totalFeesCollected;
        $paidFeesCount = $fees->where('status', 'paid')->count();
        $pendingFeesCount = $fees->whereIn('status', ['pending', 'partial', 'overdue'])->count();

        $presentTodayCount = $todayAttendances->filter(fn ($a) => strtolower($a->status ?? '') === 'present')->count();
        $absentTodayCount = $todayAttendances->filter(fn ($a) => strtolower($a->status ?? '') === 'absent')->count();
        $lateTodayCount = $todayAttendances->filter(fn ($a) => strtolower($a->status ?? '') === 'late')->count();

        $averageExamScore = round($examResults->avg('score') ?? 0, 2);

        $last7Days = collect(range(6, 0))->map(fn ($daysAgo) => now()->subDays($daysAgo)->toDateString());
        $weekAttendances = Attendance::where('school_id', $schoolId)
            ->whereDate('date', '>=', $last7Days->first())
            ->whereDate('date', '<=', $last7Days->last())
            ->get();

        $chartLabels = $last7Days->map(fn ($d) => \Carbon\Carbon::parse($d)->format('D'))->values();
        $presentSeries = $last7Days->map(fn ($d) => $weekAttendances->filter(fn ($a) => \Carbon\Carbon::parse($a->date)->toDateString() === $d && strtolower($a->status ?? '') === 'present')->count())->values();
        $lateSeries = $last7Days->map(fn ($d) => $weekAttendances->filter(fn ($a) => \Carbon\Carbon::parse($a->date)->toDateString() === $d && strtolower($a->status ?? '') === 'late')->count())->values();
        $absentSeries = $last7Days->map(fn ($d) => $weekAttendances->filter(fn ($a) => \Carbon\Carbon::parse($a->date)->toDateString() === $d && strtolower($a->status ?? '') === 'absent')->count())->values();
        $feeSeries = $last7Days->map(fn ($d) => (float) $fees->filter(fn ($f) => $f->updated_at && $f->updated_at->toDateString() === $d)->sum('amount_paid'))->values();

        $maleCount = $students->filter(fn ($s) => strtolower($s->gender ?? '') === 'male')->count();
        $femaleCount = $students->filter(fn ($s) => strtolower($s->gender ?? '') === 'female')->count();
        $otherGenderCount = max(0, $studentsCount - $maleCount - $femaleCount);

        return view('dashboard', compact(
            'user',
            'school',
            'announcements',
            'latestAnnouncement',
            'students',
            'teachers',
            'courses',
            'courseRooms',
            'guardians',
            'users',
            'timetables',
            'fees',
            'examResults',
            'todayAttendances',
            'recentActions',
            'studentsCount',
            'teachersCount',
            'coursesCount',
            'guardiansCount',
            'usersCount',
            'totalFeesExpected',
            'totalFeesCollected',
            'totalFeesPending',
            'paidFeesCount',
            'pendingFeesCount',
            'presentTodayCount',
            'absentTodayCount',
            'lateTodayCount',
            'averageExamScore',
            'chartLabels',
            'presentSeries',
            'lateSeries',
            'absentSeries',
            'feeSeries',
            'maleCount',
            'femaleCount',
            'otherGenderCount'
        ));
    }
    public function index()
    {
        $school = Auth::user()->school;

        return view('nav', compact('school'));
    }

    public function create()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'schoolname' => ['required', 'string', 'max:75'],
            'schoolcode' => ['required', 'string', 'max:20', 'unique:schools,school_code'],
            'email'      => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'   => ['required', 'string', 'min:8'],
            'badge_path' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2049'],
        ]);

        $user = DB::transaction(function () use ($validated, $request) {
            $badgePath = null;

            if ($request->hasFile('badge_path')) {
                $badgePath = $request->file('badge_path')->store('badges', 'public');
            }

            $school = School::create([
                'school_name' => $validated['schoolname'],
                'school_code' => $validated['schoolcode'],
                'badge_path'  => $badgePath,
            ]);

            return User::create([
                'school_id' => $school->id,
                'name'      => $validated['schoolname'] . ' Admin',
                'email'     => $validated['email'],
                'password'  => Hash::make($validated['password']),
                'role'      => 'admin',
            ]);
        });

        Auth::login($user);

        return redirect('/dashboard');
    }

    public function show(School $school)
    {
        return view('admin.show', compact('school'));
    }

    public function edit(School $school)
    {
        return view('admin.edit', compact('school'));
    }

    public function update(Request $request, School $school)
    {
        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:75'],
            'school_code' => ['required', 'string', 'max:20', 'unique:schools,school_code,' . $school->id],
            'email'       => ['nullable', 'email', 'max:255'],
            'phone'       => ['nullable', 'string', 'max:30'],
            'address'     => ['nullable', 'string', 'max:255'],
            'badge_path'  => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2049'],
        ]);

        if ($request->hasFile('badge_path')) {
            $validated['badge_path'] = $request->file('badge_path')->store('badges', 'public');
        }

        $school->update($validated);

        return back();
    }

    public function destroy(School $school)
    {
        $school->delete();

        return redirect('/');
    }
}
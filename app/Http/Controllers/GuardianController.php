<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class GuardianController extends Controller
{
    public function index(Request $request)
    {
        $school = Auth::user()->school;
        $schoolId = $school?->id ?? Auth::user()->school_id;
        $courseId = $request->input('course_id');
        $search = trim((string) $request->input('q', ''));

        $courses = Courses::where('school_id', $schoolId)
            ->orderBy('course_name')
            ->get();

        $students = Student::with('course')
            ->where('school_id', $schoolId)
            ->orderBy('name')
            ->get();

        $guardiansQuery = Guardian::where('school_id', $schoolId)
            ->with(['user', 'students.course']);

        if (!empty($courseId)) {
            $guardiansQuery->whereHas('students', function ($q) use ($courseId) {
                $q->where('course_id', (int) $courseId);
            });
        }

        if ($search !== '') {
            $guardiansQuery->where(function ($q) use ($search) {
                $q->where('guardian_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('relationship', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$search}%"))
                    ->orWhereHas('students', fn ($s) => $s->where('name', 'like', "%{$search}%"));
            });
        }

        $guardians = $guardiansQuery->orderBy('guardian_name')->get();

        $complaints = collect();
        foreach (['guardian_complaints', 'guardian_concerns', 'complaints', 'concerns'] as $table) {
            if (Schema::hasTable($table)) {
                $rows = DB::table($table)
                    ->where('school_id', $schoolId)
                    ->orderByDesc('id')
                    ->get();

                $studentMap = $students->keyBy('id');
                $guardianMap = $guardians->keyBy('id');

                $complaints = $rows->map(function ($row) use ($studentMap, $guardianMap) {
                    $student = isset($row->student_id) ? $studentMap->get((int) $row->student_id) : null;
                    $guardian = isset($row->guardian_id) ? $guardianMap->get((int) $row->guardian_id) : null;

                    return (object) [
                        'id' => $row->id,
                        'guardian_name' => $guardian?->guardian_name ?? ($row->guardian_name ?? 'Guardian'),
                        'student_name' => $student?->name ?? ($row->student_name ?? 'Student'),
                        'course_id' => $row->course_id ?? $student?->course_id,
                        'course_name' => $student?->course?->course_name ?? ($row->course_name ?? 'General'),
                        'subject' => $row->subject ?? $row->title ?? $row->topic ?? 'Concern',
                        'message' => $row->message ?? $row->description ?? $row->concern ?? $row->complaint ?? '',
                        'status' => $row->status ?? 'open',
                        'created_at' => $row->created_at ?? null,
                    ];
                });

                if (!empty($courseId)) {
                    $complaints = $complaints->filter(fn ($c) => (int) ($c->course_id ?? 0) === (int) $courseId)->values();
                }

                break;
            }
        }

        return view('others.guardians', compact(
            'guardians',
            'students',
            'courses',
            'school',
            'complaints',
            'courseId',
            'search'
        ));
    }

    public function create()
    {
        $school = Auth::user()->school;
        $students = Student::where('school_id', $school->id)->get();

        return view('create.guardians', compact('students', 'school'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'guardian_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:50',
            'relationship' => 'required|string|max:50',
            'address' => 'nullable|string|max:255',
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
        ]);

        $school = Auth::user()->school;

        DB::transaction(function () use ($validated, $school) {
            $user = User::create([
                'school_id' => $school->id,
                'name' => $validated['guardian_name'],
                'email' => strtolower(trim($validated['email'])),
                'password' => Hash::make('defaultPassword123'),
                'role' => 'parent',
            ]);

            $guardian = Guardian::create([
                'school_id' => $school->id,
                'user_id' => $user->id,
                'guardian_name' => $validated['guardian_name'],
                'phone' => $validated['phone'],
                'relationship' => $validated['relationship'],
                'address' => $validated['address'] ?? null,
            ]);

            $guardian->students()->sync($validated['student_ids']);
        });

        return redirect('/dashboard')->with('success', 'Guardian added successfully.');
    }

    public function edit(Guardian $guardian)
    {
        $school = Auth::user()->school;
        $students = Student::where('school_id', $school->id)->get();
        $guardian->load(['user', 'students']);

        return view('editplace.guardiansedit', compact('guardian', 'students'));
    }

    public function update(Request $request, Guardian $guardian)
    {
        $guardian->loadMissing('user');
        $email = strtolower(trim((string) $request->input('email')));

        $validated = $request->validate([
            'guardian_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($guardian->user_id),
            ],
            'phone' => 'required|string|max:50',
            'relationship' => 'required|string|max:50',
            'address' => 'nullable|string|max:255',
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
        ]);

        $validated['email'] = $email;

        DB::transaction(function () use ($validated, $guardian) {
            $guardian->update([
                'guardian_name' => $validated['guardian_name'],
                'phone' => $validated['phone'],
                'relationship' => $validated['relationship'],
                'address' => $validated['address'] ?? null,
            ]);

            if ($guardian->user_id) {
                User::where('id', $guardian->user_id)->update([
                    'name' => $validated['guardian_name'],
                    'email' => $validated['email'],
                ]);
            }

            $guardian->students()->sync($validated['student_ids']);
        });

        return redirect('/guardians/index')->with('success', 'Guardian updated successfully.');
    }

    public function destroy(Guardian $guardian)
    {
        DB::transaction(function () use ($guardian) {
            if ($guardian->user_id) {
                User::where('id', $guardian->user_id)->delete();
            }
            $guardian->students()->detach();
            $guardian->delete();
        });

        return redirect('/guardians/index')->with('success', 'Guardian deleted successfully.');
    }
}
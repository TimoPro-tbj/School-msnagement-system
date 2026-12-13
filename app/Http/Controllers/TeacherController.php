<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use App\Models\CourseRoom;
use App\Models\ExamResult;
use App\Models\Student;
use App\Models\Timetable;
use App\Models\Announcement;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Smalot\PdfParser\Parser;

class TeacherController extends BaseController
{
 public function view(Request $request)
    {
        $user = Auth::user();
        $school = $user->school;

        if (!$school) {
            return redirect()->route('login');
        }

        $schoolId = $school->id;

        $teacher = Teacher::with(['user', 'course', 'courseRoom'])
            ->where('school_id', $schoolId)
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('email', $user->email);
            })
            ->first();

        if (!$teacher) {
            return redirect('/dashboard')->withErrors([
                'teacher' => 'No teacher profile is linked to your account.',
            ]);
        }

        $announcements = Announcement::where('school_id', $schoolId)
            ->latest()
            ->get();

        $latestAnnouncement = $announcements->first()?->message;

        $managedRoomIds = CourseRoom::where('school_id', $schoolId)
            ->where('class_teacher_id', $teacher->id)
            ->pluck('id');

        $roomIds = collect([$teacher->course_room_id])
            ->merge($managedRoomIds)
            ->filter()
            ->unique()
            ->values();

        $courseIds = collect([$teacher->course_id])
            ->merge(
                Timetable::where('school_id', $schoolId)
                    ->where('teacher_id', $teacher->id)
                    ->pluck('course_id')
            )
            ->merge(
                CourseRoom::where('school_id', $schoolId)
                    ->whereIn('id', $roomIds)
                    ->pluck('course_id')
            )
            ->filter()
            ->unique()
            ->values();

        $courses = Courses::withCount('students')
            ->where('school_id', $schoolId)
            ->when($courseIds->isNotEmpty(), fn ($q) => $q->whereIn('id', $courseIds), fn ($q) => $q->whereRaw('1 = 0'))
            ->orderBy('course_name')
            ->get();

        $periods = Timetable::with(['course', 'courseRoom'])
            ->where('school_id', $schoolId)
            ->where(function ($q) use ($teacher, $roomIds) {
                $q->where('teacher_id', $teacher->id);
                if ($roomIds->isNotEmpty()) {
                    $q->orWhereIn('course_room_id', $roomIds);
                }
            })
            ->orderByRaw("CASE day_of_week
                WHEN 'Monday' THEN 1
                WHEN 'Tuesday' THEN 2
                WHEN 'Wednesday' THEN 3
                WHEN 'Thursday' THEN 4
                WHEN 'Friday' THEN 5
                WHEN 'Saturday' THEN 6
                ELSE 7 END")
            ->orderBy('start_time')
            ->get();

        $students = Student::with(['course', 'courseRoom', 'examResults'])
            ->where('school_id', $schoolId)
            ->where(function ($q) use ($courseIds, $roomIds) {
                $hasCondition = false;
                if ($courseIds->isNotEmpty()) {
                    $q->whereIn('course_id', $courseIds);
                    $hasCondition = true;
                }
                if ($roomIds->isNotEmpty()) {
                    if ($hasCondition) {
                        $q->orWhereIn('course_room_id', $roomIds);
                    } else {
                        $q->whereIn('course_room_id', $roomIds);
                        $hasCondition = true;
                    }
                }
                if (!$hasCondition) {
                    $q->whereRaw('1 = 0');
                }
            })
            ->orderBy('name')
            ->get();

        $studentIds = $students->pluck('id');

        $examResults = ExamResult::with(['student', 'course'])
            ->where('school_id', $schoolId)
            ->when($studentIds->isNotEmpty(), fn ($q) => $q->whereIn('student_id', $studentIds), fn ($q) => $q->whereRaw('1 = 0'))
            ->latest()
            ->get();

        return view('dashboard.teacher', compact(
            'user',
            'school',
            'teacher',
            'announcements',
            'latestAnnouncement',
            'courses',
            'periods',
            'students',
            'examResults'
        ));
    }
    public function create()
    {
        return view('create.teachers');
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id'    => 'nullable|exists:courses,id',
            'teacher_name' => 'nullable|string|max:255',
            'email'        => 'nullable|email|max:255',
            'image_path'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'bulk_file'    => 'nullable|file|mimes:csv,xlsx,xls,pdf,txt|max:5120',
        ]);

        $school = Auth::user()?->school;
        if (!$school) {
            return back()->withErrors(['error' => 'No school found for your account.']);
        }

        $createdCount = 0;
        $assignedStaffIds = [];

        if ($request->filled('teacher_name')) {
            if ($request->filled('email') && User::where('email', $request->email)->exists()) {
                return back()->withInput()->withErrors(['email' => 'This email is already in use.']);
            }

            DB::transaction(function () use ($request, $school, &$createdCount, &$assignedStaffIds) {
                $user = null;
                if ($request->filled('email')) {
                    $user = User::create([
                        'school_id' => $school->id,
                        'name'      => $request->teacher_name,
                        'email'     => $request->email,
                        'password'  => Hash::make('defaultPassword123'),
                        'role'      => 'teacher',
                    ]);
                }

                $teacher = Teacher::create([
                    'school_id'    => $school->id,
                    'user_id'      => $user?->id,
                    'course_id'    => $request->course_id ?: null,
                    'teacher_name' => $request->teacher_name,
                    'staff_id'     => 'TEMP-' . Str::upper(Str::random(8)),
                    'image_path'   => null,
                ]);

                $staffId = 'STF-' . $school->id . '-' . str_pad((string) $teacher->id, 4, '0', STR_PAD_LEFT);
                $updates = ['staff_id' => $staffId];

                if ($request->hasFile('image_path')) {
                    $folderPath = "teachers/id_{$teacher->id}/assets";
                    $updates['image_path'] = $request->file('image_path')->store($folderPath, 'public');
                }

                $teacher->update($updates);
                $assignedStaffIds[] = $staffId;
                $createdCount++;
            });
        }

        if ($request->hasFile('bulk_file')) {
            $file = $request->file('bulk_file');
            $ext  = strtolower($file->getClientOriginalExtension());

            if (in_array($ext, ['csv', 'xlsx', 'xls', 'txt'])) {
                $rawRows = Excel::toArray([], $file)[0] ?? [];
                if (!empty($rawRows)) {
                    $headers = array_map(fn ($h) => strtolower(trim((string) $h)), array_shift($rawRows));

                    foreach ($rawRows as $cells) {
                        if (count(array_filter($cells, fn ($v) => trim((string) $v) !== '')) === 0) {
                            continue;
                        }

                        $row = [];
                        foreach ($headers as $i => $key) {
                            $row[$key] = isset($cells[$i]) ? trim((string) $cells[$i]) : null;
                        }

                        $teacherName = $row['teacher_name'] ?? $row['name'] ?? null;
                        $email = $row['email'] ?? null;
                        $customStaffId = $row['staff_id'] ?? null;
                        $courseValue = $row['course'] ?? $row['course_id'] ?? null;

                        if (empty($teacherName)) {
                            continue;
                        }

                        $courseId = null;
                        if (!empty($courseValue)) {
                            if (is_numeric($courseValue)) {
                                $courseId = Courses::where('school_id', $school->id)->where('id', (int) $courseValue)->value('id');
                            } else {
                                $courseId = Courses::where('school_id', $school->id)
                                    ->where(function ($q) use ($courseValue) {
                                        $q->where('course_name', $courseValue)->orWhere('name', $courseValue);
                                    })
                                    ->value('id');
                            }
                        }

                        DB::transaction(function () use ($teacherName, $email, $customStaffId, $courseId, $school, &$createdCount, &$assignedStaffIds) {
                            $user = null;
                            if (!empty($email)) {
                                $user = User::firstOrCreate(
                                    ['email' => $email],
                                    [
                                        'school_id' => $school->id,
                                        'name'      => $teacherName,
                                        'password'  => Hash::make('defaultPassword123'),
                                        'role'      => 'teacher',
                                    ]
                                );
                            }

                            $teacher = Teacher::create([
                                'school_id'    => $school->id,
                                'user_id'      => $user?->id,
                                'course_id'    => $courseId,
                                'teacher_name' => $teacherName,
                                'staff_id'     => 'TEMP-' . Str::upper(Str::random(8)),
                            ]);

                            $staffId = !empty($customStaffId)
                                ? $customStaffId
                                : 'STF-' . $school->id . '-' . str_pad((string) $teacher->id, 4, '0', STR_PAD_LEFT);

                            $teacher->update(['staff_id' => $staffId]);
                            $assignedStaffIds[] = $staffId;
                            $createdCount++;
                        });
                    }
                }
            } elseif ($ext === 'pdf') {
                $parser = new Parser();
                $pdf    = $parser->parseFile($file->getRealPath());
                $lines  = explode("\n", $pdf->getText());

                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '') {
                        continue;
                    }

                    $parts = str_contains($line, ',')
                        ? array_map('trim', explode(',', $line))
                        : preg_split('/\s+/', $line);

                    $teacherName = $parts[0] ?? '';
                    $email = $parts[1] ?? null;
                    $courseValue = $parts[2] ?? null;

                    if ($teacherName === '' || strtolower($teacherName) === 'name' || strtolower($teacherName) === 'teacher_name') {
                        continue;
                    }

                    $courseId = null;
                    if (!empty($courseValue)) {
                        $courseId = is_numeric($courseValue)
                            ? Courses::where('school_id', $school->id)->where('id', (int) $courseValue)->value('id')
                            : Courses::where('school_id', $school->id)
                                ->where(function ($q) use ($courseValue) {
                                    $q->where('course_name', $courseValue)->orWhere('name', $courseValue);
                                })
                                ->value('id');
                    }

                    DB::transaction(function () use ($teacherName, $email, $courseId, $school, &$createdCount, &$assignedStaffIds) {
                        $user = null;
                        if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $user = User::firstOrCreate(
                                ['email' => $email],
                                [
                                    'school_id' => $school->id,
                                    'name'      => $teacherName,
                                    'password'  => Hash::make('defaultPassword123'),
                                    'role'      => 'teacher',
                                ]
                            );
                        }

                        $teacher = Teacher::create([
                            'school_id'    => $school->id,
                            'user_id'      => $user?->id,
                            'course_id'    => $courseId,
                            'teacher_name' => $teacherName,
                            'staff_id'     => 'TEMP-' . Str::upper(Str::random(8)),
                        ]);

                        $staffId = 'STF-' . $school->id . '-' . str_pad((string) $teacher->id, 4, '0', STR_PAD_LEFT);
                        $teacher->update(['staff_id' => $staffId]);
                        $assignedStaffIds[] = $staffId;
                        $createdCount++;
                    });
                }
            }
        }

        if ($createdCount === 0) {
            return back()->withInput()->withErrors(['error' => 'No valid teacher rows were found to save.']);
        }

        $staffList = implode(', ', $assignedStaffIds);

        return redirect('/dashboard')
            ->with('success', "{$createdCount} teacher(s) added successfully! Staff ID(s): {$staffList}")
            ->with('generated_staff_id', $staffList);
    }

    public function edit(Teacher $teacher)
    {
        $courses = Course::where('school_id', $teacher->school_id)->get();

        return view('editplace.teachersedit', compact('teacher', 'courses'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'course_id'    => 'nullable|exists:courses,id',
            'teacher_name' => 'required|string|max:255',
            'staff_id'     => 'nullable|string|max:60|unique:teachers,staff_id,' . $teacher->id,
            'image_path'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image_path')) {
            if ($teacher->image_path && Storage::disk('public')->exists($teacher->image_path)) {
                Storage::disk('public')->delete($teacher->image_path);
            }

            $folderPath = "teachers/id_{$teacher->id}/assets";
            $teacher->image_path = $request->file('image_path')->store($folderPath, 'public');
        }

        $teacher->teacher_name = $validated['teacher_name'];
        $teacher->course_id    = $validated['course_id'];

        if (!empty($validated['staff_id'])) {
            $teacher->staff_id = $validated['staff_id'];
        }

        $teacher->save();

        return redirect('/teachers/index');
    }

    public function destroy(Teacher $teacher)
    {
        if ($teacher->image_path && Storage::disk('public')->exists($teacher->image_path)) {
            Storage::disk('public')->delete($teacher->image_path);
        }

        if ($teacher->user_id) {
            User::where('id', $teacher->user_id)->delete();
        }

        $teacher->delete();

        return redirect('/teachers/index');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\CourseRoom;
use App\Models\Courses;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Timetable;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CourseRoomTimetableController extends BaseController
{
    public function index(Request $request)
    {
        $school = Auth::user()->school;
        if (!$school) {
            return redirect()->route('login');
        }

        $selectedCourseId = $request->get('course_id');

        $courses = Courses::with(['rooms.classTeacher'])
            ->where('school_id', $school->id)
            ->orderBy('course_name')
            ->get();

        $roomsQuery = CourseRoom::with(['course', 'classTeacher'])
            ->withCount('students')
            ->where('school_id', $school->id);

        if (!empty($selectedCourseId)) {
            $roomsQuery->where('course_id', $selectedCourseId);
        }

        $rooms = $roomsQuery->orderBy('room_name')->get();
        $teachers = Teacher::where('school_id', $school->id)->orderBy('teacher_name')->get();

        return view('academics.courses_rooms', compact(
            'school',
            'courses',
            'rooms',
            'teachers',
            'selectedCourseId'
        ));
    }

    public function storeCourseWithRooms(Request $request)
    {
        $school = Auth::user()->school;
        if (!$school) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'course_name' => 'required|string|max:150',
            'room_count'  => 'nullable|integer|min:1|max:26',
        ]);

        $roomCount = (int) ($validated['room_count'] ?? 2);

        DB::transaction(function () use ($school, $validated, $roomCount) {
            $course = Courses::create([
                'course_name' => trim($validated['course_name']),
                'school_id'   => $school->id,
            ]);

            for ($i = 0; $i < $roomCount; $i++) {
                $letter = chr(65 + $i);
                CourseRoom::create([
                    'school_id'   => $school->id,
                    'course_id'   => $course->id,
                    'room_name'   => trim($validated['course_name']) . ' ' . $letter,
                    'stream_code' => $letter,
                ]);
            }
        });

        return back()->with('success', "Course created with {$roomCount} room(s) automatically generated.");
    }

    public function storeRoom(Request $request)
    {
        $school = Auth::user()->school;
        if (!$school) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'course_id'        => 'required|exists:courses,id',
            'room_name'        => 'required|string|max:120',
            'class_teacher_id' => 'nullable|exists:teachers,id',
        ]);

        $course = Courses::where('id', $validated['course_id'])
            ->where('school_id', $school->id)
            ->firstOrFail();

        $teacherId = null;
        if (!empty($validated['class_teacher_id'])) {
            $teacherId = Teacher::where('id', $validated['class_teacher_id'])
                ->where('school_id', $school->id)
                ->value('id');
        }

        CourseRoom::create([
            'school_id'        => $school->id,
            'course_id'        => $course->id,
            'room_name'        => trim($validated['room_name']),
            'class_teacher_id' => $teacherId,
        ]);

        return back()->with('success', 'Room added to ' . $course->course_name . '.');
    }

    public function assignClassTeacher(Request $request, CourseRoom $room)
    {
        $school = Auth::user()->school;
        if (!$school || $room->school_id !== $school->id) {
            abort(403);
        }

        $validated = $request->validate([
            'class_teacher_id' => 'nullable|exists:teachers,id',
        ]);

        $teacherId = null;
        if (!empty($validated['class_teacher_id'])) {
            $teacherId = Teacher::where('id', $validated['class_teacher_id'])
                ->where('school_id', $school->id)
                ->value('id');
        }

        $room->update(['class_teacher_id' => $teacherId]);

        if ($teacherId) {
            Teacher::where('id', $teacherId)
                ->where('school_id', $school->id)
                ->update([
                    'course_id'      => $room->course_id,
                    'course_room_id' => $room->id,
                ]);
        }

        return back()->with('success', "Class teacher updated for {$room->room_name}.");
    }

    public function destroyRoom(CourseRoom $room)
    {
        $school = Auth::user()->school;
        if (!$school || $room->school_id !== $school->id) {
            abort(403);
        }

        Student::where('course_room_id', $room->id)->update(['course_room_id' => null]);
        Teacher::where('course_room_id', $room->id)->update(['course_room_id' => null]);
        Timetable::where('course_room_id', $room->id)->delete();

        $roomName = $room->room_name;
        $room->delete();

        return back()->with('success', "Deleted room {$roomName}.");
    }

    public function timetableIndex(Request $request)
    {
        $school = Auth::user()->school;
        if (!$school) {
            return redirect()->route('login');
        }

        $rooms = CourseRoom::with('course')
            ->where('school_id', $school->id)
            ->orderBy('room_name')
            ->get();

        $selectedRoomId = $request->get('course_room_id') ?? $rooms->first()?->id;
        $selectedRoom = $rooms->firstWhere('id', (int) $selectedRoomId);

        $courses = Courses::where('school_id', $school->id)
            ->orderBy('course_name')
            ->get();

        $teachers = Teacher::where('school_id', $school->id)
            ->orderBy('teacher_name')
            ->get();

        // Default 2-hour blocks across the day (customizable per slot)
        $periods = [
            ['code' => 'P1', 'start' => '08:00', 'end' => '10:00', 'duration' => 2],
            ['code' => 'P2', 'start' => '10:00', 'end' => '12:00', 'duration' => 2],
            ['code' => 'P3', 'start' => '12:00', 'end' => '14:00', 'duration' => 2],
            ['code' => 'P4', 'start' => '14:00', 'end' => '16:00', 'duration' => 2],
        ];

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

        $existingSlots = Timetable::with(['course', 'courseRoom', 'teacher'])
            ->where('school_id', $school->id)
            ->when($selectedRoomId, fn ($q) => $q->where('course_room_id', $selectedRoomId))
            ->get();

        // Index by [day][start_time_5chars] for easy lookup in the grid
        $slotMap = [];
        foreach ($existingSlots as $slot) {
            $keyTime = substr((string) $slot->start_time, 0, 5);
            $slotMap[$slot->day_of_week][$keyTime] = $slot;
        }

        return view('academics.timetable', compact(
            'school',
            'courses',
            'rooms',
            'teachers',
            'periods',
            'days',
            'selectedRoomId',
            'selectedRoom',
            'existingSlots',
            'slotMap'
        ));
    }

    public function storeTimetable(Request $request)
    {
        $school = Auth::user()->school;
        if (!$school) {
            return redirect()->route('login');
        }

        // Support either single-slot form submission or grid batch submission
        if ($request->has('grid')) {
            return $this->saveGridTimetable($request, $school);
        }

        $validated = $request->validate([
            'course_id'      => 'required|exists:courses,id',
            'course_room_id' => 'nullable|exists:course_rooms,id',
            'teacher_id'     => 'nullable|exists:teachers,id',
            'day_of_week'    => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'start_time'     => 'required|date_format:H:i',
            'duration_hours' => 'nullable|numeric|min:0.5|max:8',
        ]);

        $course = Courses::where('id', $validated['course_id'])
            ->where('school_id', $school->id)
            ->firstOrFail();

        $room = !empty($validated['course_room_id'])
            ? CourseRoom::where('id', $validated['course_room_id'])->where('school_id', $school->id)->first()
            : null;

        $teacherId = $validated['teacher_id'] ?? $room?->class_teacher_id;

        if (empty($teacherId)) {
            return back()->withInput()->withErrors([
                'teacher_id' => 'Please select a teacher who teaches this course (or assign a class teacher to the room).',
            ]);
        }

        $teacher = Teacher::where('id', $teacherId)
            ->where('school_id', $school->id)
            ->first();

        if (!$teacher) {
            return back()->withInput()->withErrors([
                'teacher_id' => 'Selected teacher does not belong to your school.',
            ]);
        }

        // Ensure teacher teaches the selected course (when course_id is set on teacher)
        if (!empty($teacher->course_id) && (int) $teacher->course_id !== (int) $course->id) {
            return back()->withInput()->withErrors([
                'teacher_id' => "{$teacher->teacher_name} does not teach {$course->course_name}.",
            ]);
        }

        $durationHours = (float) ($validated['duration_hours'] ?? 2.0);
        $start = Carbon::createFromFormat('H:i', $validated['start_time']);
        $end = (clone $start)->addMinutes((int) round($durationHours * 60));

        $startStr = $start->format('H:i:s');
        $endStr = $end->format('H:i:s');

        if ($room) {
            $roomConflict = Timetable::where('school_id', $school->id)
                ->where('course_room_id', $room->id)
                ->where('day_of_week', $validated['day_of_week'])
                ->where('start_time', '<', $endStr)
                ->where('end_time', '>', $startStr)
                ->exists();

            if ($roomConflict) {
                return back()->withInput()->withErrors([
                    'start_time' => "{$room->room_name} already has a class during {$start->format('H:i')} - {$end->format('H:i')} on {$validated['day_of_week']}.",
                ]);
            }
        }

        $teacherConflict = Timetable::where('school_id', $school->id)
            ->where('teacher_id', $teacher->id)
            ->where('day_of_week', $validated['day_of_week'])
            ->where('start_time', '<', $endStr)
            ->where('end_time', '>', $startStr)
            ->exists();

        if ($teacherConflict) {
            return back()->withInput()->withErrors([
                'teacher_id' => "{$teacher->teacher_name} is already booked during {$start->format('H:i')} - {$end->format('H:i')} on {$validated['day_of_week']}.",
            ]);
        }

        Timetable::create([
            'school_id'      => $school->id,
            'course_id'      => $course->id,
            'course_room_id' => $room?->id,
            'teacher_id'     => $teacher->id,
            'day_of_week'    => $validated['day_of_week'],
            'start_time'     => $startStr,
            'end_time'       => $endStr,
            'duration_hours' => $durationHours,
            'room'           => $room?->room_name ?? $course->course_name,
        ]);

        return back()->with('success', "Timetable slot added ({$durationHours} hr(s): {$start->format('H:i')} - {$end->format('H:i')}).");
    }

    protected function saveGridTimetable(Request $request, $school)
    {
        $validated = $request->validate([
            'course_room_id' => 'required|exists:course_rooms,id',
            'grid'           => 'required|array',
        ]);

        $room = CourseRoom::where('id', $validated['course_room_id'])
            ->where('school_id', $school->id)
            ->firstOrFail();

        $savedCount = 0;

        DB::transaction(function () use ($request, $school, $room, &$savedCount) {
            foreach ($request->input('grid', []) as $day => $periods) {
                if (!in_array($day, ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], true) || !is_array($periods)) {
                    continue;
                }

                foreach ($periods as $periodKey => $cell) {
                    $courseId = $cell['course_id'] ?? null;
                    $teacherId = $cell['teacher_id'] ?? null;
                    $startTime = $cell['start_time'] ?? null;
                    $duration = (float) ($cell['duration_hours'] ?? 2.0);

                    if (empty($courseId) || empty($startTime)) {
                        continue;
                    }

                    $course = Courses::where('id', $courseId)->where('school_id', $school->id)->first();
                    if (!$course) {
                        continue;
                    }

                    $resolvedTeacherId = $teacherId ?: $room->class_teacher_id;
                    if (empty($resolvedTeacherId)) {
                        continue;
                    }

                    $teacher = Teacher::where('id', $resolvedTeacherId)->where('school_id', $school->id)->first();
                    if (!$teacher) {
                        continue;
                    }

                    // Enforce course-teacher match when teacher has an assigned course
                    if (!empty($teacher->course_id) && (int) $teacher->course_id !== (int) $course->id) {
                        continue;
                    }

                    $start = Carbon::createFromFormat('H:i', substr((string) $startTime, 0, 5));
                    $end = (clone $start)->addMinutes((int) round(max(0.5, $duration) * 60));

                    Timetable::updateOrCreate(
                        [
                            'school_id'      => $school->id,
                            'course_room_id' => $room->id,
                            'day_of_week'    => $day,
                            'start_time'     => $start->format('H:i:s'),
                        ],
                        [
                            'course_id'      => $course->id,
                            'teacher_id'     => $teacher->id,
                            'end_time'       => $end->format('H:i:s'),
                            'duration_hours' => $duration,
                            'room'           => $room->room_name,
                        ]
                    );

                    $savedCount++;
                }
            }
        });

        return redirect()->route('timetable.index', ['course_room_id' => $room->id])
            ->with('success', "Timetable saved for {$room->room_name} ({$savedCount} slot(s) updated).");
    }

    public function destroyTimetable(Timetable $timetable)
    {
        $school = Auth::user()->school;
        if (!$school || $timetable->school_id !== $school->id) {
            abort(403);
        }

        $timetable->delete();

        return back()->with('success', 'Timetable slot removed.');
    }
}
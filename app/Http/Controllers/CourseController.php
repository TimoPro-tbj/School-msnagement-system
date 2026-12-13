<?php

namespace App\Http\Controllers;

use App\Models\CourseRoom;
use App\Models\Courses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Smalot\PdfParser\Parser;

class CourseController extends Controller
{
    public function index()
    {
        $school = Auth::user()->school;

        if (!$school) {
            return redirect('login');
        }

        $course = Courses::where('school_id', $school->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('show.courseshow', compact('course', 'school'));
    }

    public function create()
    {
        return view('create.courses');
    }

    public function store(Request $request)
    {
        $school = Auth::user()->school;

        if (!$school) {
            return redirect('login');
        }

        if ($request->hasFile('bulk_file')) {
            $request->validate([
                'bulk_file' => 'required|file|mimes:csv,xlsx,xls,pdf|max:5120',
            ]);

            $file = $request->file('bulk_file');
            $ext = strtolower($file->getClientOriginalExtension());

            if (in_array($ext, ['csv', 'xlsx', 'xls'])) {
                $rows = Excel::toArray([], $file)[0];
                foreach ($rows as $row) {
                    $courseName = $row['course_name'] ?? $row[0] ?? null;

                    if ($courseName && strtolower(trim((string) $courseName)) !== 'course_name') {
                        $course = Courses::create([
                            'course_name' => trim((string) $courseName),
                            'school_id'   => $school->id,
                        ]);

                        $this->createDefaultRoomsForCourse($course, (int) $school->id);
                    }
                }
            }

            if ($ext === 'pdf') {
                $parser = new Parser();
                $pdf = $parser->parseFile($file->getRealPath());
                $lines = explode("\n", $pdf->getText());

                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '') continue;

                    if (strpos($line, ',') !== false) {
                        $parts = explode(',', $line);
                        $courseName = $parts[0] ?? null;
                    } else {
                        $parts = preg_split('/\s+/', $line);
                        $courseName = $parts[0] ?? null;
                    }

                    if ($courseName) {
                        $course = Courses::create([
                            'course_name' => trim((string) $courseName),
                            'school_id'   => $school->id,
                        ]);

                        $this->createDefaultRoomsForCourse($course, (int) $school->id);
                    }
                }
            }

            return redirect('/dashboard')->with('success', 'Bulk courses and default rooms created successfully!');
        }

        $validated = $request->validate([
            'course_name' => 'required|string|max:255',
        ]);

        $course = Courses::create([
            'course_name' => trim($validated['course_name']),
            'school_id'   => $school->id,
        ]);

        $this->createDefaultRoomsForCourse($course, (int) $school->id);

        return redirect('/dashboard')->with('success', 'Course created with 2 default rooms.');
    }

    public function edit(Courses $course)
    {
        return view('editplace.edit', compact('course'));
    }

    public function update(Request $request, Courses $course)
    {
        $validated = $request->validate([
            'course_name' => 'required|string|max:255',
        ]);

        $course->update($validated);

        return redirect('/courses/index')->with('success', 'Course updated successfully.');
    }

    public function destroy(Courses $course)
    {
        $course->delete();

        return redirect('/courses/index')->with('success', 'Course deleted successfully.');
    }

    protected function createDefaultRoomsForCourse(Courses $course, int $schoolId): void
    {
        $courseName = trim($course->course_name);
        $prefix = strtoupper(Str::slug($courseName, '')) ?: 'ROOM';
        $prefix = substr($prefix, 0, 8);

        $defaultRooms = [
            [
                'room_name'   => "{$courseName} A",
                'stream_code' => "{$prefix}-A",
            ],
            [
                'room_name'   => "{$courseName} B",
                'stream_code' => "{$prefix}-B",
            ],
        ];

        foreach ($defaultRooms as $room) {
            CourseRoom::firstOrCreate(
                [
                    'school_id' => $schoolId,
                    'course_id' => $course->id,
                    'room_name' => $room['room_name'],
                ],
                [
                    'stream_code'      => $room['stream_code'],
                    'class_teacher_id' => null,
                ]
            );
        }
    }
}
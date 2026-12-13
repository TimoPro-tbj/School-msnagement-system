<?php

namespace App\Http\Controllers;

use App\Models\AcademicTerm;
use App\Models\CourseRoom;
use App\Models\Courses;
use App\Models\ExamResult;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\StudentIdCard;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Smalot\PdfParser\Parser;

class StudentController extends BaseController
{
    public function create()
    {
        $school = Auth::user()->school;
        $courses = Courses::where('school_id', $school->id)->get();
        $courseRooms = CourseRoom::where('school_id', $school->id)
            ->orderBy('room_name')
            ->get();

        return view('create.students', compact('courses', 'courseRooms'));
    }

    public function card(Student $student)
    {
        $school = Auth::user()->school;

        if ($student->school_id !== $school->id) {
            abort(403);
        }

        $student->load(['course', 'courseRoom']);

        $idCard = StudentIdCard::firstOrCreate(
            [
                'school_id' => $school->id,
                'student_id' => $student->id,
            ],
            [
                'course_id' => $student->course_id,
                'card_number' => $this->generateCardNumber($school->id, $student->id),
                'class_name' => $student->courseRoom?->room_name
                    ?? $student->course?->course_name
                    ?? $student->course?->name
                    ?? $student->term
                    ?? 'General',
                'status' => 'active',
                'issued_at' => now()->toDateString(),
            ]
        );

        return view('students.id-card', compact('school', 'student', 'idCard'));
    }

    public function reportCard(Student $student)
    {
        $school = Auth::user()->school;

        if ($student->school_id !== $school->id) {
            abort(403);
        }

        $examResults = ExamResult::where('school_id', $school->id)
            ->where('student_id', $student->id)
            ->get();

        $pdf = Pdf::loadView('pdf.report-card', compact('student', 'examResults'));

        return $pdf->download('report_card_' . str_replace(' ', '_', $student->name) . '.pdf');
    }

    public function store(Request $request)
    {
        $school = Auth::user()->school;

        $activeTerm = AcademicTerm::where('school_id', $school->id)
            ->where('is_active', true)
            ->first();

        $termLabel = $activeTerm ? ($activeTerm->name . ' ' . $activeTerm->year) : null;

        if ($request->hasFile('bulk_file')) {
            $request->validate([
                'bulk_file' => 'required|file|mimes:csv,xlsx,xls,pdf|max:5120',
            ]);

            $file = $request->file('bulk_file');
            $ext = strtolower($file->getClientOriginalExtension());

            if (in_array($ext, ['csv', 'xlsx', 'xls'])) {
                $rows = Excel::toArray([], $file)[0];
                foreach ($rows as $index => $row) {
                    if ($index === 0) {
                        continue;
                    }

                    $courseName = $row['course'] ?? $row[1] ?? null;
                    $roomName = $row['room'] ?? $row[2] ?? null;
                    $course = null;
                    $roomId = null;

                    if ($courseName) {
                        $course = Courses::firstOrCreate(
                            ['school_id' => $school->id, 'course_name' => trim((string) $courseName)]
                        );

                        $roomId = $this->resolveRoomForCourse((int) $school->id, (int) $course->id, $roomName);
                    }

                    $student = Student::create([
                        'name' => $row['name'] ?? $row[0] ?? null,
                        'course_id' => $course?->id,
                        'course_room_id' => $roomId,
                        'school_id' => $school->id,
                        'image_path' => null,
                        'admission_term' => $termLabel,
                        'term' => $termLabel,
                    ]);

                    if ($student) {
                        $room = $roomId ? CourseRoom::find($roomId) : null;

                        StudentIdCard::firstOrCreate(
                            [
                                'school_id' => $school->id,
                                'student_id' => $student->id,
                            ],
                            [
                                'course_id' => $course?->id,
                                'card_number' => $this->generateCardNumber($school->id, $student->id),
                                'class_name' => $room?->room_name ?? ($courseName ? trim((string) $courseName) : ($termLabel ?? 'General')),
                                'status' => 'active',
                                'issued_at' => now()->toDateString(),
                            ]
                        );
                    }
                }
            }

            if ($ext === 'pdf') {
                $parser = new Parser();
                $pdf = $parser->parseFile($file->getRealPath());
                $lines = explode("\n", $pdf->getText());

                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '') {
                        continue;
                    }

                    if (strpos($line, ',') !== false) {
                        $parts = explode(',', $line);
                        $studentName = $parts[0] ?? null;
                        $courseName = $parts[1] ?? null;
                        $roomName = $parts[2] ?? null;
                    } else {
                        $parts = preg_split('/\s+/', $line);
                        $studentName = ($parts[0] ?? '') . ' ' . ($parts[1] ?? '');
                        $courseName = $parts[2] ?? 'General';
                        $roomName = $parts[3] ?? null;
                    }

                    $course = null;
                    $roomId = null;
                    if ($courseName) {
                        $course = Courses::firstOrCreate(
                            ['school_id' => $school->id, 'course_name' => trim((string) $courseName)]
                        );

                        $roomId = $this->resolveRoomForCourse((int) $school->id, (int) $course->id, $roomName);
                    }

                    $student = Student::create([
                        'name' => trim((string) $studentName),
                        'course_id' => $course?->id,
                        'course_room_id' => $roomId,
                        'school_id' => $school->id,
                        'image_path' => null,
                        'admission_term' => $termLabel,
                        'term' => $termLabel,
                    ]);

                    $room = $roomId ? CourseRoom::find($roomId) : null;

                    StudentIdCard::firstOrCreate(
                        [
                            'school_id' => $school->id,
                            'student_id' => $student->id,
                        ],
                        [
                            'course_id' => $course?->id,
                            'card_number' => $this->generateCardNumber($school->id, $student->id),
                            'class_name' => $room?->room_name ?? trim((string) ($courseName ?: ($termLabel ?? 'General'))),
                            'status' => 'active',
                            'issued_at' => now()->toDateString(),
                        ]
                    );
                }
            }

            return redirect('/dashboard')->with('success', 'Bulk students, course rooms, and ID cards generated successfully!');
        }

        $validated = $request->validate([
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')->where(fn ($query) => $query->where('school_id', $school->id)),
            ],
            'course_room_id' => [
                'required',
                Rule::exists('course_rooms', 'id')
                    ->where(fn ($query) => $query
                        ->where('school_id', $school->id)
                        ->where('course_id', $request->input('course_id'))),
            ],
            'name' => 'required|string|max:255',
            'guardian_name' => 'required|string|max:255',
            'guardian_phone' => 'required|string|max:50',
            'guardian_email' => 'nullable|email|max:255',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $student = Student::create([
            'course_id' => $validated['course_id'],
            'course_room_id' => $validated['course_room_id'],
            'name' => $validated['name'],
            'school_id' => $school->id,
            'image_path' => null,
            'admission_term' => $termLabel,
            'term' => $termLabel,
        ]);

        $guardian = Guardian::firstOrCreate(
            [
                'school_id' => $school->id,
                'phone' => $validated['guardian_phone'],
            ],
            [
                'user_id' => Auth::id(),
                'guardian_name' => $validated['guardian_name'],
                'relationship' => 'Parent',
            ]
        );

        $student->guardians()->syncWithoutDetaching([$guardian->id]);

        if ($request->hasFile('image_path')) {
            $folderPath = "students/id_{$student->id}/assets";
            $imagePath = $request->file('image_path')->store($folderPath, 'public');
            $student->update(['image_path' => $imagePath]);
        }

        $course = Courses::find($validated['course_id']);
        $room = CourseRoom::find($validated['course_room_id']);

        $idCard = StudentIdCard::firstOrCreate(
            [
                'school_id' => $school->id,
                'student_id' => $student->id,
            ],
            [
                'course_id' => $validated['course_id'],
                'card_number' => $this->generateCardNumber($school->id, $student->id),
                'class_name' => $room?->room_name
                    ?? $course?->course_name
                    ?? $course?->name
                    ?? ($termLabel ?? 'General'),
                'status' => 'active',
                'issued_at' => now()->toDateString(),
            ]
        );

        session()->flash('popup_student_card', [
            'id' => $student->id,
            'name' => $student->name,
            'course' => $course?->course_name ?? $course?->name ?? ($termLabel ?? 'General'),
            'room' => $room?->room_name ?? 'Unassigned',
            'term' => $student->term ?? $student->admission_term ?? 'Current',
            'photo' => $student->image_path ? asset('storage/' . $student->image_path) : '',
            'card_number' => $idCard->card_number,
            'status' => strtoupper($idCard->status ?? 'ACTIVE'),
            'issued_at' => optional($idCard->issued_at)->format('M d, Y') ?? now()->format('M d, Y'),
        ]);

        return redirect('/dashboard')->with('success', 'Student registered, assigned to room, and ID card generated!');
    }

    private function resolveRoomForCourse(int $schoolId, int $courseId, mixed $preferredRoomName = null): ?int
    {
        if (is_string($preferredRoomName) && trim($preferredRoomName) !== '') {
            $matched = CourseRoom::where('school_id', $schoolId)
                ->where('course_id', $courseId)
                ->whereRaw('LOWER(room_name) = ?', [strtolower(trim($preferredRoomName))])
                ->first();

            if ($matched) {
                return (int) $matched->id;
            }
        }

        $defaultRoom = CourseRoom::where('school_id', $schoolId)
            ->where('course_id', $courseId)
            ->orderBy('id')
            ->first();

        return $defaultRoom ? (int) $defaultRoom->id : null;
    }

    private function generateCardNumber(int $schoolId, int $studentId): string
    {
        do {
            $candidate = 'SCH' . $schoolId . '-STU' . str_pad((string) $studentId, 4, '0', STR_PAD_LEFT) . '-' . strtoupper(Str::random(3));
        } while (StudentIdCard::where('school_id', $schoolId)->where('card_number', $candidate)->exists());

        return $candidate;
    }

    public function edit(Student $student)
    {
        $school = Auth::user()->school;

        if ($student->school_id !== $school->id) {
            abort(403);
        }

        $terms = AcademicTerm::where('school_id', $school->id)->get();
        $courseRooms = CourseRoom::where('school_id', $school->id)
            ->where('course_id', $student->course_id)
            ->orderBy('room_name')
            ->get();

        return view('editplace.studentsedit', compact('student', 'terms', 'courseRooms'));
    }

    public function viewReportCard(Student $student)
    {
        $school = Auth::user()->school;

        if ($student->school_id !== $school->id) {
            abort(403);
        }

        $examResults = ExamResult::where('school_id', $school->id)
            ->where('student_id', $student->id)
            ->get();

        return view('reportcardpreview', compact('student', 'examResults'));
    }

    public function update(Request $request, Student $student)
    {
        $school = Auth::user()->school;

        if ($student->school_id !== $school->id) {
            abort(403);
        }

        $validated = $request->validate([
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')->where(fn ($query) => $query->where('school_id', $school->id)),
            ],
            'course_room_id' => [
                'nullable',
                Rule::exists('course_rooms', 'id')
                    ->where(fn ($query) => $query
                        ->where('school_id', $school->id)
                        ->where('course_id', $request->input('course_id'))),
            ],
            'name' => 'required|string|max:255',
            'term' => 'required|string|max:255',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image_path')) {
            if ($student->image_path && Storage::disk('public')->exists($student->image_path)) {
                Storage::disk('public')->delete($student->image_path);
            }
            $folderPath = "students/id_{$student->id}/assets";
            $imagePath = $request->file('image_path')->store($folderPath, 'public');
            $student->image_path = $imagePath;
        }

        $resolvedRoomId = $validated['course_room_id']
            ?? $this->resolveRoomForCourse((int) $school->id, (int) $validated['course_id']);

        $student->name = $validated['name'];
        $student->course_id = $validated['course_id'];
        $student->course_room_id = $resolvedRoomId;
        $student->term = $validated['term'];
        $student->save();

        StudentIdCard::where('school_id', $student->school_id)
            ->where('student_id', $student->id)
            ->update(['course_id' => $student->course_id]);

        return redirect('/students/show')->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        if ($student->image_path && Storage::disk('public')->exists($student->image_path)) {
            Storage::disk('public')->delete($student->image_path);
        }
        $student->delete();

        return redirect('/students/show')->with('success', 'Student deleted successfully!');
    }
}
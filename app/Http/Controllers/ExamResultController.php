<?php

namespace App\Http\Controllers;

use App\Models\ExamResult;
use App\Models\Courses;
use App\Models\Student;
use App\Models\AcademicTerm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamResultController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $school = $user->school;

        $query = ExamResult::where('school_id', $school->id)
            ->with(['student', 'course', 'academicTerm'])
            ->latest();

        if ($user->role === 'student') {
            $studentRecord = Student::where('user_id', $user->id)->first();
            $query->where('student_id', $studentRecord?->id);
        }

        $results = $query->get();
        $students = Student::where('school_id', $school->id)->get();
        $courses = Courses::where('school_id', $school->id)->get();

        return view('examresults', compact('results', 'school', 'students', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'exam_name' => 'required|string|max:255',
            'score' => 'required|numeric|min:0|lte:max_score',
            'max_score' => 'required|numeric|min:1',
        ]);

        $school = Auth::user()->school;

        $activeTerm = AcademicTerm::where('school_id', $school->id)
            ->where('is_active', true)
            ->first();

        $percentage = ($validated['score'] / $validated['max_score']) * 100;
        $gradeLetter = match (true) {
            $percentage >= 80 => 'A',
            $percentage >= 70 => 'B',
            $percentage >= 60 => 'C',
            $percentage >= 50 => 'D',
            default => 'F',
        };

        ExamResult::create([
            'school_id' => $school->id,
            'student_id' => $validated['student_id'],
            'course_id' => $validated['course_id'],
            'academic_term_id' => $activeTerm?->id,
            'term' => $activeTerm ? ($activeTerm->name . ' ' . $activeTerm->year) : 'N/A',
            'exam_name' => $validated['exam_name'],
            'score' => $validated['score'],
            'max_score' => $validated['max_score'],
            'grade_letter' => $gradeLetter,
        ]);

        return back()->with('success', 'Exam result saved and linked to the active term successfully.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();
        $rows = array_map('str_getcsv', file($path));
        
        array_shift($rows);
        $school = Auth::user()->school;

        $activeTerm = AcademicTerm::where('school_id', $school->id)
            ->where('is_active', true)
            ->first();

        $successCount = 0;

        foreach ($rows as $row) {
            if (count($row) < 5) continue;

            [$student_id, $course_id, $exam_name, $score, $max_score] = $row;

            $studentExists = Student::where('id', trim($student_id))->where('school_id', $school->id)->exists();
            $courseExists = Courses::where('id', trim($course_id))->where('school_id', $school->id)->exists();

            if (!$studentExists || !$courseExists) {
                continue; 
            }

            $scoreVal = floatval($score);
            $maxScoreVal = floatval($max_score);
            $percentage = ($scoreVal / $maxScoreVal) * 100;

            $gradeLetter = match (true) {
                $percentage >= 80 => 'A',
                $percentage >= 70 => 'B',
                $percentage >= 60 => 'C',
                $percentage >= 50 => 'D',
                default => 'F',
            };

            ExamResult::create([
                'school_id' => $school->id,
                'student_id' => trim($student_id),
                'course_id' => trim($course_id),
                'academic_term_id' => $activeTerm?->id,
                'term' => $activeTerm ? ($activeTerm->name . ' ' . $activeTerm->year) : 'N/A',
                'exam_name' => trim($exam_name),
                'score' => $scoreVal,
                'max_score' => $maxScoreVal,
                'grade_letter' => $gradeLetter,
            ]);

            $successCount++;
        }

        return back()->with('success', "Successfully imported {$successCount} exam results linked to the active term.");
    }
}
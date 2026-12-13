<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeaherShowController extends Controller
{
    public function index()
    {
        $school = Auth::user()->school;
        if (!$school) {
            return redirect('login');
        }

        $teacher = Teacher::with(['user', 'course'])
            ->where('school_id', $school->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $courses = Courses::where('school_id', $school->id)->get();

        return view('show.teachershow', compact('teacher', 'school', 'courses'));
    }

    public function create()
    {
    }

    public function store(Request $request)
    {
    }

    public function show(string $id)
    {
    }

    public function edit(Teacher $teacher)
    {
        return view('editplace.edit', compact('teacher'), [
            'teachers' => $teacher,
        ]);
    }

    public function update(Request $request, string $id)
    {
    }

    public function destroy(string $id)
    {
    }
}
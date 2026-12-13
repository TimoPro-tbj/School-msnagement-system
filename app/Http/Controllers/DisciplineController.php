<?php

namespace App\Http\Controllers;

use App\Models\Discipline;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisciplineController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $school =$user->school;
        $schoolId = $school?->id ?? $user->school_id;

        $students = Student::where('school_id',$schoolId)
            ->orderBy('name')
            ->get();

        $query = Discipline::with(['student', 'reporter'])
            ->where('school_id', $schoolId);

        if ($request->filled('status')) {
            $query->where('status',$request->string('status'));
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', (int)$request->input('student_id'));
        }

        $cases =$query->latest('incident_date')->latest('id')->paginate(10)->withQueryString();

        $stats = [
            'total'     => Discipline::where('school_id', $schoolId)->count(),
            'open'      => Discipline::where('school_id', $schoolId)->where('status', 'open')->count(),
            'resolved'  => Discipline::where('school_id', $schoolId)->where('status', 'resolved')->count(),
            'escalated' => Discipline::where('school_id', $schoolId)->where('status', 'escalated')->count(),
        ];

        return view('admin.discipline', compact('school', 'students', 'cases', 'stats'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();$schoolId = $user->school?->id ?? $user->school_id;

        $validated =$request->validate([
            'student_id'    => ['required', 'integer', 'exists:students,id'],
            'incident_type' => ['required', 'string', 'max:120'],
            'incident_date' => ['required', 'date'],
            'description'   => ['required', 'string', 'max:2000'],
            'action_taken'  => ['nullable', 'string', 'max:255'],
            'status'        => ['required', 'in:open,resolved,escalated'],
        ]);

        $student = Student::where('id',$validated['student_id'])
            ->where('school_id', $schoolId)
            ->first();

        if (!$student) {
            return back()->withInput()->withErrors([
                'student_id' => 'Selected student does not belong to your school.',
            ]);
        }

        Discipline::create([
            'school_id'     => $schoolId,
            'student_id'    => $student->id,
            'reported_by'   => $user->id,
            'incident_type' => trim($validated['incident_type']),
            'description'   => trim($validated['description']),
            'action_taken'  => isset($validated['action_taken']) ? trim($validated['action_taken']) : null,
            'status'        => $validated['status'],
            'incident_date' => $validated['incident_date'],
        ]);

        return redirect()->route('discipline.index')->with('success', 'Discipline case logged.');
    }

    public function update(Request $request, Discipline$discipline)
    {
        $user = Auth::user();$schoolId = $user->school?->id ?? $user->school_id;

        if ((int) $discipline->school_id !== (int)$schoolId) {
            abort(403);
        }

        $validated =$request->validate([
            'status'       => ['required', 'in:open,resolved,escalated'],
            'action_taken' => ['nullable', 'string', 'max:255'],
        ]);

        $discipline->update([
            'status'       => $validated['status'],
            'action_taken' => $validated['action_taken'] !== null ? trim($validated['action_taken']) :$discipline->action_taken,
        ]);

        return redirect()->route('discipline.index')->with('success', 'Discipline case updated.');
    }

    public function destroy(Discipline $discipline)
    {
        $user = Auth::user();$schoolId = $user->school?->id ?? $user->school_id;

        if ((int) $discipline->school_id !== (int)$schoolId) {
            abort(403);
        }

        $discipline->delete();

        return redirect()->route('discipline.index')->with('success', 'Discipline case removed.');
    }
}
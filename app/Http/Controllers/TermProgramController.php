<?php

namespace App\Http\Controllers;

use App\Models\AcademicTerm;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Throwable;

class TermProgramController extends BaseController
{
    public function index()
    {
        $school = Auth::user()?->school;

        if (!$school) {
            return view('structure', [
                'school' => null,
                'terms' => collect(),
                'programs' => collect(),
            ])->withErrors(['school' => 'No school is linked to your logged-in user account.']);
        }

        try {
            AcademicTerm::syncExpiredTermsForSchool((int) $school->id);

            $terms = AcademicTerm::where('school_id', $school->id)
                ->orderByDesc('is_active')
                ->orderByDesc('year')
                ->orderByDesc('id')
                ->get();

            $programs = Program::where('school_id', $school->id)
                ->orderBy('program_name')
                ->get();
        } catch (Throwable $e) {
            return view('structure', [
                'school' => $school,
                'terms' => collect(),
                'programs' => collect(),
            ])->withErrors(['db' => 'Could not load academic structure: ' . $e->getMessage()]);
        }

        return view('structure', compact('school', 'terms', 'programs'));
    }

    public function storeTerm(Request $request)
    {
        $school = Auth::user()?->school;
        if (!$school) {
            return back()->withInput()->withErrors(['term' => 'No school is linked to your account.']);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'year' => 'required|string|max:20',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after_or_equal:starts_at',
            'is_active' => 'nullable',
        ]);

        try {
            AcademicTerm::syncExpiredTermsForSchool((int) $school->id);

            $shouldActivate = $request->boolean('is_active', false);
            $isAlreadyExpired = now()->toDateString() > $validated['ends_at'];

            if ($shouldActivate && !$isAlreadyExpired) {
                AcademicTerm::where('school_id', $school->id)->update(['is_active' => false]);
            }

            AcademicTerm::create([
                'school_id' => $school->id,
                'name' => trim($validated['name']),
                'year' => trim($validated['year']),
                'starts_at' => $validated['starts_at'],
                'ends_at' => $validated['ends_at'],
                'is_active' => $isAlreadyExpired ? false : $shouldActivate,
            ]);

            $message = $isAlreadyExpired
                ? 'Term created, but marked expired because its end date is in the past.'
                : 'Academic term created successfully!';

            return back()->with('success', $message);
        } catch (Throwable $e) {
            return back()->withInput()->withErrors([
                'term' => 'Failed to create term: ' . $e->getMessage(),
            ]);
        }
    }

    public function activateTerm(AcademicTerm $term)
    {
        $school = Auth::user()?->school;
        if (!$school || (int) $term->school_id !== (int) $school->id) {
            abort(403);
        }

        try {
            AcademicTerm::syncExpiredTermsForSchool((int) $school->id);

            if ($term->isExpired()) {
                return back()->withErrors([
                    'term' => 'This term has expired and cannot be activated. Create or extend a term with a valid end date.',
                ]);
            }

            AcademicTerm::where('school_id', $school->id)->update(['is_active' => false]);
            $term->update(['is_active' => true]);

            return back()->with('success', "{$term->name} ({$term->year}) is now the active term.");
        } catch (Throwable $e) {
            return back()->withErrors([
                'term' => 'Failed to activate term: ' . $e->getMessage(),
            ]);
        }
    }

    public function storeProgram(Request $request)
    {
        $school = Auth::user()?->school;
        if (!$school) {
            return back()->withInput()->withErrors(['program' => 'No school is linked to your account.']);
        }

        if (!AcademicTerm::where('school_id', $school->id)->exists()) {
            return back()->withInput()->withErrors([
                'program' => 'Create an academic term first before adding programs.',
            ]);
        }

        $validated = $request->validate([
            'program_name' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
        ]);

        try {
            Program::create([
                'school_id' => $school->id,
                'program_name' => trim($validated['program_name']),
                'description' => $validated['description'] ?? null,
            ]);

            return back()->with('success', 'Program created successfully!');
        } catch (Throwable $e) {
            return back()->withInput()->withErrors([
                'program' => 'Failed to create program: ' . $e->getMessage(),
            ]);
        }
    }
}
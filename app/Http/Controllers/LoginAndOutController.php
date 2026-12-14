<?php

namespace App\Http\Controllers;

use App\Models\Guardian;
use App\Models\Schools;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LoginAndOutController extends Controller
{
    public function create()
    {
        return view('login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'school_code' => 'required|string',
        ]);

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ])) {
            $request->session()->regenerate();

            $school = Schools::where('school_code', trim($credentials['school_code']))->first();

            if (!$school) {
                Auth::logout();
                return back()->withInput()->withErrors(['school_code' => 'School code not found.']);
            }

            if ((int) Auth::user()->school_id !== (int) $school->id) {
                Auth::logout();
                return back()->withInput()->withErrors(['school_code' => 'School code does not match your account.']);
            }

            return $this->authenticated($request, Auth::user());
        }

        return back()->withInput()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function teacherLogin(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|string|max:80',
            'school_code' => 'required|string|max:80',
        ]);

        $school = Schools::where('school_code', trim($validated['school_code']))->first();

        if (!$school) {
            return back()->withInput()->withErrors([
                'school_code' => 'School code not found.',
            ]);
        }

        $teacher = Teacher::with('user')
            ->where('school_id', $school->id)
            ->whereRaw('LOWER(staff_id) = ?', [strtolower(trim($validated['staff_id']))])
            ->first();

        if (!$teacher || !$teacher->user) {
            return back()->withInput()->withErrors([
                'staff_id' => 'Staff ID does not match any teacher in this school.',
            ]);
        }

        Auth::login($teacher->user);
        $request->session()->regenerate();

        if ($teacher->user->must_change_password) {
            return redirect()->route('password.change');
        }

        return redirect('/teacher-dashboard');
    }

    public function guardianLogin(Request $request)
    {
        $validated = $request->validateWithBag('guardian', [
            'email' => ['required', 'email', 'max:255'],
            'school_code' => ['required', 'string', 'max:80'],
            'card_number' => ['required', 'string', 'max:100'],
        ], [
            'email.required' => 'Please enter your guardian email address.',
            'email.email' => 'Please enter a valid email address.',
            'school_code.required' => 'Please enter the school code.',
            'card_number.required' => 'Please enter the student card number.',
        ]);

        $codeInput = trim($validated['school_code']);
        $school = Schools::whereRaw('LOWER(school_code) = ?', [strtolower($codeInput)])
            ->when(ctype_digit($codeInput), fn ($q) => $q->orWhere('id', (int) $codeInput))
            ->first();

        if (!$school) {
            return back()->withInput()->withErrors([
                'school_code' => 'School code not found.',
            ], 'guardian');
        }

        $emailLower = strtolower(trim($validated['email']));
        $cardNumber = strtoupper(trim($validated['card_number']));

        $guardian = Guardian::with(['user', 'students'])
            ->where('school_id', $school->id)
            ->where(function ($q) use ($emailLower, $school) {
                $q->whereHas('user', function ($u) use ($emailLower, $school) {
                    $u->whereRaw('LOWER(email) = ?', [$emailLower])
                        ->where('school_id', $school->id);
                });

                if (Schema::hasColumn('guardians', 'email')) {
                    $q->orWhereRaw('LOWER(email) = ?', [$emailLower]);
                }
            })
            ->first();

        if (!$guardian) {
            return back()->withInput()->withErrors([
                'email' => 'No guardian found with that email in this school.',
            ], 'guardian');
        }

        $linkedStudentIds = $guardian->students
            ->where('school_id', $school->id)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values();

        if ($linkedStudentIds->isEmpty()) {
            return back()->withInput()->withErrors([
                'card_number' => 'No student is linked to this guardian in this school.',
            ], 'guardian');
        }

        $matchedStudentId = null;

        if (Schema::hasTable('student_id_cards') && Schema::hasColumn('student_id_cards', 'card_number')) {
            $cardRow = DB::table('student_id_cards')
                ->where('school_id', $school->id)
                ->whereIn('student_id', $linkedStudentIds)
                ->whereRaw('UPPER(card_number) = ?', [$cardNumber])
                ->first();

            if ($cardRow) {
                $matchedStudentId = (int) $cardRow->student_id;
            }
        }

        if (!$matchedStudentId && Schema::hasColumn('students', 'card_number')) {
            $studentRow = Student::where('school_id', $school->id)
                ->whereIn('id', $linkedStudentIds)
                ->whereRaw('UPPER(card_number) = ?', [$cardNumber])
                ->first();

            if ($studentRow) {
                $matchedStudentId = (int) $studentRow->id;
            }
        }

        if (!$matchedStudentId) {
            return back()->withInput()->withErrors([
                'card_number' => 'Card number does not match any student linked to this guardian.',
            ], 'guardian');
        }

        $user = $guardian->user ?? User::where('school_id', $school->id)
            ->whereRaw('LOWER(email) = ?', [$emailLower])
            ->first();

        if (!$user) {
            return back()->withInput()->withErrors([
                'email' => 'No login account is linked to this guardian.',
            ], 'guardian');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('guardian.dashboard', ['student_id' => $matchedStudentId]);
    }

    protected function authenticated(Request $request, $user)
    {
        if ($user->must_change_password) {
            return redirect()->route('password.change');
        }

        if (($user->role ?? null) === 'teacher') {
            return redirect('/teacher-dashboard');
        }

        if (in_array(strtolower((string) ($user->role ?? '')), ['parent', 'guardian'], true)) {
            return redirect()->intended('/guardian-dashboard');
        }

        return redirect()->intended('/dashboard');
    }

    public function destroy()
    {
        Auth::logout();
        return redirect('/register');
    }
}
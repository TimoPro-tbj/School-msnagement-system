<?php

namespace App\Http\Controllers;

use App\Models\Schools;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SchoolsRegisterController extends Controller
{
    public function create()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'admin',
            'school_id' => null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('register-school')
            ->with('info', 'Account created! Now register your school.');
    }

    public function showSchoolForm()
    {
        return view('register-school');
    }

    public function storeSchool(Request $request)
    {
        $request->validate([
            'school_name' => 'required|string|max:255',
            'school_code' => 'required|string|max:100|unique:schools,school_code',
            'badge_path' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
        ]);

        $school = Schools::create([
            'school_name' => $request->school_name,
            'school_code' => $request->school_code,
            'badge_path' => null,
        ]);

        if ($request->hasFile('badge_path')) {
            $folderPath = "schools/id_{$school->id}/assets";
            $badgePath = $request->file('badge_path')->store($folderPath, 'public');

            $school->update([
                'badge_path' => $badgePath,
            ]);
        }

        $user = Auth::user();
        $user->school_id = $school->id;
        $user->save();

        return redirect()->route('school.settings')
            ->with('success', 'School registered! Now add your school vision, motto, and anthem.');
    }

    public function show(Schools $schools)
    {
    }

    public function edit(Schools $schools)
    {
    }

    public function update(Request $request, Schools $schools)
    {
    }

    public function destroy(Schools $schools)
    {
    }
}
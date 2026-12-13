<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school) {
            return redirect()->route('login');
        }

        return view('settings', compact('user', 'school'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'school_name' => 'nullable|string|max:255',
            'address'     => 'nullable|string|max:500',
            'phone'       => 'nullable|string|max:50',
            'email'       => 'nullable|email|max:255',
            'vision'      => 'nullable|string|max:1000',
            'motto'       => 'nullable|string|max:1000',
            'anthem'      => 'nullable|string|max:5000',
            'badge_path'  => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('badge_path')) {
            if ($school->badge_path && Storage::disk('public')->exists($school->badge_path)) {
                Storage::disk('public')->delete($school->badge_path);
            }

            $folderPath = "schools/id_{$school->id}/badge";
            $validated['badge_path'] = $request->file('badge_path')->store($folderPath, 'public');
        }

        $school->update($validated);

        return redirect()
            ->route('school.settings')
            ->with('success', 'School settings updated successfully!');
    }
}
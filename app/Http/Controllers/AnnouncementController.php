<?php

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\Announcement;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $schoolId = $user->school_id;

        $announcements = Announcement::where('school_id', $schoolId)
            ->latest()
            ->paginate(10);

        return view('admin.announcement', compact('announcements'));
    }

    public function create()
    {
        $schoolId = Auth::user()->school_id;

        $announcements = Announcement::where('school_id', $schoolId)
            ->latest()
            ->paginate(10);

        return view('admin.announcement', compact('announcements'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:75'],
        ]);

        Announcement::create([
            'message'   => trim($validated['message']),
            'school_id' => Auth::user()->school_id,
        ]);

        return redirect('/announcements')->with('success', 'Announcement posted.');
    }

    public function destroy(Announcement $announcement)
    {
        $schoolId = Auth::user()->school_id;
        if ((int) $announcement->school_id !== (int) $schoolId) {
            abort(403);
        }

        $announcement->delete();

        return redirect('/announcements')->with('success', 'Announcement deleted.');
    }

    public function adminDashboard()
    {
        $user = Auth::user();
        $schoolId = $user->school_id;

        $teachers = Teacher::where('school_id', $schoolId)
            ->with('user')
            ->get();

        $actions = Action::where('admin_id', $user->id)
            ->latest()
            ->paginate(10);

        $announcementsCount = Announcement::where('school_id', $schoolId)->count();

        return view('admin.admins', compact('teachers', 'actions', 'announcementsCount'));
    }
}

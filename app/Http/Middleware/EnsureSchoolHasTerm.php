<?php

namespace App\Http\Middleware;

use App\Models\AcademicTerm;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSchoolHasTerm
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school) {
            return $next($request);
        }

        AcademicTerm::syncExpiredTermsForSchool($school->id);

        if ($request->routeIs('terms-programs.*', 'school.settings', 'school.settings.update')) {
            return $next($request);
        }

        $hasAnyTerm = AcademicTerm::where('school_id', $school->id)->exists();

        if (!$hasAnyTerm) {
            return redirect()
                ->route('terms-programs.index')
                ->with('warning', 'Please create at least one academic term with its duration before using school modules.');
        }

        return $next($request);
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSchoolDetailsCompleted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school) {
            return $next($request);
        }

        if ($request->routeIs('school.settings', 'school.settings.update')) {
            return $next($request);
        }

        $isIncomplete = empty(trim((string) $school->vision))
            || empty(trim((string) $school->motto))
            || empty(trim((string) $school->anthem));

        if ($isIncomplete) {
            return redirect()->route('school.settings')
                ->with('warning', 'Please complete your school vision, motto, and anthem in Settings first.');
        }

        return $next($request);
    }
}
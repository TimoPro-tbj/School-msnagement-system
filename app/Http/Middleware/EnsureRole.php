<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect('/login');
        }

        $userRole = strtolower((string) ($user->role ?? ''));
        $allowed = array_map(fn ($r) => strtolower(trim($r)), $roles);

        if (!in_array($userRole, $allowed, true)) {
            if ($userRole === 'teacher') {
                return redirect('/teacher-dashboard');
            }

            if (in_array($userRole, ['parent', 'guardian'], true)) {
                return redirect('/guardian-dashboard');
            }

            return redirect('/dashboard');
        }

        return $next($request);
    }
}
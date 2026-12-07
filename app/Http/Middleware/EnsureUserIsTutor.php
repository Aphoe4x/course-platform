<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsTutor
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(
            $request->user()?->isTutor(),
            403,
            'Only tutors can access the teaching workspace.'
        );

        return $next($request);
    }
}

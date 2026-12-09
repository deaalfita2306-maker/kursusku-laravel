<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        if (! $request->user()->isStaff()) {
            abort(403, 'Akses ditolak. Halaman ini hanya dapat diakses oleh Admin atau Operator.');
        }

        return $next($request);
    }
}

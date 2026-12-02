<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Project memakai session staff, bukan Laravel guard.
        if (! $request->session()->get('login', false)) {
            return redirect()->route('login');
        }

        if (in_array($request->session()->get('role'), $roles, true)) {
            return $next($request);
        }

        // Jika tidak punya akses, lempar error 403 (Unauthorized)
        abort(403, 'Maaf, Anda tidak memiliki hak akses untuk halaman/aksi ini.');
    }
}

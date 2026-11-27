<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekInstruktur
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->role !== 'Instruktur') {
            abort(403, 'Akses khusus Instruktur.');
        }

        return $next($request);
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        if ($request->user()->wajib_ganti_password) {
            return redirect()->route('kurir.password.edit');
        }

        return $next($request);
    }
}

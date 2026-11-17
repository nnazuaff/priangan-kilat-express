<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureKurir
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        abort_unless(
            $user?->isKurir(),
            403
        );

        abort_unless(
            $user->kurir !== null,
            403
        );

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarTipo
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$tipos): Response
    {
        $user = $request->user();

        foreach($tipos as $tipo) {
            if($tipo === 'gestor' && $user->isGestor()) {
                return $next($request);
            }

            if($tipo === 'associado' && $user->isAssociado()) {
                return $next($request);
            }
        }

        abort(403);
    }
}

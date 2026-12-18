<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Récupère l'utilisateur actuellement connecté.
        $user = Auth::user();

        // Vérifie que l'utilisateur existe et possède le rôle admin.
        if (!$user || $user->role !== 'admin') {
            // Refuse l'accès si l'utilisateur n'est pas administrateur.
            abort(403, 'Accès interdit.');
        }

        // Autorise la requête à continuer si l'utilisateur est administrateur.
        return $next($request);
    }
}
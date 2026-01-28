<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\InstallationStatus;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSystemNotInstalled
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            if (InstallationStatus::isInstalled()) {
                return redirect()->route('login');
            }
        } catch (\Illuminate\Database\QueryException $e) {
            // If table doesn't exist (e.g., during tests), allow the request to proceed
            if (str_contains($e->getMessage(), 'no such table')) {
                return $next($request);
            }
            throw $e;
        }

        return $next($request);
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\InstallationStatus;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSystemInstalled
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            if (!InstallationStatus::isInstalled()) {
                return redirect()->route('setup');
            }
        } catch (\Illuminate\Database\QueryException $e) {
            // If table doesn't exist (e.g., during tests), allow the request to proceed
            // The migrations will create the table and set up the initial state
            if (str_contains($e->getMessage(), 'no such table')) {
                return $next($request);
            }
            throw $e;
        }

        return $next($request);
    }
}

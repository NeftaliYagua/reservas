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
            if (! InstallationStatus::isInstalled()) {
                // Allow access to setup route even if not installed
                if ($request->routeIs('setup')) {
                    return $next($request);
                }

                return redirect()->route('setup');
            }
        } catch (\Exception $e) {
            // If database error (table doesn't exist, connection failed, etc.)
            // Allow access to setup route to fix the issue
            if ($request->routeIs('setup')) {
                return $next($request);
            }

            // For other routes, redirect to setup
            return redirect()->route('setup');
        }

        return $next($request);
    }
}

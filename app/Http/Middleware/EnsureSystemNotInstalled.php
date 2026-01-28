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
        // Skip installation check in testing environment
        if (app()->environment('testing')) {
            return $next($request);
        }

        if (InstallationStatus::isInstalled()) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}

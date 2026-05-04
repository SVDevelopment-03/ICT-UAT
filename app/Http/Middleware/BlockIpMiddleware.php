<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockIpMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $target = 'all'): Response
    {
        $visitorIp = $request->ip();

        $isBlocked = \App\Models\IpAddress::where('ip_address', $visitorIp)
            ->where('is_active', true)
            ->where('type', 'blacklist')
            ->whereIn('target', [$target, 'all'])
            ->exists();

        if ($isBlocked) {
            abort(403, "Access Denied: Your IP ($visitorIp) is blocked.");
        }
        return $next($request);
    }
}

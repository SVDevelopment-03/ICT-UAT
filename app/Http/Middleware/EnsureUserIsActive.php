<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()?->status !== 'active') {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();
            session()->flash('account_deactivated', true);
            session()->flash(
                'account_deactivated_message',
                'Your account has been deactivated. Please contact the administrator or request reactivation.'
            );

            return redirect()->route('filament.admin.auth.login');
        }
        return $next($request);
    }
}

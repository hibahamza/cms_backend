<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckClientStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('client')->check()) {
            $client = Auth::guard('client')->user();
            
            // Check if client is inactive
            if ($client->status === 'inactive') {
                Auth::guard('client')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return redirect()->route('client.login')
                    ->with('error', 'Your account has been deactivated. Please contact support for assistance.');
            }
            
            // Check if client subscription has expired
            if ($client->isExpired()) {
                Auth::guard('client')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                $daysExpired = $client->expires_at ? now()->diffInDays($client->expires_at) : 0;
                return redirect()->route('client.login')
                    ->with('error', 'Your subscription has expired ' . $daysExpired . ' day(s) ago. Please contact support to renew your subscription.');
            }
        }

        return $next($request);
    }
}
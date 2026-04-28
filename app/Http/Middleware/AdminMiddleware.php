<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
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
        \Log::info('Admin middleware check', [
            'authenticated' => Auth::check(),
            'user_role' => Auth::check() ? Auth::user()->role : 'not authenticated',
            'url' => $request->url()
        ]);

        if (Auth::check() && (Auth::user()->role === 'admin' || Auth::user()->role === 'superadmin')) {
            return $next($request);
        }
        
        \Log::warning('Admin middleware blocked access', [
            'authenticated' => Auth::check(),
            'user_role' => Auth::check() ? Auth::user()->role : 'not authenticated'
        ]);

        return redirect('/login')->with('error', 'You do not have permission to access this area.');
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUserSession
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->has('admin_logged_in')) {
            $request->session()->flash('error', 'Please log in first to access the dashboard.');
            return redirect()->route('login')->with('error', 'Please log in first to access the dashboard.');
        }
        return $next($request);
    }
}

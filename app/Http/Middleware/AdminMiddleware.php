<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('admin.login');
        }
        
        if (!auth()->user()->isAdmin()) {
            abort(403, 'غير مصرح لك بالدخول إلى لوحة التحكم');
        }
        
        auth()->user()->update(['last_admin_login' => now()]);
        
        return $next($request);
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        $user = auth()->user();

        if (!$user) {
            // إذا المستخدم غير مسجل دخول، حوله لصفحة تسجيل الدخول
            return redirect()->route('login');
        }

        if ($user->role !== $role) {
            // إذا الدور لا يطابق، امنع الوصول (403) أو أعد التوجيه لصفحة أخرى
            abort(403, 'Unauthorized');
            // أو ممكن تعيد توجيه:
            // return redirect()->route('unauthorized.page');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // التحقق من وجود جلسة أدمن (admin_id من جدول admins)
        // التأكد من أن المستخدم مسجل كأدمن قبل السماح بالوصول للعمليات التدميرية
        if (!session()->has('admin_id')) {
            return redirect('login')->with('error', 'يرجى تسجيل الدخول للوصول إلى لوحة التحكم.');
        }

        return $next($request);
    }
}

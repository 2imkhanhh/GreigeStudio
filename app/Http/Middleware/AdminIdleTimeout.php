<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminIdleTimeout
{
    public const TIMEOUT_SECONDS = 1800; // 30 minutes

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $lastActivity = $request->session()->get('admin_last_activity');

            if ($lastActivity && (now()->timestamp - (int) $lastActivity) >= self::TIMEOUT_SECONDS) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('admin.login')
                    ->with('error', 'Phiên đăng nhập đã tự động đăng xuất do không có tương tác trong 30 phút.');
            }

            $request->session()->put('admin_last_activity', now()->timestamp);
        }

        return $next($request);
    }
}


<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle($request, \Closure $next, ...$roles)
{
    $user = $request->user();
    // ตรวจสอบว่าผู้ใช้มี Role ตรงกับที่กำหนดไว้ตัวใดตัวหนึ่งหรือไม่
    if (!$user || !collect($roles)->first(fn($role) => $user->hasRole($role))) {
        abort(403, 'Unauthorized action.');
    }
    return $next($request);
}

}

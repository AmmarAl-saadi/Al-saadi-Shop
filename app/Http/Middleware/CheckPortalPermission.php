<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPortalPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $permission
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $permission)
    {
        $admin = Auth::guard('admin-session')->user();

        if (!$admin) {
            return redirect()->route('portal.login');
        }

        // Super admins can do everything
        if ($admin->hasRole('superadmin')) {
            return $next($request);
        }

        // Check if the admin has the required permission
        if ($admin->hasPermissionTo($permission)) {
            return $next($request);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['error' => 'Unauthorized access.'], 403);
        }

        return redirect()->route('portal.dashboard')->with('error', 'You do not have permission to access this section.');
    }
}

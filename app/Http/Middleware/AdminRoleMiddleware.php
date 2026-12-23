<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminRoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return redirect()->route('admin.login')->with('error', 'Please log in to access the administrative dashboard.');
        }

        if (!$admin->is_active) {
            Auth::guard('admin')->logout();
            return redirect()->route('admin.login')->with('error', 'Your staff account has been deactivated. Please contact the administrator.');
        }

        // If specific roles are passed, verify permission
        if (!empty($roles)) {
            // Flatten if comma-separated
            $allowedRoles = [];
            foreach ($roles as $role) {
                $allowedRoles = array_merge($allowedRoles, explode(',', $role));
            }
            $allowedRoles = array_map('trim', $allowedRoles);

            if (!$admin->hasRole($allowedRoles)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Access Denied: You do not possess the required staff role for this action.',
                    ], 403);
                }

                return back()->with('error', 'Access Denied: You do not possess the required staff permissions to access that module.');
            }
        }

        return $next($request);
    }
}

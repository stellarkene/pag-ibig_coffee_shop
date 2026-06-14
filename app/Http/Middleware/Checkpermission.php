<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\PermissionService;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\Session;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): mixed
    {
        if (!Session::has('employee')) {
            return redirect()->route('login');
        }

        // 🔴 ADD THIS TEMPORARY DEBUG BLOCK HERE
        /*
        if ($permission === 'customers.view') {
            dd([
                'Route Checking For' => $permission,
                'Session Employee Data' => Session::get('employee'),
                'Service Return Value' => PermissionService::can($permission)
            ]);
        }

        */

        if (!PermissionService::can($permission)) {
            AuditLogger::accessDenied($request->path());
            abort(403, 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        $employee = Session::get('employee');

        if (!$employee) {
            return redirect()->route('login');
        }

        if (($employee['role_slug'] ?? '') !== 'super_admin') {
            AuditLogger::accessDenied($request->path());
            abort(403, 'Super Admin access only.');
        }

        return $next($request);
    }
}

?>
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Services\AuditLogger;

class RoleManagementMiddleware
{
    /**
     * Only super_admin may access role/permission management routes.
     * Admin can access employee CRUD (gated separately by permission middleware).
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $employee = Session::get('employee');

        if (!$employee) {
            return redirect()->route('login');
        }

        if (($employee['role_slug'] ?? '') !== 'super_admin') {
            AuditLogger::accessDenied($request->path());
            abort(403, 'Only Super Admin can manage roles and permissions.');
        }

        return $next($request);
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Services\AuditLogger;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        $employee = Session::get('employee');

        if (!$employee) {
            return redirect()->route('login');
        }

        // Super Admin: role/permission panel only
        // Admin: allowed through here too (employee CRUD is permission-gated separately)
        $allowed = ['super_admin', 'admin'];

        if (!in_array($employee['role_slug'] ?? '', $allowed)) {
            AuditLogger::accessDenied($request->path());
            abort(403, 'Admin access only.');
        }

        return $next($request);
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\AuditLogger;

class RoleController extends Controller
{
    /**
     * List employees with their assigned role tag.
     */
    public function index(Request $request)
    {
        $query = DB::table('employees')
            ->leftJoin('roles', 'employees.role_id', '=', 'roles.role_id')
            ->select(
                'employees.employee_id', 'employees.first_name', 'employees.last_name',
                'employees.role as job_title', 'roles.role_id', 'roles.name as role_name',
                'roles.slug as role_slug'
            );

        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(function ($q) use ($s) {
                $q->where('employees.first_name', 'like', $s)
                  ->orWhere('employees.last_name',  'like', $s)
                  ->orWhere('employees.role',       'like', $s);
            });
        }

        if ($request->filled('role_filter'))
            $query->where('employees.role_id', $request->role_filter);

        $employees = $query->orderBy('employees.first_name')->paginate(15)->withQueryString();
        $roles     = DB::table('roles')->orderBy('role_id')->get();

        return view('admin.roles.index', compact('employees', 'roles'));
    }

    /**
     * Assign a role tag to an employee.
     */
    public function assign(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|integer',
            'role_id'     => 'nullable|integer',
        ]);

        $emp     = DB::table('employees')->where('employee_id', $request->employee_id)->first();
        $oldRole = $emp->role_id
            ? DB::table('roles')->where('role_id', $emp->role_id)->value('name')
            : 'unassigned';
        $newRole = $request->role_id
            ? DB::table('roles')->where('role_id', $request->role_id)->value('name')
            : 'unassigned';

        DB::table('employees')
            ->where('employee_id', $request->employee_id)
            ->update(['role_id' => $request->role_id ?: null, 'updated_at' => now()]);

        AuditLogger::log(
            AuditLogger::UPDATE,
            AuditLogger::MOD_ROLES,
            "Role tag changed for \"{$emp->first_name} {$emp->last_name}\": {$oldRole} → {$newRole}.",
            ['employee_id' => $emp->employee_id, 'old_role' => $oldRole, 'new_role' => $newRole]
        );

        return back()->with('success', "Role updated for {$emp->first_name} {$emp->last_name}.");
    }
}
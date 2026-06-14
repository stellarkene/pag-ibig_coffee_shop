<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\PermissionService;
use App\Services\AuditLogger;

class PermissionController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('employees')
            ->leftJoin('roles', 'employees.role_id', '=', 'roles.role_id')
            ->select(
                'employees.employee_id',
                'employees.first_name',
                'employees.last_name',
                'employees.role as job_title',
                'roles.name as role_name',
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

        $employees = $query->orderBy('employees.first_name')->get();
        $total     = count(PermissionService::flat());

        $employees = $employees->map(function ($emp) use ($total) {
            $emp->granted_count = DB::table('employee_permissions')
                ->where('employee_id', $emp->employee_id)
                ->where('granted', true)
                ->count();
            $emp->total_count = $total;
            return $emp;
        });

        return view('admin.permissions.index', compact('employees'));
    }

    public function edit(int $id)
    {
        $employee = DB::table('employees')
            ->leftJoin('roles', 'employees.role_id', '=', 'roles.role_id')
            ->select(
                'employees.employee_id',
                'employees.first_name',
                'employees.last_name',
                'employees.role as job_title',
                'roles.name as role_name',
                'roles.slug as role_slug'
            )
            ->where('employees.employee_id', $id)
            ->first();

        abort_if(!$employee, 404);

        $isSuperAdmin = $employee->role_slug === 'super_admin';
        $permissions  = PermissionService::$allPermissions;
        $labels       = PermissionService::$labels;
        $currentPerms = PermissionService::forEmployee($id);

        return view('admin.permissions.edit', compact(
            'employee', 'permissions', 'labels', 'currentPerms', 'isSuperAdmin'
        ));
    }

    public function update(Request $request, int $id)
    {
        $employee = DB::table('employees')->where('employee_id', $id)->first();
        abort_if(!$employee, 404);

        $before    = DB::table('employee_permissions')
            ->where('employee_id', $id)->where('granted', true)
            ->pluck('permission')->toArray();

        $submitted = $request->input('permissions', []);
        $all       = PermissionService::flat();

        DB::beginTransaction();
        try {
            foreach ($all as $perm) {
                $granted = in_array($perm, $submitted) ? 1 : 0;
                $exists  = DB::table('employee_permissions')
                    ->where('employee_id', $id)->where('permission', $perm)->exists();

                if ($exists) {
                    DB::table('employee_permissions')
                        ->where('employee_id', $id)->where('permission', $perm)
                        ->update(['granted' => $granted, 'updated_at' => now()]);
                } else {
                    DB::table('employee_permissions')->insert([
                        'employee_id' => $id,
                        'permission'  => $perm,
                        'granted'     => $granted,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }
            }
            DB::commit();
            PermissionService::clearCache($id);
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to save: ' . $e->getMessage()]);
        }

        AuditLogger::permissionChanged(
            "{$employee->first_name} {$employee->last_name}",
            array_values(array_diff($submitted, $before)),
            array_values(array_diff($before, $submitted))
        );

        return redirect()->route('admin.permissions.index')
            ->with('success', "Permissions updated for {$employee->first_name} {$employee->last_name}.");
    }
}
<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;

class PermissionService
{
    public static array $allPermissions = [
        'employees'  => ['employees.view', 'employees.create', 'employees.edit', 'employees.delete'],
        'customers'  => ['customers.view', 'customers.create', 'customers.edit', 'customers.delete'],
        'orders'     => ['orders.view',    'orders.create',    'orders.edit',    'orders.delete'],
        'inventory'  => ['inventory.view', 'inventory.create', 'inventory.edit', 'inventory.delete'],
        'reports'    => ['reports.view'],
        'audit_logs' => ['audit_logs.view'],
    ];

    public static array $labels = [
        'employees.view'   => 'View Employees',
        'employees.create' => 'Add Employees',
        'employees.edit'   => 'Edit Employees',
        'employees.delete' => 'Delete Employees',
        'customers.view'   => 'View Customers',
        'customers.create' => 'Add Customers',
        'customers.edit'   => 'Edit Customers',
        'customers.delete' => 'Delete Customers',
        'orders.view'      => 'View Orders',
        'orders.create'    => 'Create Orders',
        'orders.edit'      => 'Edit Orders',
        'orders.delete'    => 'Delete Orders',
        'inventory.view'   => 'View Inventory',
        'inventory.create' => 'Add Inventory',
        'inventory.edit'   => 'Edit Inventory',
        'inventory.delete' => 'Delete Inventory',
        'reports.view'     => 'View Reports / Dashboard',
        'audit_logs.view'  => 'View Audit Logs',
    ];

    public static function flat(): array
    {
        return array_merge(...array_values(self::$allPermissions));
    }


    public static function can(string $permission): bool
    {
    $employee = Session::get('employee');
    if (!$employee) return false;
    if (($employee['role_slug'] ?? '') === 'super_admin') return true;

    $empId = $employee['id'] ?? null;
    if (!$empId) return false;

    if (isset($employee['role_slug']) && $employee['role_slug'] === 'super-admin') {
            return true; 
    }

    $granted = Cache::remember("emp_perms_{$empId}", 300, function () use ($empId) {
        return DB::table('employee_permissions')
            ->where('employee_id', $empId)
            ->where('granted', true)
            ->pluck('permission')
            ->toArray();
    });

    return in_array($permission, $granted);
    }

    /*
    public static function can(string $permission): bool
    {
        $employee = Session::get('employee');
        if (!$employee) return false;
        if (($employee['role_slug'] ?? '') === 'super_admin') return true;

        $empId = $employee['id'] ?? null;
        if (!$empId) return false;

        $granted = Cache::remember("emp_perms_{$empId}", 300, function () use ($empId) {
            return DB::table('employee_permissions')
                ->where('employee_id', $empId)
                ->where('granted', true)
                ->pluck('permission')
                ->toArray();
        });

        return in_array($permission, $granted);
    }
    */

    public static function forEmployee(int $employeeId): array
    {
        return DB::table('employee_permissions')
            ->where('employee_id', $employeeId)
            ->pluck('granted', 'permission')
            ->toArray();
    }

    public static function clearCache(int $employeeId): void
    {
        Cache::forget("emp_perms_{$employeeId}");
    }
}
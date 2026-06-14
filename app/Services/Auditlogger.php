<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;

class AuditLogger
{
    const LOGIN             = 'login';
    const LOGOUT            = 'logout';
    const LOGIN_FAILED      = 'login_failed';
    const CREATE            = 'create';
    const UPDATE            = 'update';
    const DELETE            = 'delete';
    const PERMISSION_CHANGE = 'permission_change';
    const ACCESS_DENIED     = 'access_denied';

    const MOD_AUTH       = 'auth';
    const MOD_EMPLOYEES  = 'employees';
    const MOD_CUSTOMERS  = 'customers';
    const MOD_ORDERS     = 'orders';
    const MOD_INVENTORY  = 'inventory';
    const MOD_PERMISSIONS = 'permissions';

    public static function log(
        string $eventType,
        string $module,
        string $description,
        ?array $metadata = null,
        ?int   $employeeId = null
    ): void {
        try {
            $empId = $employeeId ?? (Session::get('employee.id') ?? null);
            DB::table('audit_logs')->insert([
                'employee_id' => $empId,
                'event_type'  => $eventType,
                'module'      => $module,
                'description' => $description,
                'metadata'    => $metadata ? json_encode($metadata) : null,
                'ip_address'  => Request::ip(),
                'user_agent'  => Request::userAgent(),
                'created_at'  => now(),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('AuditLogger failed: ' . $e->getMessage());
        }
    }

    public static function login(int $employeeId, string $name): void
    {
        self::log(self::LOGIN, self::MOD_AUTH, "Employee \"{$name}\" logged in.", null, $employeeId);
    }

    public static function loginFailed(string $email): void
    {
        self::log(self::LOGIN_FAILED, self::MOD_AUTH, "Failed login attempt for: {$email}.", ['email' => $email], null);
    }

    public static function logout(string $name): void
    {
        self::log(self::LOGOUT, self::MOD_AUTH, "Employee \"{$name}\" logged out.");
    }

    public static function created(string $module, string $description, ?array $data = null): void
    {
        self::log(self::CREATE, $module, $description, $data);
    }

    public static function updated(string $module, string $description, ?array $before = null, ?array $after = null): void
    {
        $meta = [];
        if ($before) $meta['before'] = $before;
        if ($after)  $meta['after']  = $after;
        self::log(self::UPDATE, $module, $description, $meta ?: null);
    }

    public static function deleted(string $module, string $description, ?array $data = null): void
    {
        self::log(self::DELETE, $module, $description, $data);
    }

    public static function permissionChanged(string $employeeName, array $added, array $removed): void
    {
        self::log(
            self::PERMISSION_CHANGE,
            self::MOD_PERMISSIONS,
            "Permissions updated for employee \"{$employeeName}\".",
            ['added' => $added, 'removed' => $removed]
        );
    }

    public static function accessDenied(string $path): void
    {
        self::log(self::ACCESS_DENIED, self::MOD_AUTH, "Access denied to: {$path}.");
    }
}
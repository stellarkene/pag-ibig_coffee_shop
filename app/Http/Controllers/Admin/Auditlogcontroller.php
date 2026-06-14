<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('audit_logs')
            ->leftJoin('employees', 'audit_logs.employee_id', '=', 'employees.employee_id')
            ->select(
                'audit_logs.*',
                DB::raw("CONCAT(COALESCE(employees.first_name,''), ' ', COALESCE(employees.last_name,'')) as employee_name"),
                'employees.role as employee_job'
            );

        // Filters
        if ($request->filled('employee_id')) {
            $query->where('audit_logs.employee_id', $request->employee_id);
        }

        if ($request->filled('event_type')) {
            $query->where('audit_logs.event_type', $request->event_type);
        }

        if ($request->filled('module')) {
            $query->where('audit_logs.module', $request->module);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('audit_logs.created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('audit_logs.created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where('audit_logs.description', 'like', $s);
        }

        $logs = $query->orderBy('audit_logs.id', 'desc')->paginate(25)->withQueryString();

        // For filter dropdowns
        $employees  = DB::table('employees')->select('employee_id', 'first_name', 'last_name')->orderBy('first_name')->get();
        $eventTypes = DB::table('audit_logs')->distinct()->pluck('event_type')->sort()->values();
        $modules    = DB::table('audit_logs')->distinct()->pluck('module')->sort()->values();

        // Summary stats (last 24h)
        $last24 = DB::table('audit_logs')
            ->where('created_at', '>=', now()->subDay())
            ->selectRaw("
                COUNT(*) as total,
                SUM(event_type = 'login') as logins,
                SUM(event_type = 'login_failed') as failed_logins,
                SUM(event_type IN ('create','update','delete')) as mutations,
                SUM(event_type = 'access_denied') as denied
            ")
            ->first();

        return view('admin.audit.index', compact('logs', 'employees', 'eventTypes', 'modules', 'last24'));
    }

    public function show(int $id)
    {
        $log = DB::table('audit_logs')
            ->leftJoin('employees', 'audit_logs.employee_id', '=', 'employees.employee_id')
            ->select(
                'audit_logs.*',
                DB::raw("CONCAT(COALESCE(employees.first_name,''), ' ', COALESCE(employees.last_name,'')) as employee_name"),
                'employees.role as employee_job',
                'employees.email as employee_email'
            )
            ->where('audit_logs.id', $id)
            ->first();

        abort_if(!$log, 404);

        $metadata = $log->metadata ? json_decode($log->metadata, true) : null;

        return view('admin.audit.show', compact('log', 'metadata'));
    }
}
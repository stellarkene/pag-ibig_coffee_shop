<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Services\AuditLogger;
use App\Services\PermissionService; // 👈 Imported your permission service

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Session::has('employee')) {
            // 🔄 Dynamic redirect if they are already logged in
            return redirect()->route($this->getLandingRoute());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $employee = DB::table('employees')
            ->leftJoin('roles', 'employees.role_id', '=', 'roles.role_id')
            ->select(
                'employees.employee_id',
                'employees.first_name',
                'employees.last_name',
                'employees.role as job_title',
                'employees.password',
                'roles.role_id',
                'roles.name  as role_name',
                'roles.slug  as role_slug'
            )
            ->where('employees.email', $request->email)
            ->first();

        if (!$employee || !Hash::check($request->password, $employee->password)) {
            AuditLogger::loginFailed($request->email);
            return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
        }

        $sessionData = [
            'id'         => $employee->employee_id,
            'first_name' => $employee->first_name,
            'last_name'  => $employee->last_name,
            'role'       => $employee->job_title,
            'role_id'    => $employee->role_id,
            'role_name'  => $employee->role_name,
            'role_slug'  => $employee->role_slug,
        ];

        Session::put('employee', $sessionData);

        AuditLogger::login(
            $employee->employee_id,
            "{$employee->first_name} {$employee->last_name}"
        );

        // 🚦 Dynamic landing redirect based on permissions!
        return redirect()->route($this->getLandingRoute());
    }

    public function logout()
    {
        $name = Session::get('employee.first_name') . ' ' . Session::get('employee.last_name');
        AuditLogger::logout(trim($name));
        Session::forget('employee');
        return redirect()->route('login');
    }

    public function dashboard()
    {
        $employeeCount = DB::table('employees')->count();
        $customerCount = DB::table('customers')->count();
        $orderCount    = DB::table('orders')->count();
        $revenue       = DB::table('orders')->sum('total_amount');

        return view('auth.dashboard', compact('employeeCount', 'customerCount', 'orderCount', 'revenue'));
    }

    /**
     * 🗺️ Smart Workspace Router
     * Checks employee session permissions and flags their default home base route.
     */
    private function getLandingRoute(): string
    {
        // 1. Super Admins / Managers with global reports access land on Dashboard
        if (PermissionService::can('reports.view')) {
            return 'dashboard';
        }

        // 2. Inventory Clerks / Stock Managers land straight on the Inventory Dashboard
        if (PermissionService::can('inventory.view')) {
            return 'inventory.index'; // 👈 Moved/Added near the top of the food chain!
        }

        // 3. Baristas / Cashiers with order access jump straight into the Order engine
        if (PermissionService::can('orders.view') || PermissionService::can('orders.create')) {
            return 'orders.index';
        }

        // 4. Customer relations land on the Customer listing page
        if (PermissionService::can('customers.view')) {
            return 'customers.index';
        }

        // 🛑 Emergency Fallback
        return 'orders.index';
    }
}
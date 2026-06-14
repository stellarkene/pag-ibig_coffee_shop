<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Services\AuditLogger;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('employees')
            ->leftJoin('roles', 'employees.role_id', '=', 'roles.role_id')
            ->select('employees.*', 'roles.name as role_name');

        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(function ($q) use ($s) {
                $q->where('employees.first_name', 'like', $s)
                  ->orWhere('employees.last_name',  'like', $s)
                  ->orWhere('employees.role',        'like', $s)
                  ->orWhere('employees.phone',       'like', $s);
            });
        }

        $employees = $query->orderBy('employees.employee_id', 'desc')->paginate(10)->withQueryString();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:20',
            'last_name'  => 'required|string|max:20',
            'role'       => 'required|string|max:50',
            'phone'      => 'nullable|string|max:20',
            'hire_date'  => 'required|date',
            'email'      => 'required|email|unique:employees,email',
            'password'   => 'required|min:6|confirmed',
        ]);

        $id = DB::table('employees')->insertGetId([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'role'       => $request->role,
            'phone'      => $request->phone,
            'hire_date'  => $request->hire_date,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
        ]);

        AuditLogger::created(
            AuditLogger::MOD_EMPLOYEES,
            "Created employee \"{$request->first_name} {$request->last_name}\" (ID: {$id}).",
            ['id' => $id, 'name' => "{$request->first_name} {$request->last_name}", 'role' => $request->role]
        );

        return redirect()->route('employees.index')->with('success', 'Employee added successfully.');
    }

    public function edit($id)
    {
        $employee = DB::table('employees')->where('employee_id', $id)->first();
        abort_if(!$employee, 404);
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name' => 'required|string|max:20',
            'last_name'  => 'required|string|max:20',
            'role'       => 'required|string|max:50',
            'phone'      => 'nullable|string|max:20',
            'hire_date'  => 'required|date',
            'email'      => "required|email|unique:employees,email,{$id},employee_id",
            'password'   => 'nullable|min:6|confirmed',
        ]);

        $before = (array) DB::table('employees')->where('employee_id', $id)->first();
        unset($before['password']); // never log passwords

        $data = [
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'role'       => $request->role,
            'phone'      => $request->phone,
            'hire_date'  => $request->hire_date,
            'email'      => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        DB::table('employees')->where('employee_id', $id)->update($data);

        $after = $data;
        unset($after['password']);

        AuditLogger::updated(
            AuditLogger::MOD_EMPLOYEES,
            "Updated employee \"{$request->first_name} {$request->last_name}\" (ID: {$id}).",
            $before,
            $after
        );

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy($id)
    {
        $emp = DB::table('employees')->where('employee_id', $id)->first();
        DB::table('employees')->where('employee_id', $id)->delete();

        AuditLogger::deleted(
            AuditLogger::MOD_EMPLOYEES,
            "Deleted employee \"{$emp->first_name} {$emp->last_name}\" (ID: {$id}).",
            ['id' => $id, 'name' => "{$emp->first_name} {$emp->last_name}"]
        );

        return redirect()->route('employees.index')->with('success', 'Employee deleted.');
    }
}
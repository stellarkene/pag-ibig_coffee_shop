<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\AuditLogger;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('customers');

        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(function ($q) use ($s) {
                $q->where('first_name', 'like', $s)
                  ->orWhere('last_name',  'like', $s);
            });
        }

        $customers = $query->orderBy('customer_id', 'desc')->paginate(10)->withQueryString();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'nullable|string|max:50',
        ]);

        $id = DB::table('customers')->insertGetId([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
        ]);

        AuditLogger::created(
            AuditLogger::MOD_CUSTOMERS,
            "Created customer \"{$request->first_name} {$request->last_name}\" (ID: {$id}).",
            ['id' => $id, 'first_name' => $request->first_name, 'last_name' => $request->last_name]
        );

        return redirect()->route('customers.index')->with('success', 'Customer added successfully.');
    }

    public function edit($id)
    {
        $customer = DB::table('customers')->where('customer_id', $id)->first();
        abort_if(!$customer, 404);
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'nullable|string|max:50',
        ]);

        $before = (array) DB::table('customers')->where('customer_id', $id)->first();

        DB::table('customers')->where('customer_id', $id)->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
        ]);

        AuditLogger::updated(
            AuditLogger::MOD_CUSTOMERS,
            "Updated customer \"{$request->first_name} {$request->last_name}\" (ID: {$id}).",
            $before,
            ['first_name' => $request->first_name, 'last_name' => $request->last_name]
        );

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy($id)
    {
        $c = DB::table('customers')->where('customer_id', $id)->first();
        DB::table('customers')->where('customer_id', $id)->delete();

        AuditLogger::deleted(
            AuditLogger::MOD_CUSTOMERS,
            "Deleted customer \"{$c->first_name} {$c->last_name}\" (ID: {$id}).",
            ['id' => $id, 'name' => "{$c->first_name} {$c->last_name}"]
        );

        return redirect()->route('customers.index')->with('success', 'Customer deleted.');
    }
}
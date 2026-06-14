<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Services\AuditLogger;

class InventoryController extends Controller
{
    /**
     * Display a listing of the inventory items.
     */
    /**
     * Display a listing of the inventory items.
     */
    public function index()
    {
        $inventoryItems = DB::table('inventory')
            ->leftJoin('suppliers', 'inventory.supplier_id', '=', 'suppliers.supplier_id')
            ->select('inventory.*', 'suppliers.name as supplier_name') // 👈 Aliased 'name' to 'supplier_name'
            ->orderBy('inventory.item_name', 'asc')
            ->get();

        return view('inventory.index', compact('inventoryItems'));
    }

    /**
     * Show the form for creating a new inventory item.
     */
    public function create()
    {
        // 🔄 Updated orderBy to use 'name'
        $suppliers = DB::table('suppliers')->orderBy('name', 'asc')->get();
        return view('inventory.create', compact('suppliers'));
    }

    /**
     * Show the form for editing the specified inventory item.
     */
    public function edit($id)
    {
        $item = DB::table('inventory')->where('inventory_id', $id)->first();
        
        if (!$item) {
            return redirect()->route('inventory.index')->with('error', 'Inventory item not found.');
        }

        // 🔄 Updated orderBy to use 'name'
        $suppliers = DB::table('suppliers')->orderBy('name', 'asc')->get();
        
        return view('inventory.edit', compact('item', 'suppliers'));
    }

    /**
     * Store a newly created inventory item in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'      => 'required|integer',
            'item_name'        => 'required|string|max:100',
            'description'      => 'nullable|string',
            'unit'             => 'required|string|max:20',
            'quantity_on_hand' => 'required|integer|min:0',
            'reorder_level'    => 'required|integer|min:0',
            'unit_cost'        => 'required|numeric|min:0',
        ]);

        try {
            $id = DB::transaction(function () use ($request) {
                $insertedId = DB::table('inventory')->insertGetId([
                    'supplier_id'      => $request->supplier_id,
                    'item_name'        => $request->item_name,
                    'description'      => $request->description,
                    'unit'             => $request->unit,
                    'quantity_on_hand' => $request->quantity_on_hand,
                    'reorder_level'    => $request->reorder_level,
                    'unit_cost'        => $request->unit_cost,
                ]);

                AuditLogger::created(
                    'Inventory',
                    "Registered new inventory asset: '{$request->item_name}' with initial stock of {$request->quantity_on_hand} {$request->unit}.",
                    ['inventory_id' => $insertedId, 'item_name' => $request->item_name]
                );

                return $insertedId;
            });

            return redirect()->route('inventory.index')->with('success', 'Asset successfully registered in catalog!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to create asset: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified inventory item properties in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'supplier_id'   => 'required|integer',
            'item_name'     => 'required|string|max:100',
            'description'   => 'nullable|string',
            'unit'          => 'required|string|max:20',
            'reorder_level' => 'required|integer|min:0',
            'unit_cost'     => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $oldItem = DB::table('inventory')->where('inventory_id', $id)->first();

                if (!$oldItem) {
                    throw new \Exception("Inventory item no longer exists.");
                }

                DB::table('inventory')
                    ->where('inventory_id', $id)
                    ->update([
                        'supplier_id'   => $request->supplier_id,
                        'item_name'     => $request->item_name,
                        'description'   => $request->description,
                        'unit'          => $request->unit,
                        'reorder_level' => $request->reorder_level,
                        'unit_cost'     => $request->unit_cost,
                    ]);

                AuditLogger::updated(
                    'Inventory',
                    "Modified asset properties for '{$request->item_name}'.",
                    (array)$oldItem,
                    $request->except(['_token', '_method'])
                );
            });

            return redirect()->route('inventory.index')->with('success', 'Inventory item updated successfully!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Update aborted: ' . $e->getMessage());
        }
    }

    /**
     * Safely increments the quantity on hand during supplier deliveries.
     */
    public function restock(Request $request, $id)
    {
        $request->validate([
            'quantity_added' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $item = DB::table('inventory')->where('inventory_id', $id)->first();
                
                if (!$item) {
                    throw new \Exception("Inventory item not found.");
                }

                DB::table('inventory')
                    ->where('inventory_id', $id)
                    ->increment('quantity_on_hand', $request->quantity_added);

                AuditLogger::updated(
                    'Inventory',
                    "Restocked item '{$item->item_name}'. Added {$request->quantity_added} units via supply delivery.",
                    ['old_quantity' => $item->quantity_on_hand],
                    ['new_quantity' => $item->quantity_on_hand + $request->quantity_added]
                );
            });

            return redirect()->route('inventory.index')->with('success', 'Inventory stock levels replenished successfully!');
        } catch (\Exception $e) {
            return redirect()->route('inventory.index')->with('error', 'Failed to restock item: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified inventory item from storage.
     */
    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $item = DB::table('inventory')->where('inventory_id', $id)->first();

                if (!$item) {
                    throw new \Exception("Inventory item not found.");
                }

                // Optional Guard: Prevent accidental removal if menu items rely on it
                $dependencyExists = DB::table('menu_items')->where('inventory_id', $id)->exists();
                if ($dependencyExists) {
                    throw new \Exception("Cannot delete item. It is currently linked to live products on the menu.");
                }

                DB::table('inventory')->where('inventory_id', $id)->delete();

                AuditLogger::deleted(
                    'Inventory',
                    "Permanently scrubbed item '{$item->item_name}' from the inventory systems.",
                    (array)$item
                );
            });

            return redirect()->route('inventory.index')->with('success', 'Asset removed from active records.');
        } catch (\Exception $e) {
            return redirect()->route('inventory.index')->with('error', 'Deletion failed: ' . $e->getMessage());
        }
    }
}
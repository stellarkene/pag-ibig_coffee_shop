<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Services\AuditLogger;

class OrderController extends Controller
{
    public function index()
    {
        $orders = DB::table('orders')
            ->leftJoin('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->select('orders.*', 'customers.first_name as cust_first', 'customers.last_name as cust_last')
            ->orderBy('orders.order_id', 'desc')
            ->paginate(15);

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = DB::table('customers')->orderBy('first_name')->get();
        $menuItems = DB::table('menu_items')
            ->join('inventory', 'menu_items.inventory_id', '=', 'inventory.inventory_id')
            ->select('menu_items.*', 'inventory.quantity_on_hand')
            ->get();

        return view('orders.create', compact('customers', 'menuItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_type'     => 'required|string',
            'payment_method' => 'required|string',
            'items'          => 'required|array|min:1',
            'items.*.id'     => 'required|integer',
            'items.*.qty'    => 'required|integer|min:1',
        ]);

        $employee = Session::get('employee');
        $employeeId = $employee['id'] ?? null;

        if (!$employeeId) {
            return redirect()->route('login')->with('error', 'Session expired. Please log in again.');
        }

        try {
            $orderId = DB::transaction(function () use ($request, $employeeId) {
                
                $totalAmount = 0;
                $itemsToProcess = [];

                // Step 1: Validate stock levels, match request data, and build array
                foreach ($request->items as $itemData) {
                    $menuItem = DB::table('menu_items')
                        ->where('menu_item_id', $itemData['id'])
                        ->first();

                    if (!$menuItem) {
                        throw new \Exception("Menu item no longer exists.");
                    }

                    $inventory = DB::table('inventory')
                        ->where('inventory_id', $menuItem->inventory_id)
                        ->first();

                    if (!$inventory || $inventory->quantity_on_hand < $itemData['qty']) {
                        throw new \Exception("Insufficient stock for '{$menuItem->name}'. Only {$inventory->quantity_on_hand} left.");
                    }

                    $subtotal = $menuItem->price * $itemData['qty'];
                    $totalAmount += $subtotal;

                    // We name these array keys to match your exact DB schema columns
                    $itemsToProcess[] = [
                        'menu_item_id' => $menuItem->menu_item_id,
                        'inventory_id' => $menuItem->inventory_id,
                        'quantity'     => $itemData['qty'],   // 👈 Array key: quantity
                        'unit_price'   => $menuItem->price,   // 👈 Array key: unit_price
                    ];
                }

                // Step 2: Insert Parent Order Row
                $orderId = DB::table('orders')->insertGetId([
                    'customer_id'    => $request->customer_id ?: null,
                    'employee_id'    => $employeeId,
                    'total_amount'   => $totalAmount,
                    'status'         => 'completed',
                    'payment_method' => $request->payment_method,
                    'order_type'     => $request->order_type,
                    'special_notes'  => $request->special_notes,
                ]);

                // Step 3: Deduct Stock & Insert Child Line Items
                foreach ($itemsToProcess as $proc) {
                    // Deduct stock using the explicit array key
                    DB::table('inventory')
                        ->where('inventory_id', $proc['inventory_id'])
                        ->decrement('quantity_on_hand', $proc['quantity']);

                    // Insert into order_items matching your exact schema layout
                    DB::table('order_items')->insert([
                        'order_id'     => $orderId,
                        'menu_item_id' => $proc['menu_item_id'],
                        'quantity'     => $proc['quantity'],   // DB Column: quantity
                        'unit_price'   => $proc['unit_price'], // DB Column: unit_price
                    ]);
                }

                return $orderId;
            });

            AuditLogger::created(
                AuditLogger::MOD_ORDERS ?? 'Orders',
                "Created Order #{$orderId}. Deducted inventory stock levels.",
                ['order_id' => $orderId, 'total' => $request->total_amount]
            );

            return redirect()->route('orders.index')->with('success', 'Order processed and inventory decremented successfully!');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
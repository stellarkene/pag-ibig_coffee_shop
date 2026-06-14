@extends('layouts.app')
@section('title', 'Inventory Stock')
@section('page-title', 'Inventory Management')

@section('content')

{{-- Success/Error Alerts --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show p-2 small mb-3" role="alert">
        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show p-2 small mb-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-header-brew d-flex justify-content-between align-items-center">
        <span><i class="bi bi-box-seam me-1 text-warning"></i> Stock Catalog</span>
        @if(\App\Services\PermissionService::can('inventory.create'))
        <a href="{{ route('inventory.create') }}" class="btn btn-brew btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add New Item
        </a>
        @endif
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">ID</th>
                        <th>Item Details</th>
                        <th>Supplier</th>
                        <th>Unit Cost</th>
                        <th class="text-center" width="140">Qty On Hand</th>
                        <th class="text-end" width="220">Actions / Quick Restock</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inventoryItems as $item)
                    @php
                        $isLowStock = $item->quantity_on_hand <= $item->reorder_level;
                    @endphp
                    <tr class="{{ $isLowStock ? 'table-danger-light' : '' }}">
                        <td class="text-muted font-monospace small">#{{ $item->inventory_id }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $item->item_name }}</div>
                            @if($item->description)
                                <small class="text-muted d-block text-truncate" style="max-width: 250px;">{{ $item->description }}</small>
                            @endif
                        </td>
                        <td>
                            <small class="fw-semibold text-secondary">{{ $item->supplier_name ?? 'Unknown Supplier' }}</small>
                        </td>
                        <td class="font-monospace">${{ number_format($item->unit_cost, 2) }} <small class="text-muted">/ {{ $item->unit }}</small></td>
                        <td class="text-center">
                            <span class="badge {{ $isLowStock ? 'bg-danger' : 'bg-success' }} fs-6 px-2 py-1">
                                {{ $item->quantity_on_hand }} {{ $item->unit }}
                            </span>
                            @if($isLowStock)
                                <small class="text-danger d-block mt-1 fw-bold" style="font-size: 0.72rem;">
                                    <i class="bi bi-exclamation-circle"></i> Low (Limit: {{ $item->reorder_level }})
                                </small>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2 justify-content-end align-items-center">
                                {{-- Quick Restock Form (Incremental Addition) --}}
                                @if(\App\Services\PermissionService::can('inventory.edit'))
                                <form action="{{ route('inventory.restock', $item->inventory_id) }}" method="POST" class="d-flex gap-1 align-items-center">
                                    @csrf
                                    <input type="number" name="quantity_added" class="form-control form-control-sm text-center" 
                                           placeholder="+ Qty" style="width: 72px;" min="1" required>
                                    <button type="submit" class="btn btn-sm btn-outline-brew" title="Receive Delivery">
                                        <i class="bi bi-box-arrow-in-down"></i>
                                    </button>
                                </form>
                                @endif

                                <div class="btn-group">
                                    @if(\App\Services\PermissionService::can('inventory.edit'))
                                    <a href="{{ route('inventory.edit', $item->inventory_id) }}" class="btn btn-sm btn-outline-secondary" title="Edit Properties">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @endif

                                    @if(\App\Services\PermissionService::can('inventory.delete'))
                                    <form action="{{ route('inventory.destroy', $item->inventory_id) }}" method="POST" 
                                          onsubmit="return confirm('Permanently remove {{ $item->item_name }} from records?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-box-seam display-6 d-block mb-2 text-opacity-20"></i>
                            No stock assets registered in the system yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.table-danger-light {
    background-color: rgba(220, 53, 69, 0.04) !important;
}
</style>
@endsection
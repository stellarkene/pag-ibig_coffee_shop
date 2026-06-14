@extends('layouts.app')
@section('title', 'Modify Stock')
@section('page-title', 'Edit Inventory Asset')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 700px;">
    <div class="card-header-brew">
        <span><i class="bi bi-pencil-square me-1 text-warning"></i> Alter Asset Properties</span>
    </div>
    <div class="card-body">
        <form action="{{ route('inventory.update', $item->inventory_id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label small fw-bold text-secondary">Item Name *</label>
                    <input type="text" name="item_name" class="form-control form-control-sm" required value="{{ old('item_name', $item->item_name) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-secondary">Supplier Partner *</label>
                    <select name="supplier_id" class="form-select form-select-sm" required>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->supplier_id }}" {{ old('supplier_id', $item->supplier_id) == $supplier->supplier_id ? 'selected' : '' }}>
                                {{ $supplier->name }} </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-secondary">Measurement Unit *</label>
                    <input type="text" name="unit" class="form-control form-control-sm" required value="{{ old('unit', $item->unit) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Current Quantity on Hand</label>
                    <input type="number" class="form-control form-control-sm font-monospace bg-light" value="{{ $item->quantity_on_hand }}" disabled>
                    <small class="text-muted" style="font-size:0.75rem;">To replenish stock, run a delivery check on the dashboard.</small>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Critical Reorder Alert Level *</label>
                    <input type="number" name="reorder_level" class="form-control form-control-sm font-monospace" min="0" required value="{{ old('reorder_level', $item->reorder_level) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Unit Base Cost ($) *</label>
                    <input type="number" name="unit_cost" class="form-control form-control-sm font-monospace" step="0.01" min="0.00" required value="{{ old('unit_cost', $item->unit_cost) }}">
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold text-secondary">Inventory Asset Description (Optional)</label>
                    <textarea name="description" class="form-control form-control-sm" rows="3">{{ old('description', $item->description) }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end mt-4">
                <a href="{{ route('inventory.index') }}" class="btn btn-sm btn-outline-secondary">Discard Modifications</a>
                <button type="submit" class="btn btn-sm btn-brew px-3"><i class="bi bi-arrow-clockwise me-1"></i> Commit Updates</button>
            </div>
        </form>
    </div>
</div>
@endsection
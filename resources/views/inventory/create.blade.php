@extends('layouts.app')
@section('title', 'Add Stock')
@section('page-title', 'Register Inventory Item')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 700px;">
    <div class="card-header-brew">
        <span><i class="bi bi-plus-circle me-1 text-warning"></i> Item Registration Form</span>
    </div>
    <div class="card-body">
        <form action="{{ route('inventory.store') }}" method="POST">
            @csrf
            
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label small fw-bold text-secondary">Item Name *</label>
                    <input type="text" name="item_name" class="form-control form-control-sm" placeholder="e.g., Espresso Whole Beans" required value="{{ old('item_name') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-secondary">Supplier Partner *</label>
                    <select name="supplier_id" class="form-select form-select-sm" required>
                        <option value="">Select a vendor...</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->supplier_id }}" {{ old('supplier_id') == $supplier->supplier_id ? 'selected' : '' }}>
                                {{ $supplier->name }} </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-secondary">Measurement Unit *</label>
                    <input type="text" name="unit" class="form-control form-control-sm" placeholder="e.g., kg, bags, liters, boxes" required value="{{ old('unit') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Initial Qty on Hand *</label>
                    <input type="number" name="quantity_on_hand" class="form-control form-control-sm font-monospace" min="0" required value="{{ old('quantity_on_hand', 0) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Critical Reorder Alert Level *</label>
                    <input type="number" name="reorder_level" class="form-control form-control-sm font-monospace" min="0" required value="{{ old('reorder_level', 5) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Unit Base Cost ($) *</label>
                    <input type="number" name="unit_cost" class="form-control form-control-sm font-monospace" step="0.01" min="0.00" required value="{{ old('unit_cost') }}">
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold text-secondary">Inventory Asset Description (Optional)</label>
                    <textarea name="description" class="form-control form-control-sm" rows="3" placeholder="Specify storage notes or detailed identification marks...">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end mt-4">
                <a href="{{ route('inventory.index') }}" class="btn btn-sm btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-sm btn-brew px-3"><i class="bi bi-save me-1"></i> Register Asset</button>
            </div>
        </form>
    </div>
</div>
@endsection
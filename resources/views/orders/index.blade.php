@extends('layouts.app')
@section('title', 'Orders')
@section('page-title', 'Order Management')

@section('content')
<div class="card">
    <div class="card-header-brew d-flex justify-content-between align-items-center">
        <span><i class="bi bi-receipt me-1 text-warning"></i> Order History Logs</span>
        @if(\App\Services\PermissionService::can('orders.create'))
        <a href="{{ route('orders.create') }}" class="btn btn-brew btn-sm">
            <i class="bi bi-plus-lg me-1"></i> New Order
        </a>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Type</th>
                        <th>Payment</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $o)
                    <tr>
                        <td class="fw-bold text-secondary">#{{ $o->order_id }}</td>
                        <td>{{ $o->cust_first ? ($o->cust_first.' '.$o->cust_last) : 'Walk-In Customer' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $o->order_type }}</span></td>
                        <td><small class="text-muted">{{ $o->payment_method }}</small></td>
                        <td class="font-monospace fw-bold text-brew">${{ number_format($o->total_amount, 2) }}</td>
                        <td><span class="badge bg-success">Success</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No processing order records discovered.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($orders->hasPages())
    <div class="card-footer bg-white text-end">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
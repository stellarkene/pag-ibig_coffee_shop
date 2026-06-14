@extends('layouts.app')
@section('title', 'Customers')
@section('page-title', 'Customers')

@section('content')

<div class="card">
    <div class="card-header-brew d-flex justify-content-between align-items-center">
        <span><i class="bi bi-person-heart me-1 text-warning"></i> All Customers</span>
        @if(\App\Services\PermissionService::can('customers.create'))
        <a href="{{ route('customers.create') }}" class="btn btn-brew btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Customer
        </a>
        @endif
    </div>

    <div class="card-body">
        {{-- Search --}}
        <form method="GET" action="{{ route('customers.index') }}" class="mb-3 d-flex gap-2" style="max-width:400px;">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search by name…" value="{{ request('search') }}">
            <button class="btn btn-brew btn-sm" type="submit"><i class="bi bi-search"></i></button>
            @if(request('search'))
                <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary btn-sm">✕</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td class="text-muted" style="font-size:.78rem;">{{ $customer->customer_id }}</td>
                        <td>{{ $customer->first_name }}</td>
                        <td>{{ $customer->last_name ?? '—' }}</td>
                        <td class="text-end">
                            @if(\App\Services\PermissionService::can('customers.edit'))
                            <a href="{{ route('customers.edit', $customer->customer_id) }}"
                               class="btn btn-sm btn-outline-brew me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endif
                            
                            @if(\App\Services\PermissionService::can('customers.delete'))
                            <form action="{{ route('customers.destroy', $customer->customer_id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete {{ $customer->first_name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            <i class="bi bi-search me-1"></i> No customers found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($customers->hasPages())
    <div class="card-footer bg-white border-top border-light d-flex justify-content-end">
        {{ $customers->links() }}
    </div>
    @endif
</div>

@endsection
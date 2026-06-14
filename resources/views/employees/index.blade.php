@extends('layouts.app')
@section('title', 'Employees')
@section('page-title', 'Employees')

@section('content')

<div class="card">
    <div class="card-header-brew d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people me-1 text-warning"></i> All Employees</span>
        <a href="{{ route('employees.create') }}" class="btn btn-brew btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Employee
        </a>
    </div>

    <div class="card-body">
        {{-- Search --}}
        <form method="GET" action="{{ route('employees.index') }}" class="mb-3 d-flex gap-2" style="max-width:400px;">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search by name, role, phone…" value="{{ request('search') }}">
            <button class="btn btn-brew btn-sm" type="submit"><i class="bi bi-search"></i></button>
            @if(request('search'))
                <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary btn-sm">✕</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Hired</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                    <tr>
                        <td class="text-muted" style="font-size:.78rem;">{{ $emp->employee_id }}</td>
                        <td>
                            <span class="fw-500">{{ $emp->first_name }} {{ $emp->last_name }}</span>
                        </td>
                        <td><span class="badge-role">{{ $emp->role }}</span></td>
                        <td>{{ $emp->phone ?? '—' }}</td>
                        <td>{{ $emp->email ?? '—' }}</td>
                        <td>{{ \Carbon\Carbon::parse($emp->hire_date)->format('M j, Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('employees.edit', $emp->employee_id) }}"
                               class="btn btn-sm btn-outline-brew me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('employees.destroy', $emp->employee_id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete {{ $emp->first_name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-search me-1"></i> No employees found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($employees->hasPages())
    <div class="card-footer bg-white border-top border-light d-flex justify-content-end">
        {{ $employees->links() }}
    </div>
    @endif
</div>

@endsection
@extends('layouts.app')
@section('title', 'Assign Roles')
@section('page-title', 'Assign Employee Roles')

@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.roles.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="mb-0" style="font-family:'Playfair Display',serif;">Employee Role Assignment</h5>
        <p class="text-muted mb-0" style="font-size:.8rem;">Tag each employee with a role to control their permissions.</p>
    </div>
</div>

<div class="card">
    <div class="card-header-brew d-flex flex-wrap gap-2 align-items-center justify-content-between">
        <span><i class="bi bi-person-badge me-1 text-warning"></i> All Employees</span>

        {{-- Filters --}}
        <form method="GET" action="{{ route('admin.employees') }}" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search name or title…" value="{{ request('search') }}" style="max-width:200px;">

            <select name="role_filter" class="form-control form-control-sm" style="max-width:160px;">
                <option value="">All Roles</option>
                @foreach($roles as $r)
                    <option value="{{ $r->role_id }}" {{ request('role_filter') == $r->role_id ? 'selected' : '' }}>
                        {{ $r->name }}
                    </option>
                @endforeach
            </select>

            <button class="btn btn-brew btn-sm" type="submit"><i class="bi bi-search"></i></button>
            @if(request('search') || request('role_filter'))
                <a href="{{ route('admin.employees') }}" class="btn btn-outline-secondary btn-sm">✕</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Employee</th>
                    <th>Job Title</th>
                    <th>Current Role</th>
                    <th>Change Role</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td class="text-muted" style="font-size:.78rem;">{{ $emp->employee_id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-circle-sm">
                                {{ strtoupper(substr($emp->first_name, 0, 1)) }}
                            </div>
                            <span style="font-size:.875rem;font-weight:500;">
                                {{ $emp->first_name }} {{ $emp->last_name }}
                            </span>
                        </div>
                    </td>
                    <td><span class="badge-role">{{ $emp->job_title }}</span></td>
                    <td>
                        @if($emp->role_name)
                            <span class="badge px-2 py-1" style="background:var(--brew-caramel);color:#fff;font-size:.72rem;border-radius:20px;">
                                {{ $emp->role_name }}
                            </span>
                        @else
                            <span class="text-muted" style="font-size:.8rem;">— unassigned —</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.roles.assign') }}" method="POST" class="d-flex gap-2 align-items-center">
                            @csrf
                            <input type="hidden" name="employee_id" value="{{ $emp->employee_id }}">
                            <select name="role_id" class="form-control form-control-sm" style="max-width:160px;">
                                <option value="">— none —</option>
                                @foreach($roles as $r)
                                    <option value="{{ $r->role_id }}" {{ $emp->role_id == $r->role_id ? 'selected' : '' }}>
                                        {{ $r->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button class="btn btn-brew btn-sm" type="submit">
                                <i class="bi bi-check-lg"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        No employees found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($employees->hasPages())
    <div class="card-footer bg-white border-top d-flex justify-content-end">
        {{ $employees->links() }}
    </div>
    @endif
</div>

<style>
    .avatar-circle-sm {
        width: 30px; height: 30px;
        border-radius: 50%;
        background: var(--brew-caramel);
        color: #fff;
        font-size: .75rem;
        font-weight: 700;
        display: grid; place-items: center;
        flex-shrink: 0;
    }
</style>

@endsection
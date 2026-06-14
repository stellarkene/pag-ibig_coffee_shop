@extends('layouts.app')
@section('title', 'Permissions')
@section('page-title', 'Employee Permissions')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0" style="font-family:'Playfair Display',serif;">Per-Employee Permissions</h5>
        <p class="text-muted mb-0" style="font-size:.85rem;">Toggle individual access rights for each employee.</p>
    </div>
    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-person-badge me-1"></i> Role Tags
    </a>
</div>

<div class="card">
    <div class="card-header-brew">
        <i class="bi bi-key me-1 text-warning"></i> All Employees
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Job Title</th>
                    <th>Role Tag</th>
                    <th>Permissions Granted</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $emp)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;border-radius:50%;background:var(--brew-caramel);color:#fff;font-size:.8rem;font-weight:700;display:grid;place-items:center;flex-shrink:0;">
                                {{ strtoupper(substr($emp->first_name, 0, 1)) }}
                            </div>
                            <span style="font-weight:500;font-size:.875rem;">{{ $emp->first_name }} {{ $emp->last_name }}</span>
                        </div>
                    </td>
                    <td><span class="badge-role">{{ $emp->job_title }}</span></td>
                    <td>
                        @if($emp->role_name)
                            @if($emp->role_slug === 'super_admin')
                                <span class="px-2 py-1 rounded-pill" style="background:#2C1A0E;color:#fff;font-size:.72rem;font-weight:600;">{{ $emp->role_name }}</span>
                            @else
                                <span class="px-2 py-1 rounded-pill" style="background:var(--brew-caramel);color:#fff;font-size:.72rem;font-weight:600;">{{ $emp->role_name }}</span>
                            @endif
                        @else
                            <span class="text-muted" style="font-size:.8rem;">unassigned</span>
                        @endif
                    </td>
                    <td>
                        @if($emp->role_slug === 'super_admin')
                            <span style="font-size:.8rem;color:var(--brew-caramel);font-weight:600;">Full Access (always)</span>
                        @else
                            @php $pct = $emp->total_count > 0 ? round(($emp->granted_count / $emp->total_count) * 100) : 0; @endphp
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:6px;border-radius:3px;max-width:120px;">
                                    <div class="progress-bar" style="width:{{ $pct }}%;background:var(--brew-caramel);"></div>
                                </div>
                                <span style="font-size:.78rem;color:#888;">{{ $emp->granted_count }}/{{ $emp->total_count }}</span>
                            </div>
                        @endif
                    </td>
                    <td class="text-end">
                        @if($emp->role_slug !== 'super_admin')
                        <a href="{{ route('admin.permissions.edit', $emp->employee_id) }}" class="btn btn-sm btn-outline-brew">
                            <i class="bi bi-sliders"></i> Edit
                        </a>
                        @else
                        <span class="btn btn-sm btn-outline-secondary disabled"><i class="bi bi-lock"></i></span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Admin — Role Management')
@section('page-title', 'Admin Dashboard')

@section('content')

{{-- Header band --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="mb-0" style="font-family:'Playfair Display',serif;">Role & Permission Management</h4>
        <p class="text-muted mb-0" style="font-size:.85rem;">
            Configure what each role can access across the system.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.employees') }}" class="btn btn-brew btn-sm">
            <i class="bi bi-person-badge me-1"></i> Assign Roles
        </a>
    </div>
</div>

{{-- Stats row --}}
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#2C1A0E,#4A2C17);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $totalRoles }}</div>
                    <div class="stat-label">Total Roles</div>
                </div>
                <i class="bi bi-shield-check"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#C8832A,#A86A1E);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $totalEmployees }}</div>
                    <div class="stat-label">Employees</div>
                </div>
                <i class="bi bi-people"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#5C3D2E,#3B2517);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">13</div>
                    <div class="stat-label">Permission Keys</div>
                </div>
                <i class="bi bi-key"></i>
            </div>
        </div>
    </div>
</div>

{{-- Roles grid --}}
<div class="row g-3">
    @foreach($roles as $role)
    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="fw-700" style="font-size:1rem; font-family:'Playfair Display',serif;">
                                {{ $role->name }}
                            </span>
                            @if($role->is_system)
                                <span class="badge" style="background:var(--brew-cream);color:var(--brew-roast);font-size:.65rem;border:1px solid #EDE5D8;">
                                    System
                                </span>
                            @endif
                        </div>
                        <p class="text-muted mb-0" style="font-size:.8rem;">{{ $role->description }}</p>
                    </div>
                    @if($role->slug !== 'super_admin')
                        <a href="{{ route('admin.roles.edit', $role->role_id) }}"
                           class="btn btn-outline-brew btn-sm ms-2">
                            <i class="bi bi-sliders"></i>
                        </a>
                    @else
                        <span class="btn btn-sm btn-outline-secondary disabled ms-2">
                            <i class="bi bi-lock"></i>
                        </span>
                    @endif
                </div>

                {{-- Permission bar --}}
                @if($role->slug === 'super_admin')
                    <div class="mb-2">
                        <div class="d-flex justify-content-between mb-1" style="font-size:.75rem;">
                            <span class="text-muted">Permissions</span>
                            <span style="color:var(--brew-caramel);font-weight:600;">Full Access</span>
                        </div>
                        <div class="progress" style="height:6px;border-radius:3px;">
                            <div class="progress-bar" style="width:100%;background:var(--brew-caramel);"></div>
                        </div>
                    </div>
                @else
                    @php $pct = $role->total_count > 0 ? round(($role->granted_count / $role->total_count) * 100) : 0; @endphp
                    <div class="mb-2">
                        <div class="d-flex justify-content-between mb-1" style="font-size:.75rem;">
                            <span class="text-muted">Permissions granted</span>
                            <span style="color:var(--brew-caramel);font-weight:600;">{{ $role->granted_count }} / {{ $role->total_count }}</span>
                        </div>
                        <div class="progress" style="height:6px;border-radius:3px;">
                            <div class="progress-bar" style="width:{{ $pct }}%;background:var(--brew-caramel);"></div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection
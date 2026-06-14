@extends('layouts.app')
@section('title', 'Edit Role — ' . $role->name)
@section('page-title', 'Edit Permissions')

@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.roles.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="mb-0" style="font-family:'Playfair Display',serif;">
            {{ $role->name }}
            @if($role->is_system)
                <span class="badge ms-1" style="background:var(--brew-cream);color:var(--brew-roast);font-size:.65rem;border:1px solid #EDE5D8;vertical-align:middle;">System</span>
            @endif
        </h5>
        <p class="text-muted mb-0" style="font-size:.8rem;">{{ $role->description }}</p>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger border-0 rounded-3 mb-3" style="font-size:.85rem;">
        {{ $errors->first() }}
    </div>
@endif

@if($isSuperAdmin)
    <div class="alert border-0 rounded-3 mb-4 d-flex align-items-center gap-2"
         style="background:var(--brew-cream);color:var(--brew-roast);font-size:.875rem;">
        <i class="bi bi-shield-fill-check fs-5" style="color:var(--brew-caramel);"></i>
        <span><strong>Super Admin</strong> always has full access to every permission. These settings cannot be changed.</span>
    </div>
@endif

<div class="row g-4">

    {{-- Permission toggles --}}
    <div class="col-lg-8">
        <form action="{{ route('admin.roles.update', $role->role_id) }}" method="POST" id="permForm">
            @csrf @method('PUT')

            @foreach($permissions as $module => $perms)
            <div class="card mb-3">
                <div class="card-header-brew d-flex align-items-center justify-content-between">
                    <span>
                        @php
                            $icons = ['customers'=>'person-heart','orders'=>'receipt','inventory'=>'box-seam','reports'=>'bar-chart-line'];
                        @endphp
                        <i class="bi bi-{{ $icons[$module] ?? 'lock' }} me-2 text-warning"></i>
                        {{ ucfirst($module) }}
                    </span>
                    @if(!$isSuperAdmin)
                        <button type="button" class="btn btn-outline-secondary btn-sm toggle-all"
                                data-module="{{ $module }}">
                            Toggle All
                        </button>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        @foreach($perms as $perm)
                        <div class="col-sm-6 col-md-3">
                            <label class="perm-tile {{ $isSuperAdmin ? 'perm-tile--locked' : '' }} {{ (!$isSuperAdmin && ($currentPerms[$perm] ?? false)) ? 'perm-tile--on' : '' }}"
                                   data-module="{{ $module }}">
                                <input type="checkbox"
                                       name="permissions[]"
                                       value="{{ $perm }}"
                                       class="perm-cb"
                                       {{ ($isSuperAdmin || ($currentPerms[$perm] ?? false)) ? 'checked' : '' }}
                                       {{ $isSuperAdmin ? 'disabled' : '' }}>
                                <i class="bi bi-check-circle-fill perm-icon-on"></i>
                                <i class="bi bi-circle perm-icon-off"></i>
                                <span>{{ $labels[$perm] }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach

            @if(!$isSuperAdmin)
            <div class="d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-brew">
                    <i class="bi bi-check-lg me-1"></i> Save Permissions
                </button>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
            @endif
        </form>
    </div>

    {{-- Employees on this role --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header-brew">
                <i class="bi bi-people me-1 text-warning"></i>
                Employees with this role
                <span class="ms-1 badge" style="background:var(--brew-caramel);color:#fff;font-size:.7rem;">
                    {{ $employeesOnRole->count() }}
                </span>
            </div>
            <div class="card-body p-0">
                @forelse($employeesOnRole as $emp)
                <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom">
                    <div class="avatar-circle">
                        {{ strtoupper(substr($emp->first_name, 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-size:.875rem;font-weight:500;">
                            {{ $emp->first_name }} {{ $emp->last_name }}
                        </div>
                        <div class="text-muted" style="font-size:.75rem;">{{ $emp->role }}</div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4" style="font-size:.85rem;">
                    <i class="bi bi-person-x d-block fs-3 mb-1"></i>
                    No employees assigned.
                </div>
                @endforelse
            </div>
            @if($employeesOnRole->count())
            <div class="card-footer bg-white border-top" style="font-size:.75rem;color:#888;">
                Go to <a href="{{ route('admin.employees') }}">Assign Roles</a> to modify.
            </div>
            @endif
        </div>
    </div>

</div>

<style>
    .perm-tile {
        display: flex;
        align-items: center;
        gap: .5rem;
        padding: .55rem .75rem;
        border: 1.5px solid #EDE5D8;
        border-radius: 8px;
        font-size: .8rem;
        font-weight: 500;
        cursor: pointer;
        background: #fff;
        color: #888;
        transition: all .15s;
        user-select: none;
        width: 100%;
    }

    .perm-tile input { display: none; }

    .perm-icon-on  { color: var(--brew-caramel); display: none; }
    .perm-icon-off { color: #ccc; display: block; }

    .perm-tile--on {
        border-color: var(--brew-caramel);
        background: #FFF8EF;
        color: var(--brew-roast);
    }

    .perm-tile--on .perm-icon-on  { display: block; }
    .perm-tile--on .perm-icon-off { display: none; }

    .perm-tile--locked {
        opacity: .65;
        cursor: default;
        border-color: var(--brew-caramel);
        background: #FFF8EF;
        color: var(--brew-roast);
    }

    .avatar-circle {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: var(--brew-caramel);
        color: #fff;
        font-size: .8rem;
        font-weight: 700;
        display: grid; place-items: center;
        flex-shrink: 0;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Click tile to toggle
    document.querySelectorAll('.perm-tile:not(.perm-tile--locked)').forEach(function (tile) {
        tile.addEventListener('click', function () {
            const cb = tile.querySelector('.perm-cb');
            cb.checked = !cb.checked;
            tile.classList.toggle('perm-tile--on', cb.checked);
        });
    });

    // Toggle All per module
    document.querySelectorAll('.toggle-all').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const module = btn.dataset.module;
            const tiles  = document.querySelectorAll(`.perm-tile[data-module="${module}"]:not(.perm-tile--locked)`);
            const allOn  = [...tiles].every(t => t.classList.contains('perm-tile--on'));

            tiles.forEach(function (tile) {
                const cb = tile.querySelector('.perm-cb');
                cb.checked = !allOn;
                tile.classList.toggle('perm-tile--on', !allOn);
            });
        });
    });
});
</script>

@endsection
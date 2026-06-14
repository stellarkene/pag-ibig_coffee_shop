@extends('layouts.app')

@section('title', 'Edit Permissions — Pag-Ibig Cafe')
@section('page-title', 'Manage Permissions')

@section('content')
<div class="container-fluid p-0">
    
    {{-- Header Action Area --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="h4 mb-1" style="color: var(--brew-espresso); font-family: 'Playfair Display', serif;">
                Permissions Configuration
            </h3>
            <p class="text-muted small mb-0">
                Updating access control for 
                <strong class="text-dark">{{ $employee->first_name }} {{ $employee->last_name }}</strong> 
                <span class="badge badge-role ms-2">
                    <i class="bi bi-person-badge me-1"></i>{{ $employee->role ?? 'Staff Member' }}
                </span>
            </p>
        </div>
        <a href="{{ route('employees.index') }}" class="btn btn-outline-brew btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Back to Employees
        </a>
    </div>

    {{-- Super Admin Notice --}}
    @if($isSuperAdmin)
        <div class="alert alert-warning border-0 shadow-sm mb-4 d-flex align-items-center" role="alert" style="background-color: #FFF9E6; color: #664D03;">
            <i class="bi bi-shield-lock-fill me-3 fs-4 text-warning"></i>
            <div>
                <strong>Notice: Super Admin Status</strong><br>
                This employee has full administrative bypass. Modifying fine-grained permissions below will not restrict their system access unless their high-level role profile is altered.
            </div>
        </div>
    @endif

    {{-- Error Handling Feedback --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li><i class="bi bi-exclamation-circle me-1"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Core Form Element --}}
    <form action="{{ route('admin.permissions.update', $employee->employee_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header-brew d-flex justify-content-between align-items-center py-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-sliders2-vertical text-muted"></i>
                    <span>System Module Permissions</span>
                </div>
                {{-- Select All Utility Toggle --}}
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" id="selectAllPermissions" style="cursor: pointer;">
                    <label class="form-check-label text-muted small user-select-none" for="selectAllPermissions" style="cursor: pointer;">
                        Toggle All
                    </label>
                </div>
            </div>
            
            <div class="card-body bg-white p-4">
                <div class="row g-3">
                    {{-- Loop through the global systems permission registry --}}
                    {{-- Outer Loop: Loops through the categories (e.g., 'Management', 'Overview') --}}
                    @foreach($permissions as $category => $subPermissions)
                        <div class="col-12 mt-4 mb-2">
                            <h5 class="small text-uppercase fw-bold text-muted tracking-wider" style="letter-spacing: 0.08em;">
                                <i class="bi bi-folder2-open me-2 text-warning"></i>{{ ucwords(str_replace(['.', '_'], ' ', $category)) }} Module
                            </h5>
                        </div>

                        {{-- Inner Loop: Loops through the actual permission strings inside that category --}}
                        @foreach($subPermissions as $permissionString)
                            <div class="col-md-4 col-sm-6 mb-3">
                                <div class="p-3 border rounded h-100 transition-all card-permission-box" style="border-color: #EDE5D8 !important; background-color: var(--brew-surface);">
                                    <div class="form-check d-flex align-items-start gap-2 ps-0">
                                        
                                        {{-- Since $permissionString is a clean string (e.g., 'employees.view'), we use it directly --}}
                                        <input class="form-check-input permission-checkbox ms-0 mt-1" 
                                            type="checkbox" 
                                            name="permissions[]" 
                                            value="{{ $permissionString }}" 
                                            id="perm_{{ Str::slug($permissionString) }}"
                                            style="cursor: pointer; width: 1.15rem; height: 1.15rem;"
                                            {{ in_array($permissionString, $currentPerms) ? 'checked' : '' }}>
                                        
                                        <div style="margin-left: 0.25rem;">
                                            <label class="form-check-label fw-semibold text-dark mb-1 user-select-none" for="perm_{{ Str::slug($permissionString) }}" style="cursor: pointer; font-size: 0.9rem;">
                                                {{ $labels[$permissionString] ?? ucwords(str_replace(['.', '_'], ' ', $permissionString)) }}
                                            </label>
                                            <div class="text-muted font-monospace text-lowercase" style="font-size: 0.72rem; letter-spacing: -0.02em;">
                                                {{ $permissionString }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>

            {{-- Form Submission Actions Bar --}}
            <div class="card-footer bg-light border-top p-3 d-flex justify-content-end gap-2" style="border-color: #EDE5D8 !important;">
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-light px-4 btn-sm border text-muted">
                    Cancel
                </a>
                <button type="submit" class="btn btn-brew px-4 btn-sm d-flex align-items-center gap-2 shadow-sm">
                    <i class="bi bi-check2-circle"></i> Update Authorization Matrix
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Helper JavaScript functionality --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAllToggle = document.getElementById('selectAllPermissions');
        const checkboxes = document.querySelectorAll('.permission-checkbox');

        // Check if all checkboxes are already ticked on system load
        const updateToggleState = () => {
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            selectAllToggle.checked = allChecked;
        };

        if (selectAllToggle) {
            selectAllToggle.addEventListener('change', function () {
                checkboxes.forEach(cb => {
                    cb.checked = selectAllToggle.checked;
                });
            });

            checkboxes.forEach(cb => {
                cb.addEventListener('change', updateToggleState);
            });

            // Initial check evaluation loop
            updateToggleState();
        }
    });
</script>
@endsection
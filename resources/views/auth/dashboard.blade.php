@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="row g-3 mb-4">
    {{-- Stat cards --}}
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #2C1A0E, #4A2C17);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ number_format($employeeCount) }}</div>
                    <div class="stat-label">Employees</div>
                </div>
                <i class="bi bi-people-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #C8832A, #A86A1E);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ number_format($customerCount) }}</div>
                    <div class="stat-label">Customers</div>
                </div>
                <i class="bi bi-person-heart"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #5C3D2E, #3B2517);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ number_format($orderCount) }}</div>
                    <div class="stat-label">Total Orders</div>
                </div>
                <i class="bi bi-receipt"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #7B5E3A, #5A3E22);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">₱{{ number_format($revenue, 0) }}</div>
                    <div class="stat-label">Total Revenue</div>
                </div>
                <i class="bi bi-cash-coin"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header-brew">
                <i class="bi bi-people me-1 text-warning"></i> Quick Links
            </div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="{{ route('employees.create') }}" class="btn btn-brew">
                    <i class="bi bi-person-plus me-1"></i> Add New Employee
                </a>
                <a href="{{ route('customers.create') }}" class="btn btn-outline-brew">
                    <i class="bi bi-person-add me-1"></i> Add New Customer
                </a>
                <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-list-ul me-1"></i> View All Employees
                </a>
                <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-list-ul me-1"></i> View All Customers
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header-brew">
                <i class="bi bi-person-badge me-1 text-warning"></i> Logged In As
            </div>
            <div class="card-body">
                <p class="mb-1" style="font-size:1.5rem; font-family:'Playfair Display',serif; font-weight:600;">
                    {{ session('employee.first_name') }} {{ session('employee.last_name') }}
                </p>
                <span class="badge-role">{{ session('employee.role') }}</span>
                <p class="text-muted mt-3 mb-0" style="font-size:.85rem;">
                    <i class="bi bi-calendar-check me-1"></i> {{ now()->format('l, F j, Y') }}
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pag-Ibig Cafe') — Coffee Shop</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --brew-espresso:  #2C1A0E;
            --brew-roast:     #4A2C17;
            --brew-caramel:   #C8832A;
            --brew-cream:     #F5ECD7;
            --brew-latte:     #D4A96A;
            --brew-surface:   #FDF8F2;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--brew-surface);
            color: var(--brew-espresso);
        }

        /* ── Sidebar ── */
        #sidebar {
            width: 250px;
            min-height: 100vh;
            background: var(--brew-espresso);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            transition: width .25s ease;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .sidebar-brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            color: var(--brew-caramel);
            margin: 0;
            letter-spacing: .02em;
        }

        .sidebar-brand small {
            color: rgba(255,255,255,.4);
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: .12em;
        }

        .sidebar-nav {
            padding: .75rem 0;
            flex: 1;
        }

        .sidebar-nav .nav-label {
            color: rgba(255,255,255,.3);
            font-size: .65rem;
            text-transform: uppercase;
            letter-spacing: .14em;
            padding: .75rem 1.25rem .25rem;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .65rem 1.25rem;
            color: rgba(255,255,255,.65);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: all .15s;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            color: #fff;
            background: rgba(255,255,255,.06);
            border-left-color: var(--brew-caramel);
        }

        .sidebar-nav a i {
            font-size: 1rem;
            width: 1.2rem;
            text-align: center;
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,.08);
            font-size: .8rem;
            color: rgba(255,255,255,.4);
        }

        .sidebar-footer strong {
            color: rgba(255,255,255,.75);
            display: block;
        }

        /* ── Main content ── */
        #main {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #EDE5D8;
            padding: .75rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .topbar .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--brew-espresso);
            margin: 0;
        }

        .content-area {
            padding: 2rem 1.75rem;
            flex: 1;
        }

        /* ── Components ── */
        .btn-brew {
            background: var(--brew-caramel);
            color: #fff;
            border: none;
            font-weight: 500;
        }
        .btn-brew:hover { background: var(--brew-roast); color: #fff; }

        .btn-outline-brew {
            border: 1.5px solid var(--brew-caramel);
            color: var(--brew-caramel);
            background: transparent;
            font-weight: 500;
        }
        .btn-outline-brew:hover { background: var(--brew-caramel); color: #fff; }

        .card {
            border: 1px solid #EDE5D8;
            border-radius: 10px;
            box-shadow: 0 1px 4px rgba(44,26,14,.06);
        }

        .card-header-brew {
            background: #fff;
            border-bottom: 1px solid #EDE5D8;
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: .95rem;
            color: var(--brew-espresso);
            border-radius: 10px 10px 0 0 !important;
        }

        .table th {
            background: var(--brew-cream);
            color: var(--brew-roast);
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            border-bottom: 2px solid #EDE5D8;
            font-weight: 600;
        }

        .table td { vertical-align: middle; font-size: .875rem; }

        .badge-role {
            background: var(--brew-cream);
            color: var(--brew-roast);
            font-size: .72rem;
            font-weight: 600;
            padding: .3em .65em;
            border-radius: 20px;
            border: 1px solid #EDE5D8;
        }

        .stat-card {
            border-radius: 10px;
            padding: 1.25rem 1.5rem;
            color: #fff;
        }

        .stat-card .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
        }

        .stat-card .stat-label {
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            opacity: .8;
            margin-top: .3rem;
        }

        .stat-card i { font-size: 1.6rem; opacity: .5; }
    </style>
</head>
<body>

{{-- Sidebar --}}
<div id="sidebar">
    <div class="sidebar-brand">
        <h1><i class="bi bi-cup-hot-fill me-1"></i> Pag-Ibig Cafe</h1>
        <small>Staff Portal</small>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Overview</div>
        {{-- 📊 Custom Session Permission Check --}}
        @if(\App\Services\PermissionService::can('reports.view'))
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        @endif

        <div class="nav-label">Management</div>
        
        {{-- 🛒 POS / Orders Module --}}
        @if(\App\Services\PermissionService::can('orders.view') || \App\Services\PermissionService::can('orders.create'))
        <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">
            <i class="bi bi-cart"></i> Orders / POS
        </a>
        @endif

        {{-- 📦 Inventory Module --}}
        @if(\App\Services\PermissionService::can('inventory.view'))
        <a href="{{ route('inventory.index') }}" class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Inventory Stock
        </a>
        @endif

        {{-- 👥 Employees Module --}}
        @if(\App\Services\PermissionService::can('employees.view'))
        <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('employees.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Employees
        </a>
        @endif

        {{-- 💝 Customers Module --}}
        @if(\App\Services\PermissionService::can('customers.view'))
        <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <i class="bi bi-person-heart"></i> Customers
        </a>
        @endif

        @php $isSuperAdmin = session('employee.role_slug') === 'super_admin'; @endphp
        @php $isAdmin      = in_array(session('employee.role_slug'), ['super_admin','admin']); @endphp

        @if($isAdmin)
        <div class="nav-label">Admin</div>
        @endif

        @if($isSuperAdmin)
        <a href="{{ route('admin.roles.index') }}" class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
            <i class="bi bi-shield-check"></i> Roles & Permissions
        </a>
        @endif

        @if($isAdmin)
        <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('admin.employees') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i> Assign Roles
        </a>
        @endif

        {{-- 📝 Audit Logs Module --}}
        @if(\App\Services\PermissionService::can('audit_logs.view'))
        <a href="{{ route('admin.audit.index') }}" class="{{ request()->routeIs('admin.audit.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i> Audit Logs
        </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <strong>{{ session('employee.first_name') }} {{ session('employee.last_name') }}</strong>
        <span class="d-block text-muted small" style="font-size: 0.8rem;">{{ session('employee.role') }}</span>
        <form action="{{ route('logout') }}" method="POST" class="mt-2">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light w-100">
                <i class="bi bi-box-arrow-left me-1"></i> Log Out
            </button>
        </form>
    </div>
</div>

{{-- Main --}}
<div id="main">
    <div class="topbar">
        <h2 class="page-title">@yield('page-title', 'Dashboard')</h2>
        <span class="text-muted" style="font-size:.8rem;">
            <i class="bi bi-clock me-1"></i>{{ now()->format('D, M j Y') }}
        </span>
    </div>

    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
@extends('layouts.app')
@section('title', 'Audit Logs')
@section('page-title', 'Audit Logs')

@section('content')

{{-- Summary stat cards (last 24h) --}}
<div class="row g-3 mb-4">
    @php
        $stats = [
            ['label' => 'Events (24h)',    'value' => $last24->total,        'icon' => 'clock-history',    'color' => '#2C1A0E,#4A2C17'],
            ['label' => 'Logins',          'value' => $last24->logins,       'icon' => 'box-arrow-in-right','color' => '#1a6e3c,#145c30'],
            ['label' => 'Failed Logins',   'value' => $last24->failed_logins,'icon' => 'exclamation-triangle','color' => '#a84c10,#8a3c0c'],
            ['label' => 'Data Changes',    'value' => $last24->mutations,    'icon' => 'pencil-square',    'color' => '#C8832A,#A86A1E'],
            ['label' => 'Access Denied',   'value' => $last24->denied,       'icon' => 'slash-circle',     'color' => '#7B1D1D,#5C1515'],
        ];
    @endphp
    @foreach($stats as $s)
    <div class="col-6 col-xl">
        <div class="stat-card" style="background:linear-gradient(135deg,{{ $s['color'] }});">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ number_format($s['value']) }}</div>
                    <div class="stat-label">{{ $s['label'] }}</div>
                </div>
                <i class="bi bi-{{ $s['icon'] }}"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Filters --}}
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('admin.audit.index') }}" class="row g-2 align-items-end">
            <div class="col-sm-6 col-md-3 col-xl-2">
                <label class="form-label mb-1" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:#4A2C17;">Employee</label>
                <select name="employee_id" class="form-control form-control-sm">
                    <option value="">All employees</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->employee_id }}" {{ request('employee_id') == $emp->employee_id ? 'selected' : '' }}>
                            {{ $emp->first_name }} {{ $emp->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-2 col-xl-2">
                <label class="form-label mb-1" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:#4A2C17;">Event</label>
                <select name="event_type" class="form-control form-control-sm">
                    <option value="">All events</option>
                    @foreach($eventTypes as $et)
                        <option value="{{ $et }}" {{ request('event_type') == $et ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $et)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-2 col-xl-2">
                <label class="form-label mb-1" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:#4A2C17;">Module</label>
                <select name="module" class="form-control form-control-sm">
                    <option value="">All modules</option>
                    @foreach($modules as $mod)
                        <option value="{{ $mod }}" {{ request('module') == $mod ? 'selected' : '' }}>
                            {{ ucfirst($mod) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-2 col-xl-2">
                <label class="form-label mb-1" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:#4A2C17;">From</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-sm-6 col-md-2 col-xl-2">
                <label class="form-label mb-1" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:#4A2C17;">To</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-sm-6 col-md-3 col-xl-2">
                <label class="form-label mb-1" style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:#4A2C17;">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Description…" value="{{ request('search') }}">
            </div>
            <div class="col-auto d-flex gap-2">
                <button class="btn btn-brew btn-sm" type="submit"><i class="bi bi-search"></i></button>
                @if(request()->hasAny(['employee_id','event_type','module','date_from','date_to','search']))
                    <a href="{{ route('admin.audit.index') }}" class="btn btn-outline-secondary btn-sm">✕ Clear</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Log table --}}
<div class="card">
    <div class="card-header-brew d-flex justify-content-between align-items-center">
        <span><i class="bi bi-journal-text me-1 text-warning"></i> Activity Log</span>
        <span class="text-muted" style="font-size:.8rem;">{{ number_format($logs->total()) }} entries</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>When</th>
                    <th>Employee</th>
                    <th>Event</th>
                    <th>Module</th>
                    <th>Description</th>
                    <th>IP</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td class="text-muted" style="font-size:.75rem;">{{ $log->id }}</td>
                    <td style="font-size:.78rem;white-space:nowrap;">
                        {{ \Carbon\Carbon::parse($log->created_at)->format('M j, Y') }}<br>
                        <span class="text-muted">{{ \Carbon\Carbon::parse($log->created_at)->format('g:i A') }}</span>
                    </td>
                    <td style="font-size:.82rem;">
                        @if(trim($log->employee_name))
                            <span class="fw-500">{{ trim($log->employee_name) }}</span><br>
                            <span class="text-muted" style="font-size:.72rem;">{{ $log->employee_job }}</span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $badges = [
                                'login'             => ['bg' => '#d1fae5', 'color' => '#065f46', 'icon' => 'box-arrow-in-right'],
                                'logout'            => ['bg' => '#e0f2fe', 'color' => '#0369a1', 'icon' => 'box-arrow-left'],
                                'login_failed'      => ['bg' => '#fee2e2', 'color' => '#991b1b', 'icon' => 'x-circle'],
                                'create'            => ['bg' => '#fef9c3', 'color' => '#854d0e', 'icon' => 'plus-circle'],
                                'update'            => ['bg' => '#ede9fe', 'color' => '#5b21b6', 'icon' => 'pencil'],
                                'delete'            => ['bg' => '#fee2e2', 'color' => '#991b1b', 'icon' => 'trash'],
                                'permission_change' => ['bg' => '#fce7f3', 'color' => '#9d174d', 'icon' => 'shield-check'],
                                'access_denied'     => ['bg' => '#ffedd5', 'color' => '#9a3412', 'icon' => 'slash-circle'],
                            ];
                            $b = $badges[$log->event_type] ?? ['bg' => '#f3f4f6', 'color' => '#374151', 'icon' => 'circle'];
                        @endphp
                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill"
                              style="background:{{ $b['bg'] }};color:{{ $b['color'] }};font-size:.7rem;font-weight:600;">
                            <i class="bi bi-{{ $b['icon'] }}"></i>
                            {{ ucfirst(str_replace('_', ' ', $log->event_type)) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge-role" style="font-size:.7rem;">{{ ucfirst($log->module) }}</span>
                    </td>
                    <td style="font-size:.82rem;max-width:280px;" class="text-truncate">
                        {{ $log->description }}
                    </td>
                    <td style="font-size:.75rem;color:#aaa;white-space:nowrap;">{{ $log->ip_address }}</td>
                    <td>
                        @if($log->metadata)
                        <a href="{{ route('admin.audit.show', $log->id) }}"
                           class="btn btn-sm btn-outline-secondary" title="View details">
                            <i class="bi bi-eye"></i>
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        <i class="bi bi-journal-x d-block fs-2 mb-2"></i>
                        No log entries found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
    <div class="card-footer bg-white border-top d-flex justify-content-end">
        {{ $logs->links() }}
    </div>
    @endif
</div>

@endsection
@extends('layouts.app')
@section('title', 'Log Entry #' . $log->id)
@section('page-title', 'Log Entry Detail')

@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.audit.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="mb-0" style="font-family:'Playfair Display',serif;">Entry #{{ $log->id }}</h5>
        <p class="text-muted mb-0" style="font-size:.8rem;">
            {{ \Carbon\Carbon::parse($log->created_at)->format('l, F j, Y — g:i:s A') }}
        </p>
    </div>
</div>

<div class="row g-4">

    {{-- Main details --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header-brew"><i class="bi bi-info-circle me-1 text-warning"></i> Event Details</div>
            <div class="card-body">
                <table class="table table-sm mb-0" style="font-size:.875rem;">
                    <tbody>
                        <tr>
                            <th style="width:140px;color:#4A2C17;">Event Type</th>
                            <td>
                                @php
                                    $badges = [
                                        'login'             => ['bg' => '#d1fae5','color' => '#065f46','icon' => 'box-arrow-in-right'],
                                        'logout'            => ['bg' => '#e0f2fe','color' => '#0369a1','icon' => 'box-arrow-left'],
                                        'login_failed'      => ['bg' => '#fee2e2','color' => '#991b1b','icon' => 'x-circle'],
                                        'create'            => ['bg' => '#fef9c3','color' => '#854d0e','icon' => 'plus-circle'],
                                        'update'            => ['bg' => '#ede9fe','color' => '#5b21b6','icon' => 'pencil'],
                                        'delete'            => ['bg' => '#fee2e2','color' => '#991b1b','icon' => 'trash'],
                                        'permission_change' => ['bg' => '#fce7f3','color' => '#9d174d','icon' => 'shield-check'],
                                        'access_denied'     => ['bg' => '#ffedd5','color' => '#9a3412','icon' => 'slash-circle'],
                                    ];
                                    $b = $badges[$log->event_type] ?? ['bg' => '#f3f4f6','color' => '#374151','icon' => 'circle'];
                                @endphp
                                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill"
                                      style="background:{{ $b['bg'] }};color:{{ $b['color'] }};font-size:.75rem;font-weight:600;">
                                    <i class="bi bi-{{ $b['icon'] }}"></i>
                                    {{ ucfirst(str_replace('_', ' ', $log->event_type)) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th style="color:#4A2C17;">Module</th>
                            <td><span class="badge-role">{{ ucfirst($log->module) }}</span></td>
                        </tr>
                        <tr>
                            <th style="color:#4A2C17;">Description</th>
                            <td>{{ $log->description }}</td>
                        </tr>
                        <tr>
                            <th style="color:#4A2C17;">IP Address</th>
                            <td><code>{{ $log->ip_address ?? '—' }}</code></td>
                        </tr>
                        <tr>
                            <th style="color:#4A2C17;">User Agent</th>
                            <td style="font-size:.78rem;color:#888;">{{ $log->user_agent ?? '—' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Metadata --}}
        @if($metadata)
        <div class="card mt-3">
            <div class="card-header-brew"><i class="bi bi-code-slash me-1 text-warning"></i> Change Data</div>
            <div class="card-body p-0">

                {{-- permission_change: added / removed --}}
                @if($log->event_type === 'permission_change')
                    @if(!empty($metadata['added']))
                    <div class="p-3 border-bottom">
                        <div class="mb-2" style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#065f46;">
                            <i class="bi bi-plus-circle me-1"></i> Permissions Added
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($metadata['added'] as $p)
                                <span class="px-2 py-1 rounded" style="background:#d1fae5;color:#065f46;font-size:.75rem;">{{ $p }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @if(!empty($metadata['removed']))
                    <div class="p-3">
                        <div class="mb-2" style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#991b1b;">
                            <i class="bi bi-dash-circle me-1"></i> Permissions Removed
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($metadata['removed'] as $p)
                                <span class="px-2 py-1 rounded" style="background:#fee2e2;color:#991b1b;font-size:.75rem;">{{ $p }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                {{-- update: before / after --}}
                @elseif($log->event_type === 'update' && isset($metadata['before'], $metadata['after']))
                    <div class="p-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-2" style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#5b21b6;">Before</div>
                                @foreach($metadata['before'] as $k => $v)
                                <div class="d-flex gap-2 mb-1" style="font-size:.8rem;">
                                    <span style="color:#888;min-width:100px;">{{ $k }}</span>
                                    <span>{{ is_array($v) ? json_encode($v) : $v }}</span>
                                </div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                <div class="mb-2" style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#065f46;">After</div>
                                @foreach($metadata['after'] as $k => $v)
                                <div class="d-flex gap-2 mb-1" style="font-size:.8rem;">
                                    <span style="color:#888;min-width:100px;">{{ $k }}</span>
                                    <span>{{ is_array($v) ? json_encode($v) : $v }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                {{-- other: raw JSON --}}
                @else
                    <pre class="m-0 p-3" style="font-size:.78rem;background:#fafaf9;border-radius:0 0 10px 10px;overflow-x:auto;">{{ json_encode($metadata, JSON_PRETTY_PRINT) }}</pre>
                @endif

            </div>
        </div>
        @endif
    </div>

    {{-- Employee sidebar --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header-brew"><i class="bi bi-person me-1 text-warning"></i> Performed By</div>
            <div class="card-body">
                @if(trim($log->employee_name))
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:48px;height:48px;border-radius:50%;background:var(--brew-caramel);color:#fff;font-size:1.1rem;font-weight:700;display:grid;place-items:center;flex-shrink:0;">
                        {{ strtoupper(substr(trim($log->employee_name), 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:600;">{{ trim($log->employee_name) }}</div>
                        <div class="text-muted" style="font-size:.8rem;">{{ $log->employee_job }}</div>
                    </div>
                </div>
                @if($log->employee_email)
                <div style="font-size:.82rem;color:#888;">
                    <i class="bi bi-envelope me-1"></i> {{ $log->employee_email }}
                </div>
                @endif
                @else
                <p class="text-muted mb-0" style="font-size:.85rem;">
                    <i class="bi bi-person-x me-1"></i> Unauthenticated / system event
                </p>
                @endif
            </div>
        </div>
    </div>

</div>

@endsection
@extends('layouts.app')
@section('title', 'Dashboard — Project Approval')

@section('content')
@php $crumbs = ['Dashboard' => '#']; @endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Overview of all project submissions</p>
    </div>
</div>

{{-- Pending Alert Banner --}}
@if($pendingCount > 0)
<div class="alert alert-warning">
    <div class="alert-content">
        <i data-lucide="alert-triangle" style="width:16px;height:16px"></i>
        <span>You have <strong>{{ $pendingCount }}</strong> project(s) awaiting your approval.</span>
    </div>
    <a href="{{ route('admin.projects.index', ['status' => 'pending']) }}" class="btn btn-warning btn-sm">
        Review Now <i data-lucide="arrow-right" style="width:14px;height:14px"></i>
    </a>
</div>
@endif

{{-- Stat Cards --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i data-lucide="folder" style="width:20px;height:20px"></i>
        </div>
        <div class="stat-count">{{ $stats['total'] }}</div>
        <div class="stat-label">Total Submitted</div>
        <span class="stat-pill">100% base</span>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef3c7;color:var(--color-warning)">
            <i data-lucide="clock" style="width:20px;height:20px"></i>
        </div>
        <div class="stat-count">{{ $stats['pending'] }}</div>
        <div class="stat-label">Pending Review</div>
        <span class="stat-pill">{{ $stats['pending_pct'] }} of all</span>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dcfce7;color:var(--color-success)">
            <i data-lucide="check-circle" style="width:20px;height:20px"></i>
        </div>
        <div class="stat-count">{{ $stats['approved'] }}</div>
        <div class="stat-label">Approved</div>
        <span class="stat-pill">{{ $stats['approved_pct'] }} of all</span>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fee2e2;color:var(--color-danger)">
            <i data-lucide="x-circle" style="width:20px;height:20px"></i>
        </div>
        <div class="stat-count">{{ $stats['rejected'] }}</div>
        <div class="stat-label">Rejected</div>
        <span class="stat-pill">{{ $stats['rejected_pct'] }} of all</span>
    </div>
</div>

{{-- Chart + Activity --}}
<div class="chart-grid mb-24">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Project Status Distribution</span>
        </div>
        <div class="card-body">
            <div class="chart-wrap">
                <canvas id="statusChart" height="260"></canvas>
            </div>
            <div class="chart-legend">
                <div class="chart-legend-item">
                    <div class="chart-legend-dot" style="background:#9ca3af"></div>
                    Draft ({{ $chartData['draft'] }})
                </div>
                <div class="chart-legend-item">
                    <div class="chart-legend-dot" style="background:#d97706"></div>
                    Pending ({{ $chartData['pending'] }})
                </div>
                <div class="chart-legend-item">
                    <div class="chart-legend-dot" style="background:#16a34a"></div>
                    Approved ({{ $chartData['approved'] }})
                </div>
                <div class="chart-legend-item">
                    <div class="chart-legend-dot" style="background:#dc2626"></div>
                    Rejected ({{ $chartData['rejected'] }})
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Activity</span>
        </div>
        <div class="card-body" style="max-height:340px;overflow-y:auto;padding:0">
            @forelse($recentActivity as $log)
            <div class="activity-item" style="padding:10px 16px">
                <div class="activity-icon">
                    @if(str_contains($log->action, 'approved'))
                        <i data-lucide="check" style="width:14px;height:14px;color:var(--color-success)"></i>
                    @elseif(str_contains($log->action, 'rejected'))
                        <i data-lucide="x" style="width:14px;height:14px;color:var(--color-danger)"></i>
                    @elseif(str_contains($log->action, 'submitted'))
                        <i data-lucide="send" style="width:14px;height:14px"></i>
                    @else
                        <i data-lucide="activity" style="width:14px;height:14px"></i>
                    @endif
                </div>
                <div style="flex:1;min-width:0">
                    <div class="activity-text">{{ $log->action_label }}</div>
                    <div class="activity-time">
                        {{ $log->user?->name ?? 'System' }} · {{ $log->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>
            @empty
            <div style="padding:20px;text-align:center;color:var(--color-text-muted);font-size:13px">
                No recent activity
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Recent Projects --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">Recent Projects</span>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary btn-sm">View All</a>
    </div>
    <div class="table-wrap" style="border:none;border-radius:0">
        <table>
            <thead>
                <tr>
                    <th>Project Name</th>
                    <th>Submitter</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th>Last Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentProjects as $project)
                <tr>
                    <td>
                        <a href="{{ route('admin.projects.show', $project->id) }}" class="table-link">
                            {{ $project->title }}
                        </a>
                    </td>
                    <td>
                        <span style="font-size:13px">{{ $project->user?->name }}</span><br>
                        <span class="text-muted text-xs">{{ $project->user?->email }}</span>
                    </td>
                    <td class="text-muted text-sm">
                        {{ $project->submitted_at ? $project->submitted_at->format('M j, Y') : '—' }}
                    </td>
                    <td>
                        <span class="badge badge-{{ $project->status }}">{{ ucfirst($project->status) }}</span>
                    </td>
                    <td class="text-muted text-sm">{{ $project->updated_at->format('M j, Y') }}</td>
                    <td>
                        <div class="table-actions">
                            <a href="{{ route('admin.projects.show', $project->id) }}" class="btn-icon btn-icon-accent" title="View">
                                <i data-lucide="eye" style="width:15px;height:15px"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="table-empty">
                            <i data-lucide="folder-open" style="width:28px;height:28px"></i>
                            <p>No projects yet</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('statusChart');
if (ctx) {
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Draft', 'Pending', 'Approved', 'Rejected'],
            datasets: [{
                data: [
                    {{ $chartData['draft'] }},
                    {{ $chartData['pending'] }},
                    {{ $chartData['approved'] }},
                    {{ $chartData['rejected'] }}
                ],
                backgroundColor: ['#9ca3af','#d97706','#16a34a','#dc2626'],
                borderWidth: 0,
                hoverOffset: 4,
            }]
        },
        options: {
            cutout: '68%',
            plugins: { legend: { display: false } },
            maintainAspectRatio: true,
        }
    });
}
</script>
@endpush

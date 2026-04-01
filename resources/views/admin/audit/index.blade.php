@extends('layouts.app')
@section('title', 'Audit Logs — Project Approval')

@section('content')
@php $crumbs = ['Dashboard' => route('admin.dashboard'), 'Audit Logs' => '#']; @endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Audit Logs</h1>
        <p class="page-subtitle">Complete activity history across all projects and users</p>
    </div>
    <a href="{{ route('admin.audit.export', request()->query()) }}" class="btn btn-secondary btn-sm">
        <i data-lucide="download" style="width:14px;height:14px"></i> Export CSV
    </a>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.audit.index') }}">
    <div class="filter-bar">
        <select name="action" class="form-control" style="width:200px">
            <option value="">All Actions</option>
            @foreach($actions as $action)
                <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>
                    {{ ucwords(str_replace('_', ' ', $action)) }}
                </option>
            @endforeach
        </select>

        <div class="input-icon-wrap" style="width:180px">
            <i data-lucide="user" style="width:15px;height:15px" class="input-icon"></i>
            <input type="text" name="user" class="form-control" placeholder="Filter by user..."
                value="{{ request('user') }}">
        </div>

        <input type="date" name="date_from" class="form-control" style="width:150px"
            value="{{ request('date_from') }}">
        <input type="date" name="date_to" class="form-control" style="width:150px"
            value="{{ request('date_to') }}">

        <button type="submit" class="btn btn-primary btn-sm">
            <i data-lucide="filter" style="width:14px;height:14px"></i> Apply
        </button>
        <a href="{{ route('admin.audit.index') }}" class="btn btn-secondary btn-sm">
            <i data-lucide="x" style="width:14px;height:14px"></i> Reset
        </a>
    </div>
</form>

<div class="card">
    <div class="table-wrap" style="border:none;border-radius:0">
        <table>
            <thead>
                <tr>
                    <th style="width:60px">#</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Project</th>
                    <th>Description</th>
                    <th>IP Address</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td class="text-muted text-sm">{{ $log->id }}</td>
                    <td class="text-sm">{{ $log->user?->name ?? 'System' }}</td>
                    <td>
                        <span class="audit-action-badge {{ $log->action_type }}">
                            {{ $log->action_label }}
                        </span>
                    </td>
                    <td>
                        @if($log->project && $log->project->id)
                            <a href="{{ route('admin.projects.show', $log->project->id) }}" class="table-link text-sm">
                                {{ Str::limit($log->project->title, 30) }}
                            </a>
                        @else
                            <span class="text-muted text-sm">—</span>
                        @endif
                    </td>
                    <td class="text-muted text-sm" style="max-width:240px;word-break:break-word">
                        {{ Str::limit($log->description, 70) }}
                    </td>
                    <td class="text-muted text-sm">{{ $log->ip_address ?? '—' }}</td>
                    <td class="text-muted text-sm" style="white-space:nowrap">
                        {{ $log->created_at->format('M j, Y g:i A') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="table-empty">
                            <i data-lucide="scroll-text" style="width:32px;height:32px"></i>
                            <p>No audit log entries found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('layouts._pagination', ['paginator' => $logs])
</div>
@endsection

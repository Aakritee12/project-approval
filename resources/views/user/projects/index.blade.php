@extends('layouts.app')
@section('title', 'My Projects — Project Approval')

@section('content')
@php $crumbs = ['Dashboard' => route('user.dashboard'), 'My Projects' => '#']; @endphp

<div class="page-header">
    <div>
        <h1 class="page-title">My Projects</h1>
        <p class="page-subtitle">Manage your project submissions</p>
    </div>
    @can('projects.create')
    <a href="{{ route('user.projects.create') }}" class="btn btn-primary">
        <i data-lucide="plus" style="width:15px;height:15px"></i> Submit New Project
    </a>
    @endcan
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('user.projects.index') }}">
    <div class="filter-bar">
        <div class="input-icon-wrap filter-search">
            <i data-lucide="search" style="width:15px;height:15px" class="input-icon"></i>
            <input type="text" name="search" class="form-control" placeholder="Search project title..."
                value="{{ request('search') }}">
        </div>
        <select name="status" class="form-control" style="width:150px">
            <option value="">All Statuses</option>
            <option value="draft"    {{ request('status') === 'draft'    ? 'selected' : '' }}>Draft</option>
            <option value="pending"  {{ request('status') === 'pending'  ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
        <input type="date" name="date_from" class="form-control" style="width:150px" value="{{ request('date_from') }}">
        <input type="date" name="date_to"   class="form-control" style="width:150px" value="{{ request('date_to') }}">
        <button type="submit" class="btn btn-primary btn-sm">
            <i data-lucide="filter" style="width:14px;height:14px"></i> Apply
        </button>
        <a href="{{ route('user.projects.index') }}" class="btn btn-secondary btn-sm">
            <i data-lucide="x" style="width:14px;height:14px"></i> Reset
        </a>
    </div>
</form>

<div class="card">
    <div class="table-wrap" style="border:none;border-radius:0">
        <table>
            <thead>
                <tr>
                    <th style="width:40px">#</th>
                    <th>Project Name</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th>Last Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                <tr>
                    <td class="text-muted text-sm">{{ $project->id }}</td>
                    <td>
                        <a href="{{ route('user.projects.show', $project->id) }}" class="table-link">
                            {{ $project->title }}
                        </a>
                        @if($project->files->count() > 0)
                            <span class="text-muted text-xs" style="margin-left:4px">
                                <i data-lucide="paperclip" style="width:11px;height:11px"></i>
                                {{ $project->files->count() }}
                            </span>
                        @endif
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
                            <a href="{{ route('user.projects.show', $project->id) }}"
                               class="btn-icon btn-icon-accent" title="View">
                                <i data-lucide="eye" style="width:15px;height:15px"></i>
                            </a>
                            @if($project->isEditable())
                                <a href="{{ route('user.projects.edit', $project->id) }}"
                                   class="btn-icon" style="color:var(--color-warning)" title="Edit">
                                    <i data-lucide="pencil" style="width:15px;height:15px"></i>
                                </a>
                            @endif
                            @if($project->isDraft())
                                <button class="btn-icon btn-icon-danger" title="Delete"
                                    onclick="openDeleteModal('{{ route('user.projects.destroy', $project->id) }}', '{{ addslashes($project->title) }}')">
                                    <i data-lucide="trash-2" style="width:15px;height:15px"></i>
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="table-empty">
                            <i data-lucide="folder-open" style="width:32px;height:32px"></i>
                            <p>No projects found. <a href="{{ route('user.projects.create') }}" class="table-link">Submit your first project.</a></p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('layouts._pagination', ['paginator' => $projects])
</div>
@endsection

@extends('layouts.app')
@section('title', 'Projects — Project Approval')

@section('content')
@php $crumbs = ['Dashboard' => route('admin.dashboard'), 'Projects' => '#']; @endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Projects</h1>
        <p class="page-subtitle">Manage and review all project submissions</p>
    </div>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.projects.index') }}">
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

        <input type="date" name="date_from" class="form-control" style="width:150px"
            value="{{ request('date_from') }}" placeholder="Date from">

        <input type="date" name="date_to" class="form-control" style="width:150px"
            value="{{ request('date_to') }}" placeholder="Date to">

        <div class="input-icon-wrap" style="width:180px">
            <i data-lucide="user" style="width:15px;height:15px" class="input-icon"></i>
            <input type="text" name="submitter" class="form-control" placeholder="Filter by submitter..."
                value="{{ request('submitter') }}">
        </div>

        <button type="submit" class="btn btn-primary btn-sm">
            <i data-lucide="filter" style="width:14px;height:14px"></i> Apply
        </button>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary btn-sm">
            <i data-lucide="x" style="width:14px;height:14px"></i> Reset
        </a>
    </div>
</form>

{{-- Projects Table --}}
<div class="card">
    <div class="table-wrap" style="border:none;border-radius:0">
        <table>
            <thead>
                <tr>
                    <th style="width:40px">
                        <input type="checkbox" id="masterCheck" style="width:15px;height:15px;accent-color:var(--color-accent)">
                    </th>
                    <th style="width:40px">#</th>
                    <th>
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'title', 'dir' => request('sort') === 'title' && request('dir') === 'asc' ? 'desc' : 'asc']) }}"
                           style="display:inline-flex;align-items:center;gap:4px;color:inherit">
                            Project Name
                            @if(request('sort') === 'title')
                                <i data-lucide="{{ request('dir') === 'asc' ? 'arrow-up' : 'arrow-down' }}" style="width:12px;height:12px"></i>
                            @endif
                        </a>
                    </th>
                    <th>Submitter</th>
                    <th>
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'dir' => request('sort') === 'created_at' && request('dir') === 'asc' ? 'desc' : 'asc']) }}"
                           style="display:inline-flex;align-items:center;gap:4px;color:inherit">
                            Submitted
                            @if(request('sort') === 'created_at')
                                <i data-lucide="{{ request('dir') === 'asc' ? 'arrow-up' : 'arrow-down' }}" style="width:12px;height:12px"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'status', 'dir' => request('sort') === 'status' && request('dir') === 'asc' ? 'desc' : 'asc']) }}"
                           style="display:inline-flex;align-items:center;gap:4px;color:inherit">
                            Status
                            @if(request('sort') === 'status')
                                <i data-lucide="{{ request('dir') === 'asc' ? 'arrow-up' : 'arrow-down' }}" style="width:12px;height:12px"></i>
                            @endif
                        </a>
                    </th>
                    <th>Last Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                <tr>
                    <td>
                        <input type="checkbox" class="row-check" data-id="{{ $project->id }}"
                            style="width:15px;height:15px;accent-color:var(--color-accent)">
                    </td>
                    <td class="text-muted text-sm">{{ $project->id }}</td>
                    <td>
                        <a href="{{ route('admin.projects.show', $project->id) }}" class="table-link">
                            {{ $project->title }}
                        </a>
                        @if($project->files->count() > 0)
                            <span class="text-muted text-xs" style="margin-left:4px">
                                <i data-lucide="paperclip" style="width:11px;height:11px"></i>
                                {{ $project->files->count() }}
                            </span>
                        @endif
                    </td>
                    <td>
                        <span style="font-size:13px;font-weight:500">{{ $project->user?->name }}</span><br>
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
                            <a href="{{ route('admin.projects.show', $project->id) }}"
                               class="btn-icon btn-icon-accent" title="View">
                                <i data-lucide="eye" style="width:15px;height:15px"></i>
                            </a>

                            @if($project->isPending())
                                <form method="POST" action="{{ route('admin.projects.approve', $project->id) }}" style="display:inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-icon btn-icon-success" title="Approve"
                                        onclick="return confirm('Approve this project?')">
                                        <i data-lucide="check" style="width:15px;height:15px"></i>
                                    </button>
                                </form>

                                <button class="btn-icon btn-icon-danger" title="Reject"
                                    onclick="openRejectModal({{ $project->id }}, '{{ addslashes($project->title) }}')">
                                    <i data-lucide="x" style="width:15px;height:15px"></i>
                                </button>
                            @endif

                            <button class="btn-icon btn-icon-danger" title="Delete"
                                onclick="openDeleteModal('{{ route('admin.projects.destroy', $project->id) }}', '{{ addslashes($project->title) }}')">
                                <i data-lucide="trash-2" style="width:15px;height:15px"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="table-empty">
                            <i data-lucide="folder-open" style="width:32px;height:32px"></i>
                            <p>No projects found matching your filters.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('layouts._pagination', ['paginator' => $projects])
</div>

{{-- Reject Modal --}}
<div class="modal-overlay" id="rejectModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">
                <i data-lucide="x-circle" style="width:18px;height:18px;color:var(--color-danger)"></i>
                Reject Project
            </span>
            <button class="modal-close" onclick="closeRejectModal()">
                <i data-lucide="x" style="width:16px;height:16px"></i>
            </button>
        </div>
        <form id="rejectForm" method="POST">
            @csrf @method('PATCH')
            <div class="modal-body">
                <p style="font-size:13px;color:var(--color-text-muted);margin-bottom:14px">
                    Project: <strong id="rejectProjectName"></strong>
                </p>
                <div class="form-group mb-0">
                    <label class="form-label">Reason for rejection <span class="required">*</span></label>
                    <textarea name="reason" class="form-control" rows="4"
                        placeholder="Explain why this project is being rejected (min 20 characters)..."
                        oninput="updateReasonCounter(this)" required></textarea>
                    <div class="char-counter" id="reasonCounter">0 / 20 minimum</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeRejectModal()">Cancel</button>
                <button type="submit" class="btn btn-danger">Confirm Rejection</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openRejectModal(id, name) {
    document.getElementById('rejectProjectName').textContent = name;
    document.getElementById('rejectForm').action = `/admin/projects/${id}/reject`;
    document.getElementById('rejectModal').classList.add('open');
}
function closeRejectModal() {
    document.getElementById('rejectModal').classList.remove('open');
}
function updateReasonCounter(ta) {
    const ct = document.getElementById('reasonCounter');
    const len = ta.value.length;
    ct.textContent = `${len} / 20 minimum`;
    ct.className = 'char-counter ' + (len >= 20 ? 'ok' : '');
}
</script>
@endpush

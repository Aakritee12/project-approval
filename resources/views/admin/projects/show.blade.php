@extends('layouts.app')
@section('title', $project->title . ' — Project Approval')

@section('content')
@php $crumbs = ['Dashboard' => route('admin.dashboard'), 'Projects' => route('admin.projects.index'), $project->title => '#']; @endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Project Detail</h1>
        <p class="page-subtitle">Reviewing submission #{{ $project->id }}</p>
    </div>
    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary btn-sm">
        <i data-lucide="arrow-left" style="width:14px;height:14px"></i> Back to Projects
    </a>
</div>

<div class="detail-grid">

    {{-- LEFT: Project Info --}}
    <div>
        <div class="card">
            <div class="card-body">
                <div style="margin-bottom:14px">
                    <span class="badge badge-{{ $project->status }}">{{ ucfirst($project->status) }}</span>
                </div>

                <h2 class="detail-title">{{ $project->title }}</h2>

                <div class="detail-meta">
                    <span>
                        <i data-lucide="user" style="width:13px;height:13px"></i>
                        {{ $project->user?->name ?? 'Unknown' }}
                    </span>
                    <span>
                        <i data-lucide="mail" style="width:13px;height:13px"></i>
                        {{ $project->user?->email }}
                    </span>
                    @if($project->submitted_at)
                    <span>
                        <i data-lucide="calendar" style="width:13px;height:13px"></i>
                        Submitted {{ $project->submitted_at->format('M j, Y \a\t g:i A') }}
                    </span>
                    @endif
                </div>

                <p class="detail-section-label">Description</p>
                <div class="detail-desc">{{ $project->description }}</div>

                @if($project->rejection_reason)
                <div style="margin-top:20px">
                    <p class="detail-section-label">Rejection Reason</p>
                    <div style="background:#fee2e2;border-left:4px solid var(--color-danger);padding:12px 16px;border-radius:var(--radius);font-size:14px;color:#991b1b">
                        {{ $project->rejection_reason }}
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Attachments --}}
        <div class="card mt-16">
            <div class="card-header">
                <span class="card-title">
                    <i data-lucide="paperclip" style="width:15px;height:15px"></i>
                    Attachments ({{ $project->files->count() }})
                </span>
            </div>
            <div class="card-body">
                @forelse($project->files as $file)
                <div class="attachment-item">
                    <i data-lucide="file" style="width:18px;height:18px;color:var(--color-accent)"></i>
                    <div class="attachment-info">
                        <div class="attachment-name">{{ $file->original_name }}</div>
                        <div class="attachment-size">{{ $file->formatted_size }}</div>
                    </div>
                    <a href="{{ route('files.download', $file->id) }}" class="btn btn-secondary btn-sm">
                        <i data-lucide="download" style="width:13px;height:13px"></i> Download
                    </a>
                </div>
                @empty
                <p class="text-muted text-sm">No attachments uploaded.</p>
                @endforelse
            </div>
        </div>

        {{-- Audit History Table --}}
        <div class="card mt-16">
            <div class="card-header">
                <span class="card-title">Status Change History</span>
            </div>
            <div class="table-wrap" style="border:none;border-radius:0">
                <table>
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>Performed By</th>
                            <th>Date & Time</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($project->auditLogs as $log)
                        <tr>
                            <td>
                                <span class="audit-action-badge {{ $log->action_type }}">
                                    {{ $log->action_label }}
                                </span>
                            </td>
                            <td class="text-sm">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="text-muted text-sm">{{ $log->created_at->format('M j, Y g:i A') }}</td>
                            <td class="text-muted text-sm" style="max-width:260px;word-break:break-word">
                                {{ Str::limit($log->description, 80) }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">
                                <div class="table-empty" style="padding:20px">
                                    <p>No history recorded.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- RIGHT: Approval Actions --}}
    @can('projects.approve')
    <div>
        <div class="card">
            <div class="card-header">
                <span class="card-title">Approval Actions</span>
            </div>
            <div class="card-body">
                <p class="text-sm text-muted" style="margin-bottom:6px">Current Status</p>
                <span class="badge badge-{{ $project->status }}" style="margin-bottom:20px;display:inline-block">
                    {{ ucfirst($project->status) }}
                </span>

                @if($project->isPending())
                    <form method="POST" action="{{ route('admin.projects.approve', $project->id) }}"
                        style="margin-bottom:10px">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-success btn-full"
                            onclick="return confirm('Approve this project?')">
                            <i data-lucide="check-circle" style="width:15px;height:15px"></i>
                            Approve Project
                        </button>
                    </form>

                    <button class="btn btn-danger btn-full"
                        onclick="openRejectModal({{ $project->id }}, '{{ addslashes($project->title) }}')">
                        <i data-lucide="x-circle" style="width:15px;height:15px"></i>
                        Reject Project
                    </button>
                @elseif($project->isApproved())
                    <div class="alert alert-success" style="margin-bottom:0">
                        <div class="alert-content">
                            <i data-lucide="check-circle" style="width:15px;height:15px"></i>
                            <div>
                                <div style="font-weight:600">Approved</div>
                                @if($project->approvedBy)
                                    <div class="text-sm">by {{ $project->approvedBy->name }}</div>
                                @endif
                                @if($project->approved_at)
                                    <div class="text-xs">{{ $project->approved_at->format('M j, Y g:i A') }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @elseif($project->isRejected())
                    <div class="alert alert-danger" style="margin-bottom:0">
                        <div class="alert-content">
                            <i data-lucide="x-circle" style="width:15px;height:15px"></i>
                            <div>
                                <div style="font-weight:600">Rejected</div>
                                <div class="text-xs">{{ $project->updated_at->format('M j, Y g:i A') }}</div>
                            </div>
                        </div>
                    </div>
                @else
                    <p class="text-muted text-sm">This project is in draft status and has not been submitted for review.</p>
                @endif
            </div>
        </div>

        {{-- Status Timeline --}}
        <div class="card mt-16">
            <div class="card-header">
                <span class="card-title">Status History</span>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @if($project->created_at)
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-action">Created</div>
                            <div class="timeline-date">{{ $project->created_at->format('M j, Y g:i A') }}</div>
                        </div>
                    </div>
                    @endif
                    @if($project->submitted_at)
                    <div class="timeline-item">
                        <div class="timeline-dot pending"></div>
                        <div class="timeline-content">
                            <div class="timeline-action">Submitted for Review</div>
                            <div class="timeline-date">{{ $project->submitted_at->format('M j, Y g:i A') }}</div>
                            <div class="timeline-by">by {{ $project->user?->name }}</div>
                        </div>
                    </div>
                    @endif
                    @foreach($project->approvals as $approval)
                    <div class="timeline-item">
                        <div class="timeline-dot {{ $approval->action }}"></div>
                        <div class="timeline-content">
                            <div class="timeline-action">{{ ucfirst($approval->action) }}</div>
                            <div class="timeline-date">{{ $approval->created_at->format('M j, Y g:i A') }}</div>
                            <div class="timeline-by">by {{ $approval->admin?->name ?? 'Admin' }}</div>
                            @if($approval->reason)
                                <div class="text-xs text-muted" style="margin-top:2px">{{ Str::limit($approval->reason, 60) }}</div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Danger Zone --}}
        <div class="card mt-16" style="border-color:#fca5a5">
            <div class="card-header" style="background:#fff5f5">
                <span class="card-title" style="color:var(--color-danger)">Danger Zone</span>
            </div>
            <div class="card-body">
                <p class="text-sm text-muted" style="margin-bottom:12px">
                    Permanently delete this project and all its files.
                </p>
                <button class="btn btn-danger btn-sm"
                    onclick="openDeleteModal('{{ route('admin.projects.destroy', $project->id) }}', '{{ addslashes($project->title) }}')">
                    <i data-lucide="trash-2" style="width:14px;height:14px"></i>
                    Delete Project
                </button>
            </div>
        </div>
    </div>
    @endcan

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
        <form id="rejectForm" method="POST" action="{{ route('admin.projects.reject', $project->id) }}">
            @csrf @method('PATCH')
            <div class="modal-body">
                <p style="font-size:13px;color:var(--color-text-muted);margin-bottom:14px">
                    Project: <strong>{{ $project->title }}</strong>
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

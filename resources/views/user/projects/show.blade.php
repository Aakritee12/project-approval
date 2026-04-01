@extends('layouts.app')
@section('title', $project->title . ' — Project Approval')

@section('content')
@php $crumbs = ['Dashboard' => route('user.dashboard'), 'My Projects' => route('user.projects.index'), $project->title => '#']; @endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Project Details</h1>
    </div>
    <div style="display:flex;gap:10px">
        @if($project->isEditable())
            <a href="{{ route('user.projects.edit', $project->id) }}" class="btn btn-secondary btn-sm">
                <i data-lucide="pencil" style="width:14px;height:14px"></i> Edit
            </a>
        @endif
        <a href="{{ route('user.projects.index') }}" class="btn btn-secondary btn-sm">
            <i data-lucide="arrow-left" style="width:14px;height:14px"></i> Back
        </a>
    </div>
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
                    @if($project->submitted_at)
                    <span>
                        <i data-lucide="calendar" style="width:13px;height:13px"></i>
                        Submitted {{ $project->submitted_at->format('M j, Y \a\t g:i A') }}
                    </span>
                    @endif
                    <span>
                        <i data-lucide="clock" style="width:13px;height:13px"></i>
                        Updated {{ $project->updated_at->diffForHumans() }}
                    </span>
                </div>

                @if($project->isRejected() && $project->rejection_reason)
                <div style="background:#fee2e2;border-left:4px solid var(--color-danger);padding:14px 16px;border-radius:var(--radius);margin-bottom:20px">
                    <div style="font-size:12px;font-weight:600;color:#991b1b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px">
                        Rejection Reason
                    </div>
                    <div style="font-size:14px;color:#991b1b">{{ $project->rejection_reason }}</div>
                    <a href="{{ route('user.projects.edit', $project->id) }}" class="btn btn-danger btn-sm" style="margin-top:12px">
                        <i data-lucide="refresh-cw" style="width:13px;height:13px"></i> Revise & Resubmit
                    </a>
                </div>
                @endif

                <p class="detail-section-label">Description</p>
                <div class="detail-desc">{{ $project->description }}</div>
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
    </div>

    {{-- RIGHT: Status Panel --}}
    <div>
        <div class="card">
            <div class="card-header">
                <span class="card-title">Status History</span>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-action">Created</div>
                            <div class="timeline-date">{{ $project->created_at->format('M j, Y g:i A') }}</div>
                        </div>
                    </div>
                    @if($project->submitted_at)
                    <div class="timeline-item">
                        <div class="timeline-dot pending"></div>
                        <div class="timeline-content">
                            <div class="timeline-action">Submitted for Review</div>
                            <div class="timeline-date">{{ $project->submitted_at->format('M j, Y g:i A') }}</div>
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
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        @if($project->isDraft())
        <div class="card mt-16">
            <div class="card-body" style="display:flex;flex-direction:column;gap:8px">
                <a href="{{ route('user.projects.edit', $project->id) }}" class="btn btn-primary btn-full">
                    <i data-lucide="send" style="width:15px;height:15px"></i> Submit for Approval
                </a>
                <button class="btn btn-danger btn-full"
                    onclick="openDeleteModal('{{ route('user.projects.destroy', $project->id) }}', '{{ addslashes($project->title) }}')">
                    <i data-lucide="trash-2" style="width:15px;height:15px"></i> Delete Draft
                </button>
            </div>
        </div>
        @endif
    </div>

</div>
@endsection

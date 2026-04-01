@extends('layouts.app')
@section('title', 'Edit Project — Project Approval')

@section('content')
@php $crumbs = ['Dashboard' => route('user.dashboard'), 'My Projects' => route('user.projects.index'), 'Edit Project' => '#']; @endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Project</h1>
        <p class="page-subtitle">Update your project details</p>
    </div>
    <a href="{{ route('user.projects.index') }}" class="btn btn-secondary btn-sm">
        <i data-lucide="arrow-left" style="width:14px;height:14px"></i> Back
    </a>
</div>

@if(!$project->isEditable())
<div class="warning-box">
    <i data-lucide="info" style="width:16px;height:16px;flex-shrink:0;margin-top:1px"></i>
    <span>This project is <strong>{{ $project->status }}</strong> and cannot be edited.</span>
</div>
@endif

<form method="POST" action="{{ route('user.projects.update', $project->id) }}" enctype="multipart/form-data" id="projectForm" novalidate>
    @csrf @method('PUT')
    <input type="hidden" name="action" id="formAction" value="draft">

    <div class="form-grid-2">

        {{-- LEFT --}}
        <div>
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Project Details</span>
                </div>
                <div class="card-body">

                    <div class="form-group">
                        <label class="form-label" for="title">Project Title <span class="required">*</span></label>
                        <input type="text" id="title" name="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $project->title) }}"
                            maxlength="255"
                            oninput="validateTitle(this)"
                            {{ !$project->isEditable() ? 'disabled' : '' }}
                            required>
                        <span class="form-error" id="titleError" style="display:none">
                            <i data-lucide="alert-circle" style="width:12px;height:12px"></i>
                            Title must be at least 5 characters.
                        </span>
                        @error('title')
                            <span class="form-error">
                                <i data-lucide="alert-circle" style="width:12px;height:12px"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="description">Description <span class="required">*</span></label>
                        <textarea id="description" name="description" rows="8"
                            class="form-control @error('description') is-invalid @enderror"
                            oninput="updateDescCounter(this)"
                            {{ !$project->isEditable() ? 'disabled' : '' }}
                            required>{{ old('description', $project->description) }}</textarea>
                        <div class="char-counter" id="descCounter">0 / 50 minimum</div>
                        @error('description')
                            <span class="form-error">
                                <i data-lucide="alert-circle" style="width:12px;height:12px"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- Existing Files --}}
                    @if($project->files->count() > 0)
                    <div class="form-group">
                        <label class="form-label">Existing Attachments</label>
                        @foreach($project->files as $file)
                        <div class="file-item" style="margin-bottom:8px">
                            <i data-lucide="file" style="width:16px;height:16px" class="file-item-icon"></i>
                            <div class="file-item-info">
                                <div class="file-item-name">{{ $file->original_name }}</div>
                                <div class="file-item-size">{{ $file->formatted_size }}</div>
                            </div>
                            <a href="{{ route('files.download', $file->id) }}" class="btn btn-secondary btn-sm">
                                <i data-lucide="download" style="width:12px;height:12px"></i>
                            </a>
                            @if($project->isEditable())
                            <form method="POST" action="{{ route('user.projects.files.destroy', [$project->id, $file->id]) }}" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="file-item-remove" title="Remove file"
                                    onclick="return confirm('Remove this file?')">
                                    <i data-lucide="x" style="width:14px;height:14px"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @endif

                    @if($project->isEditable())
                    <div class="form-group mb-0">
                        <label class="form-label">Add More Files</label>
                        <div class="file-upload-zone" id="dropZone" onclick="document.getElementById('fileInput').click()">
                            <input type="file" id="fileInput" name="files[]"
                                multiple accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.zip"
                                onchange="handleFiles(this.files)">
                            <div class="file-upload-zone-icon">
                                <i data-lucide="upload-cloud" style="width:24px;height:24px"></i>
                            </div>
                            <div class="file-upload-zone-text">
                                <span>Click to upload</span> or drag and drop
                            </div>
                            <p class="file-upload-hint">PDF, DOC, DOCX, PNG, JPG, ZIP — max 10MB, up to 5 files total</p>
                        </div>
                        <div class="file-list" id="fileList"></div>
                    </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- RIGHT --}}
        <div>
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Status</span>
                </div>
                <div class="card-body">
                    <p class="text-sm text-muted" style="margin-bottom:8px">Current Status</p>
                    <span class="badge badge-{{ $project->status }}" style="margin-bottom:16px;display:inline-block">
                        {{ ucfirst($project->status) }}
                    </span>

                    @if($project->rejection_reason)
                    <div style="background:#fee2e2;border-left:4px solid var(--color-danger);padding:12px 16px;border-radius:var(--radius);font-size:13px;color:#991b1b;margin-top:4px">
                        <strong>Rejection reason:</strong><br>
                        {{ $project->rejection_reason }}
                    </div>
                    @endif

                    @if(!$project->isEditable())
                    <div class="info-box" style="margin-top:16px">
                        <i data-lucide="lock" style="width:15px;height:15px;flex-shrink:0"></i>
                        <p>This project cannot be edited in its current status.</p>
                    </div>
                    @endif
                </div>
            </div>

            @if($project->isEditable())
            <div class="card mt-16">
                <div class="card-body" style="display:flex;flex-direction:column;gap:10px">
                    <button type="button" class="btn btn-secondary btn-full" onclick="submitForm('draft')">
                        <i data-lucide="save" style="width:15px;height:15px"></i>
                        Save as Draft
                    </button>
                    <button type="button" class="btn btn-primary btn-full" onclick="submitForm('pending')">
                        <i data-lucide="send" style="width:15px;height:15px"></i>
                        Submit for Approval
                    </button>
                </div>
            </div>
            @endif
        </div>

    </div>
</form>
@endsection

@push('scripts')
<script>
const MAX_FILES = 5;
const MAX_SIZE  = 10 * 1024 * 1024;
const ALLOWED   = ['pdf','doc','docx','png','jpg','jpeg','zip'];
let selectedFiles = [];

function validateTitle(input) {
    const err = document.getElementById('titleError');
    err.style.display = input.value.trim().length >= 5 ? 'none' : 'flex';
}

function updateDescCounter(ta) {
    const ct  = document.getElementById('descCounter');
    const len = ta.value.length;
    ct.textContent = `${len} / 50 minimum`;
    ct.className = 'char-counter ' + (len >= 50 ? 'ok' : (len > 0 ? 'warn' : ''));
}

function handleFiles(newFiles) {
    for (const file of newFiles) {
        if (selectedFiles.length >= MAX_FILES) { alert(`Max ${MAX_FILES} files.`); break; }
        const ext = file.name.split('.').pop().toLowerCase();
        if (!ALLOWED.includes(ext)) { alert(`".${ext}" not allowed.`); continue; }
        if (file.size > MAX_SIZE)   { alert(`"${file.name}" exceeds 10MB.`); continue; }
        selectedFiles.push(file);
    }
    renderFileList();
    syncFileInput();
}

function removeFile(i) {
    selectedFiles.splice(i, 1);
    renderFileList();
    syncFileInput();
}

function renderFileList() {
    const list = document.getElementById('fileList');
    if (!list) return;
    list.innerHTML = selectedFiles.map((f, i) => `
        <div class="file-item">
            <i data-lucide="file" style="width:16px;height:16px" class="file-item-icon"></i>
            <div class="file-item-info">
                <div class="file-item-name">${f.name}</div>
                <div class="file-item-size">${(f.size/1048576).toFixed(1)} MB</div>
            </div>
            <button type="button" class="file-item-remove" onclick="removeFile(${i})">
                <i data-lucide="x" style="width:14px;height:14px"></i>
            </button>
        </div>`).join('');
    lucide.createIcons();
}

function syncFileInput() {
    const dt = new DataTransfer();
    selectedFiles.forEach(f => dt.items.add(f));
    const inp = document.getElementById('fileInput');
    if (inp) inp.files = dt.files;
}

const dropZone = document.getElementById('dropZone');
if (dropZone) {
    dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('drag-over'));
    dropZone.addEventListener('drop', e => {
        e.preventDefault();
        dropZone.classList.remove('drag-over');
        handleFiles(e.dataTransfer.files);
    });
}

function submitForm(action) {
    document.getElementById('formAction').value = action;
    document.getElementById('projectForm').submit();
}

document.addEventListener('DOMContentLoaded', () => {
    const desc = document.getElementById('description');
    if (desc && desc.value) updateDescCounter(desc);
});
</script>
@endpush

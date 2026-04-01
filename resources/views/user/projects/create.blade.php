@extends('layouts.app')
@section('title', 'Submit Project — Project Approval')

@section('content')
@php $crumbs = ['Dashboard' => route('user.dashboard'), 'My Projects' => route('user.projects.index'), 'New Project' => '#']; @endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Submit New Project</h1>
        <p class="page-subtitle">Fill in the details below and submit for admin review</p>
    </div>
    <a href="{{ route('user.projects.index') }}" class="btn btn-secondary btn-sm">
        <i data-lucide="arrow-left" style="width:14px;height:14px"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('user.projects.store') }}" enctype="multipart/form-data" id="projectForm" novalidate>
    @csrf
    <input type="hidden" name="action" id="formAction" value="draft">

    <div class="form-grid-2">

        {{-- LEFT: Main Fields --}}
        <div>
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Project Details</span>
                </div>
                <div class="card-body">

                    <div class="form-group">
                        <label class="form-label" for="title">
                            Project Title <span class="required">*</span>
                        </label>
                        <input type="text" id="title" name="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}"
                            placeholder="Enter a clear, descriptive title (min 5 chars)"
                            maxlength="255"
                            oninput="validateTitle(this)"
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
                        <label class="form-label" for="description">
                            Description <span class="required">*</span>
                        </label>
                        <textarea id="description" name="description" rows="8"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Provide a detailed description of your project (minimum 50 characters)..."
                            oninput="updateDescCounter(this)"
                            required>{{ old('description') }}</textarea>
                        <div class="char-counter" id="descCounter">0 / 50 minimum</div>
                        @error('description')
                            <span class="form-error">
                                <i data-lucide="alert-circle" style="width:12px;height:12px"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group mb-0">
                        <label class="form-label">Attachments</label>
                        <div class="file-upload-zone" id="dropZone" onclick="document.getElementById('fileInput').click()">
                            <input type="file" id="fileInput" name="files[]"
                                multiple accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.zip"
                                onchange="handleFiles(this.files)">
                            <div class="file-upload-zone-icon">
                                <i data-lucide="upload-cloud" style="width:28px;height:28px"></i>
                            </div>
                            <div class="file-upload-zone-text">
                                <span>Click to upload</span> or drag and drop
                            </div>
                            <p class="file-upload-hint">PDF, DOC, DOCX, PNG, JPG, ZIP — max 10MB each, up to 5 files</p>
                        </div>
                        <div class="file-list" id="fileList"></div>
                        @error('files.*')
                            <span class="form-error">
                                <i data-lucide="alert-circle" style="width:12px;height:12px"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- RIGHT: Status + Info --}}
        <div>
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Submission Status</span>
                </div>
                <div class="card-body">
                    <p class="text-sm text-muted" style="margin-bottom:8px">Current Status</p>
                    <span class="badge badge-draft" style="margin-bottom:16px;display:inline-block">Draft</span>

                    <div class="info-box">
                        <i data-lucide="info" style="width:16px;height:16px;flex-shrink:0;margin-top:1px"></i>
                        <p>
                            Your project will be submitted for admin review. You will receive an email
                            notification once it has been approved or rejected.
                        </p>
                    </div>
                </div>
            </div>

            <div class="card mt-16">
                <div class="card-header">
                    <span class="card-title">Submission Checklist</span>
                </div>
                <div class="card-body">
                    <div style="display:flex;flex-direction:column;gap:10px">
                        <div class="form-check" id="check-title">
                            <i data-lucide="circle" style="width:15px;height:15px;color:var(--color-border)" id="icon-title"></i>
                            <span class="text-sm">Title (min 5 chars)</span>
                        </div>
                        <div class="form-check" id="check-desc">
                            <i data-lucide="circle" style="width:15px;height:15px;color:var(--color-border)" id="icon-desc"></i>
                            <span class="text-sm">Description (min 50 chars)</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="card mt-16">
                <div class="card-body" style="display:flex;flex-direction:column;gap:10px">
                    <button type="button" class="btn btn-secondary btn-full" onclick="submitForm('draft')">
                        <i data-lucide="save" style="width:15px;height:15px"></i>
                        Save as Draft
                    </button>
                    <button type="button" class="btn btn-primary btn-full" onclick="submitForm('pending')" id="submitBtn">
                        <i data-lucide="send" style="width:15px;height:15px"></i>
                        Submit for Approval
                    </button>
                </div>
            </div>
        </div>

    </div>
</form>
@endsection

@push('scripts')
<script>
const MAX_FILES  = 5;
const MAX_SIZE   = 10 * 1024 * 1024;
const ALLOWED    = ['pdf','doc','docx','png','jpg','jpeg','zip'];
let selectedFiles = [];

function validateTitle(input) {
    const err = document.getElementById('titleError');
    const ok  = input.value.trim().length >= 5;
    err.style.display = ok ? 'none' : 'flex';
    updateChecklist('title', ok);
}

function updateDescCounter(ta) {
    const ct  = document.getElementById('descCounter');
    const len = ta.value.length;
    ct.textContent = `${len} / 50 minimum`;
    const ok = len >= 50;
    ct.className = 'char-counter ' + (ok ? 'ok' : (len > 0 ? 'warn' : ''));
    updateChecklist('desc', ok);
}

function updateChecklist(key, ok) {
    const icon = document.getElementById(`icon-${key}`);
    if (!icon) return;
    icon.setAttribute('data-lucide', ok ? 'check-circle' : 'circle');
    icon.style.color = ok ? 'var(--color-success)' : 'var(--color-border)';
    lucide.createIcons();
}

function handleFiles(newFiles) {
    for (const file of newFiles) {
        if (selectedFiles.length >= MAX_FILES) {
            alert(`You can upload a maximum of ${MAX_FILES} files.`);
            break;
        }
        const ext = file.name.split('.').pop().toLowerCase();
        if (!ALLOWED.includes(ext)) {
            alert(`File type ".${ext}" is not allowed.`);
            continue;
        }
        if (file.size > MAX_SIZE) {
            alert(`"${file.name}" exceeds the 10MB limit.`);
            continue;
        }
        selectedFiles.push(file);
    }
    renderFileList();
    syncFileInput();
}

function removeFile(index) {
    selectedFiles.splice(index, 1);
    renderFileList();
    syncFileInput();
}

function formatBytes(bytes) {
    if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
    if (bytes >= 1024)    return (bytes / 1024).toFixed(1) + ' KB';
    return bytes + ' B';
}

function renderFileList() {
    const list = document.getElementById('fileList');
    list.innerHTML = selectedFiles.map((f, i) => `
        <div class="file-item">
            <i data-lucide="file" style="width:16px;height:16px" class="file-item-icon"></i>
            <div class="file-item-info">
                <div class="file-item-name">${f.name}</div>
                <div class="file-item-size">${formatBytes(f.size)}</div>
            </div>
            <button type="button" class="file-item-remove" onclick="removeFile(${i})">
                <i data-lucide="x" style="width:14px;height:14px"></i>
            </button>
        </div>
    `).join('');
    lucide.createIcons();
}

function syncFileInput() {
    const dt  = new DataTransfer();
    selectedFiles.forEach(f => dt.items.add(f));
    document.getElementById('fileInput').files = dt.files;
}

// Drag and drop
const dropZone = document.getElementById('dropZone');
dropZone.addEventListener('dragover',  e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
dropZone.addEventListener('dragleave', () => dropZone.classList.remove('drag-over'));
dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.classList.remove('drag-over');
    handleFiles(e.dataTransfer.files);
});

function submitForm(action) {
    const title = document.getElementById('title').value.trim();
    const desc  = document.getElementById('description').value.trim();

    if (action === 'pending') {
        if (title.length < 5) {
            alert('Title must be at least 5 characters.');
            document.getElementById('title').focus();
            return;
        }
        if (desc.length < 50) {
            alert('Description must be at least 50 characters.');
            document.getElementById('description').focus();
            return;
        }
    }

    document.getElementById('formAction').value = action;
    document.getElementById('projectForm').submit();
}

// Init counter if old value exists
document.addEventListener('DOMContentLoaded', () => {
    const desc = document.getElementById('description');
    if (desc.value) updateDescCounter(desc);
    const title = document.getElementById('title');
    if (title.value) validateTitle(title);
});
</script>
@endpush

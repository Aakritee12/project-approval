<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Project Approval')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    @stack('head')
</head>
<body>

<div class="layout-wrapper">

    {{-- TOPBAR --}}
    @include('layouts._topbar')

    {{-- SIDEBAR --}}
    @include('layouts._sidebar')

    {{-- MAIN CONTENT --}}
    <main class="main-content" id="mainContent">
        <div class="page-container">

            {{-- BREADCRUMB --}}
            @if(isset($crumbs))
                @include('layouts._breadcrumb', ['crumbs' => $crumbs])
            @endif

            {{-- FLASH ALERTS --}}
            @include('layouts._alerts')

            {{-- PAGE CONTENT --}}
            @yield('content')

        </div>
    </main>

</div>

{{-- TOAST CONTAINER --}}
<div class="toast-container" id="toastContainer"></div>

{{-- BULK ACTION BAR (admin only) --}}
@can('projects.bulk-action')
<div class="bulk-bar" id="bulkBar">
    <span class="bulk-bar-count"><span id="bulkCount">0</span> selected</span>
    <button class="btn btn-success btn-sm" id="bulkApproveBtn" onclick="submitBulkAction('approve')">
        <i data-lucide="check" style="width:14px;height:14px"></i> Approve Selected
    </button>
    <button class="btn btn-danger btn-sm" id="bulkRejectBtn" onclick="openBulkRejectModal()">
        <i data-lucide="x" style="width:14px;height:14px"></i> Reject Selected
    </button>
    <button class="btn btn-ghost btn-sm" style="color:#fff;border-color:rgba(255,255,255,0.3)" onclick="submitBulkAction('delete')">
        <i data-lucide="trash-2" style="width:14px;height:14px"></i> Delete Selected
    </button>
    <button class="bulk-bar-cancel" onclick="clearBulkSelection()">
        <i data-lucide="x" style="width:14px;height:14px"></i> Cancel
    </button>
</div>

{{-- Bulk Reject Modal --}}
<div class="modal-overlay" id="bulkRejectModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">
                <i data-lucide="x-circle" style="width:18px;height:18px;color:var(--color-danger)"></i>
                Reject Selected Projects
            </span>
            <button class="modal-close" onclick="closeBulkRejectModal()">
                <i data-lucide="x" style="width:16px;height:16px"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label class="form-label">Reason for rejection <span class="required">*</span></label>
                <textarea class="form-control" id="bulkRejectReason" rows="4"
                    placeholder="Explain why these projects are being rejected (min 20 characters)..."
                    oninput="updateBulkReasonCounter()"></textarea>
                <div class="char-counter" id="bulkReasonCounter">0 / 20 minimum</div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeBulkRejectModal()">Cancel</button>
            <button class="btn btn-danger" onclick="submitBulkAction('reject')">Confirm Rejection</button>
        </div>
    </div>
</div>
@endcan

{{-- DELETE CONFIRM MODAL --}}
<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">
                <i data-lucide="trash-2" style="width:18px;height:18px;color:var(--color-danger)"></i>
                Confirm Delete
            </span>
            <button class="modal-close" onclick="closeDeleteModal()">
                <i data-lucide="x" style="width:16px;height:16px"></i>
            </button>
        </div>
        <div class="modal-body">
            <p style="font-size:14px;color:var(--color-text)">
                Are you sure you want to delete <strong id="deleteModalName"></strong>?
                This action cannot be undone.
            </p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
            <form id="deleteModalForm" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// ── Lucide Icons ────────────────────────────────────────────────────────────
lucide.createIcons();

// ── Sidebar Toggle ──────────────────────────────────────────────────────────
const sidebar     = document.getElementById('sidebar');
const mainContent = document.getElementById('mainContent');
const toggleBtn   = document.getElementById('sidebarToggle');

if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        mainContent.classList.toggle('expanded');
    });
}

// ── User Dropdown ────────────────────────────────────────────────────────────
const userMenu = document.getElementById('userMenu');
if (userMenu) {
    userMenu.addEventListener('click', (e) => {
        e.stopPropagation();
        userMenu.classList.toggle('open');
    });
    document.addEventListener('click', () => userMenu.classList.remove('open'));
}

// ── Toast System ─────────────────────────────────────────────────────────────
function showToast(message, type = 'success', title = null) {
    const container = document.getElementById('toastContainer');
    const icons = {
        success: 'check-circle',
        error:   'x-circle',
        warning: 'alert-triangle',
        info:    'info',
    };
    const titles = { success: 'Success', error: 'Error', warning: 'Warning', info: 'Info' };
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <div class="toast-icon ${type}">
            <i data-lucide="${icons[type]}" style="width:16px;height:16px"></i>
        </div>
        <div class="toast-content">
            <div class="toast-title">${title || titles[type]}</div>
            <div class="toast-msg">${message}</div>
        </div>
        <button class="toast-close" onclick="dismissToast(this.parentElement)">
            <i data-lucide="x" style="width:14px;height:14px"></i>
        </button>`;
    container.appendChild(toast);
    lucide.createIcons();
    setTimeout(() => dismissToast(toast), 4000);
}

function dismissToast(toast) {
    if (!toast) return;
    toast.classList.add('hide');
    setTimeout(() => toast.remove(), 260);
}

// ── Delete Modal ─────────────────────────────────────────────────────────────
function openDeleteModal(url, name) {
    document.getElementById('deleteModalName').textContent = `"${name}"`;
    document.getElementById('deleteModalForm').action = url;
    document.getElementById('deleteModal').classList.add('open');
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('open');
}

// ── Bulk Action ───────────────────────────────────────────────────────────────
let selectedIds = [];

function updateBulkBar() {
    const bar   = document.getElementById('bulkBar');
    const count = document.getElementById('bulkCount');
    if (!bar) return;
    if (selectedIds.length > 0) {
        bar.classList.add('show');
        count.textContent = selectedIds.length;
    } else {
        bar.classList.remove('show');
    }
}

function clearBulkSelection() {
    selectedIds = [];
    document.querySelectorAll('.row-check').forEach(cb => cb.checked = false);
    const master = document.getElementById('masterCheck');
    if (master) master.checked = false;
    updateBulkBar();
}

function submitBulkAction(action) {
    if (!selectedIds.length) return;

    if (action === 'reject') {
        const reason = document.getElementById('bulkRejectReason')?.value ?? '';
        if (reason.length < 20) {
            showToast('Rejection reason must be at least 20 characters.', 'error');
            return;
        }
        closeBulkRejectModal();
        postBulkAction(action, reason);
    } else if (action === 'delete') {
        if (!confirm(`Delete ${selectedIds.length} selected project(s)? This cannot be undone.`)) return;
        postBulkAction(action, null);
    } else {
        postBulkAction(action, null);
    }
}

function postBulkAction(action, reason) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("admin.projects.bulk") }}';
    form.innerHTML = `
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <input type="hidden" name="action" value="${action}">
        ${reason ? `<input type="hidden" name="reason" value="${reason}">` : ''}
        ${selectedIds.map(id => `<input type="hidden" name="ids[]" value="${id}">`).join('')}
    `;
    document.body.appendChild(form);
    form.submit();
}

function openBulkRejectModal()  { document.getElementById('bulkRejectModal')?.classList.add('open'); }
function closeBulkRejectModal() { document.getElementById('bulkRejectModal')?.classList.remove('open'); }

function updateBulkReasonCounter() {
    const ta = document.getElementById('bulkRejectReason');
    const ct = document.getElementById('bulkReasonCounter');
    if (!ta || !ct) return;
    const len = ta.value.length;
    ct.textContent = `${len} / 20 minimum`;
    ct.className   = 'char-counter ' + (len >= 20 ? 'ok' : '');
}

// ── Master checkbox ───────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const master = document.getElementById('masterCheck');
    if (master) {
        master.addEventListener('change', () => {
            document.querySelectorAll('.row-check').forEach(cb => {
                cb.checked = master.checked;
                const id   = parseInt(cb.dataset.id);
                if (master.checked) {
                    if (!selectedIds.includes(id)) selectedIds.push(id);
                } else {
                    selectedIds = selectedIds.filter(i => i !== id);
                }
            });
            updateBulkBar();
        });
    }

    document.querySelectorAll('.row-check').forEach(cb => {
        cb.addEventListener('change', () => {
            const id = parseInt(cb.dataset.id);
            if (cb.checked) {
                if (!selectedIds.includes(id)) selectedIds.push(id);
            } else {
                selectedIds = selectedIds.filter(i => i !== id);
            }
            updateBulkBar();
        });
    });
});
</script>

@stack('scripts')
</body>
</html>

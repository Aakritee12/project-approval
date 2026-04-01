@if(session('success'))
    <div class="alert alert-success" id="flashAlert">
        <div class="alert-content">
            <i data-lucide="check-circle" style="width:16px;height:16px"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;color:inherit;display:flex;align-items:center">
            <i data-lucide="x" style="width:14px;height:14px"></i>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger" id="flashAlert">
        <div class="alert-content">
            <i data-lucide="x-circle" style="width:16px;height:16px"></i>
            <span>{{ session('error') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;color:inherit;display:flex;align-items:center">
            <i data-lucide="x" style="width:14px;height:14px"></i>
        </button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning" id="flashAlert">
        <div class="alert-content">
            <i data-lucide="alert-triangle" style="width:16px;height:16px"></i>
            <span>{{ session('warning') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;color:inherit;display:flex;align-items:center">
            <i data-lucide="x" style="width:14px;height:14px"></i>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <div class="alert-content" style="flex-direction:column;align-items:flex-start;gap:4px">
            <div style="display:flex;align-items:center;gap:8px;font-weight:600">
                <i data-lucide="alert-circle" style="width:16px;height:16px"></i>
                Please fix the following errors:
            </div>
            <ul style="margin:4px 0 0 24px;padding:0">
                @foreach($errors->all() as $error)
                    <li style="font-size:13px">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

@push('scripts')
<script>
    // Auto-dismiss flash alerts after 5 seconds
    setTimeout(() => {
        document.querySelectorAll('#flashAlert').forEach(el => {
            el.style.transition = 'opacity 0.3s ease';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 300);
        });
    }, 5000);
</script>
@endpush

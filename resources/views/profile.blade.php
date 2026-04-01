@extends('layouts.app')
@section('title', 'My Profile — Project Approval')

@section('content')
@php $crumbs = ['Profile' => '#']; @endphp

<div class="page-header">
    <div>
        <h1 class="page-title">My Profile</h1>
        <p class="page-subtitle">Manage your account settings</p>
    </div>
</div>

<div class="profile-grid">

    {{-- LEFT: Avatar card --}}
    <div>
        <div class="profile-avatar-card">
            <div class="profile-avatar-lg">{{ $user->initials }}</div>
            <div class="profile-name">{{ $user->name }}</div>
            <div class="profile-email">{{ $user->email }}</div>
            <div class="profile-role">
                <span class="badge badge-{{ $user->getRoleNames()->first() === 'admin' ? 'approved' : 'pending' }}" style="margin-top:8px">
                    {{ ucfirst($user->getRoleNames()->first() ?? 'user') }}
                </span>
            </div>
        </div>

        <div class="card mt-16">
            <div class="card-body" style="display:flex;flex-direction:column;gap:10px">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span class="text-sm text-muted">Member since</span>
                    <span class="text-sm font-500">{{ $user->created_at->format('M j, Y') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span class="text-sm text-muted">Role</span>
                    <span class="text-sm font-500">{{ ucfirst($user->getRoleNames()->first() ?? 'user') }}</span>
                </div>
                @if($user->hasRole('user'))
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span class="text-sm text-muted">Projects submitted</span>
                    <span class="text-sm font-500">{{ $user->projects()->count() }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- RIGHT: Edit form --}}
    <div>
        <div class="card">
            <div class="card-header">
                <span class="card-title">Account Information</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" novalidate>
                    @csrf @method('PUT')

                    <div class="form-group">
                        <label class="form-label" for="name">Full Name <span class="required">*</span></label>
                        <div class="input-icon-wrap">
                            <i data-lucide="user" style="width:15px;height:15px" class="input-icon"></i>
                            <input type="text" id="name" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}"
                                required>
                        </div>
                        @error('name')
                            <span class="form-error">
                                <i data-lucide="alert-circle" style="width:12px;height:12px"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                        <div class="input-icon-wrap">
                            <i data-lucide="mail" style="width:15px;height:15px" class="input-icon"></i>
                            <input type="email" id="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}"
                                required>
                        </div>
                        @error('email')
                            <span class="form-error">
                                <i data-lucide="alert-circle" style="width:12px;height:12px"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <hr class="auth-divider">
                    <p class="text-sm text-muted" style="margin-bottom:16px">
                        Leave password fields blank to keep your current password.
                    </p>

                    <div class="form-group">
                        <label class="form-label" for="password">New Password</label>
                        <div class="input-icon-wrap" style="position:relative">
                            <i data-lucide="lock" style="width:15px;height:15px" class="input-icon"></i>
                            <input type="password" id="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Leave blank to keep current password"
                                style="padding-right:40px">
                            <button type="button" class="password-toggle" onclick="togglePwd('password', this)" tabindex="-1">
                                <i data-lucide="eye" style="width:15px;height:15px"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="form-error">
                                <i data-lucide="alert-circle" style="width:12px;height:12px"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Confirm New Password</label>
                        <div class="input-icon-wrap" style="position:relative">
                            <i data-lucide="lock" style="width:15px;height:15px" class="input-icon"></i>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control"
                                placeholder="Repeat new password"
                                style="padding-right:40px">
                            <button type="button" class="password-toggle" onclick="togglePwd('password_confirmation', this)" tabindex="-1">
                                <i data-lucide="eye" style="width:15px;height:15px"></i>
                            </button>
                        </div>
                    </div>

                    <div style="display:flex;justify-content:flex-end">
                        <button type="submit" class="btn btn-primary">
                            <i data-lucide="save" style="width:15px;height:15px"></i>
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Danger zone --}}
        <div class="card mt-16" style="border-color:#fca5a5">
            <div class="card-header" style="background:#fff5f5">
                <span class="card-title" style="color:var(--color-danger)">Sign Out</span>
            </div>
            <div class="card-body">
                <p class="text-sm text-muted" style="margin-bottom:12px">
                    Sign out of your account on this device.
                </p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i data-lucide="log-out" style="width:14px;height:14px"></i>
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function togglePwd(id, btn) {
    const input = document.getElementById(id);
    const isText = input.type === 'text';
    input.type = isText ? 'password' : 'text';
    btn.innerHTML = isText
        ? '<i data-lucide="eye" style="width:15px;height:15px"></i>'
        : '<i data-lucide="eye-off" style="width:15px;height:15px"></i>';
    lucide.createIcons();
}
</script>
@endpush

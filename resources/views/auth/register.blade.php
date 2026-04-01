@extends('layouts.auth')
@section('title', 'Create Account — Project Approval')

@section('content')
<div class="auth-card">

    <div class="auth-logo">
        <i data-lucide="layout-grid" style="width:32px;height:32px;color:var(--color-accent)"></i>
    </div>
    <h1 class="auth-title">Project Approval</h1>
    <p class="auth-subtitle">Create your account</p>

    @if($errors->any())
        <div class="alert alert-danger mb-20">
            <div class="alert-content" style="flex-direction:column;align-items:flex-start;gap:4px">
                <div style="display:flex;align-items:center;gap:8px;font-weight:600">
                    <i data-lucide="alert-circle" style="width:16px;height:16px"></i>
                    Please fix the errors below:
                </div>
                <ul style="margin:4px 0 0 24px;padding:0">
                    @foreach($errors->all() as $error)
                        <li style="font-size:13px">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <div class="form-group">
            <label class="form-label" for="name">Full Name <span class="required">*</span></label>
            <div class="input-icon-wrap">
                <i data-lucide="user" style="width:15px;height:15px" class="input-icon"></i>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                    placeholder="John Doe"
                    autocomplete="name"
                    autofocus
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
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="you@example.com"
                    autocomplete="email"
                    required>
            </div>
            @error('email')
                <span class="form-error">
                    <i data-lucide="alert-circle" style="width:12px;height:12px"></i>
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password <span class="required">*</span></label>
            <div class="input-icon-wrap" style="position:relative">
                <i data-lucide="lock" style="width:15px;height:15px" class="input-icon"></i>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Min 8 characters"
                    autocomplete="new-password"
                    required
                    style="padding-right:40px">
                <button type="button" class="password-toggle" onclick="togglePassword('password', this)" tabindex="-1">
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
            <label class="form-label" for="password_confirmation">Confirm Password <span class="required">*</span></label>
            <div class="input-icon-wrap" style="position:relative">
                <i data-lucide="lock" style="width:15px;height:15px" class="input-icon"></i>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Repeat your password"
                    autocomplete="new-password"
                    required
                    style="padding-right:40px">
                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)" tabindex="-1">
                    <i data-lucide="eye" style="width:15px;height:15px"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-full" style="height:42px;font-size:15px">
            Create Account
        </button>
    </form>

    <p class="auth-footer">
        Already have an account?
        <a href="{{ route('login') }}">Sign in</a>
    </p>
</div>

<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const isText = input.type === 'text';
    input.type = isText ? 'password' : 'text';
    btn.innerHTML = isText
        ? '<i data-lucide="eye" style="width:15px;height:15px"></i>'
        : '<i data-lucide="eye-off" style="width:15px;height:15px"></i>';
    lucide.createIcons();
}
</script>
@endsection

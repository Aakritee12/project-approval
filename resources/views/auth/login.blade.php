@extends('layouts.auth')
@section('title', 'Sign In — Project Approval')

@section('content')
<div class="auth-card">

    <div class="auth-logo">
        <i data-lucide="layout-grid" style="width:32px;height:32px;color:var(--color-accent)"></i>
    </div>
    <h1 class="auth-title">Project Approval</h1>
    <p class="auth-subtitle">Sign in to your account</p>

    @if($errors->any())
        <div class="alert alert-danger mb-20">
            <div class="alert-content">
                <i data-lucide="x-circle" style="width:16px;height:16px"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="form-group">
            <label class="form-label" for="email">Email Address</label>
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
                    autofocus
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
            <label class="form-label" for="password">Password</label>
            <div class="input-icon-wrap" style="position:relative">
                <i data-lucide="lock" style="width:15px;height:15px" class="input-icon"></i>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="••••••••"
                    autocomplete="current-password"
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
            <div class="form-check">
                <input type="checkbox" id="remember" name="remember"
                    {{ old('remember') ? 'checked' : '' }}>
                <label for="remember">Remember me</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-full" style="height:42px;font-size:15px">
            Sign In
        </button>
    </form>

    <p class="auth-footer">
        Don't have an account?
        <a href="{{ route('register') }}">Register</a>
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

<aside class="sidebar" id="sidebar">
    <nav class="sidebar-nav">
        <p class="nav-section-label">Main</p>

        @can('dashboard.view')
            @php
                $dashRoute = auth()->user()->hasRole('admin') ? 'admin.dashboard' : 'user.dashboard';
            @endphp
            <a href="{{ route($dashRoute) }}"
               class="nav-item {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" style="width:16px;height:16px"></i>
                Dashboard
            </a>
        @endcan

        @can('projects.view')
            @php
                $projectsRoute = auth()->user()->hasRole('admin') ? 'admin.projects.index' : 'user.projects.index';
            @endphp
            <a href="{{ route($projectsRoute) }}"
               class="nav-item {{ request()->routeIs('*.projects.*') && !request()->routeIs('admin.audit.*') ? 'active' : '' }}">
                <i data-lucide="folder-open" style="width:16px;height:16px"></i>
                Projects
            </a>
        @endcan

        @can('projects.approve')
            <a href="{{ route('admin.projects.index', ['status' => 'pending']) }}"
               class="nav-item {{ request()->routeIs('admin.projects.*') && request()->input('status') === 'pending' ? 'active' : '' }}">
                <i data-lucide="clipboard-check" style="width:16px;height:16px"></i>
                Pending Approvals
                @if($pendingCount > 0)
                    <span class="nav-badge">{{ $pendingCount > 99 ? '99+' : $pendingCount }}</span>
                @endif
            </a>
        @endcan

        @can('audit.view')
            <p class="nav-section-label">Administration</p>
            <a href="{{ route('admin.audit.index') }}"
               class="nav-item {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}">
                <i data-lucide="scroll-text" style="width:16px;height:16px"></i>
                Audit Logs
            </a>
        @endcan

        <p class="nav-section-label">Account</p>
        <a href="{{ route('profile.show') }}"
           class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i data-lucide="user-circle" style="width:16px;height:16px"></i>
            My Profile
        </a>
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-item" style="width:100%;border:none;background:none;cursor:pointer;text-align:left">
                <i data-lucide="log-out" style="width:16px;height:16px"></i>
                Sign Out
            </button>
        </form>
    </div>
</aside>

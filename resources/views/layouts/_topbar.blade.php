<header class="topbar">
    <div class="topbar-left">
        <button class="topbar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
            <i data-lucide="menu" style="width:20px;height:20px"></i>
        </button>
        <span class="topbar-brand">Project Approval</span>
    </div>

    <div class="topbar-right">
        @can('projects.approve')
        <button class="topbar-bell" title="Pending approvals">
            <i data-lucide="bell" style="width:18px;height:18px"></i>
            @if($pendingCount > 0)
                <span class="topbar-bell-badge">{{ $pendingCount > 9 ? '9+' : $pendingCount }}</span>
            @endif
        </button>
        @endcan

        <div class="topbar-divider"></div>

        <div class="topbar-user" id="userMenu">
            <div class="user-avatar">{{ auth()->user()->initials }}</div>
            <span class="user-name">{{ auth()->user()->name }}</span>
            <span class="user-role-badge">{{ auth()->user()->getRoleNames()->first() }}</span>
            <i data-lucide="chevron-down" style="width:16px;height:16px" class="topbar-chevron"></i>

            <div class="user-dropdown">
                <a href="{{ route('profile.show') }}">
                    <i data-lucide="user" style="width:15px;height:15px"></i>
                    My Profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">
                        <i data-lucide="log-out" style="width:15px;height:15px"></i>
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

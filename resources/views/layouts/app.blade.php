<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Grace Chapel CMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="brand-mark"><i class="bi bi-church"></i></span>
            <div>
                <div class="brand-name">Grace Chapel</div>
                <div class="brand-sub">Community Manager</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            @can('manage members')
            <a href="{{ route('members.index') }}" class="nav-item {{ request()->routeIs('members.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Members
            </a>
            @endcan

            @can('manage groups')
            <a href="{{ route('groups.index') }}" class="nav-item {{ request()->routeIs('groups.*') ? 'active' : '' }}">
                <i class="bi bi-diagram-3-fill"></i> Groups
            </a>
            @endcan

            @can('manage contributions')
            <a href="{{ route('contributions.index') }}" class="nav-item {{ request()->routeIs('contributions.*') ? 'active' : '' }}">
                <i class="bi bi-cash-coin"></i> Contributions
            </a>
            @endcan

            @can('manage pledges')
            <a href="{{ route('pledges.index') }}" class="nav-item {{ request()->routeIs('pledges.*') ? 'active' : '' }}">
                <i class="bi bi-bullseye"></i> Pledges
            </a>
            @endcan

            <a href="{{ route('events.index') }}" class="nav-item {{ request()->routeIs('events.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-event-fill"></i> Events
            </a>

            @can('manage announcements')
            <a href="{{ route('announcements.index') }}" class="nav-item {{ request()->routeIs('announcements.*') ? 'active' : '' }}">
                <i class="bi bi-megaphone-fill"></i> Announcements
            </a>
            @endcan

            @can('view reports')
            <a href="{{ route('reports.index') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-fill"></i> Reports
            </a>
            @endcan

            @role('super-admin')
            <a href="{{ route('branches.index') }}" class="nav-item {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                <i class="bi bi-building-fill"></i> Branches
            </a>
            <a href="{{ route('activity-log.index') }}" class="nav-item {{ request()->routeIs('activity-log.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Activity Log
            </a>
            <a href="{{ route('settings.edit') }}" class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="bi bi-sliders"></i> Settings
            </a>
            @endrole

            @role('member')
            <div class="nav-section-label">My Portal</div>
            <a href="{{ route('portal.profile') }}" class="nav-item {{ request()->routeIs('portal.profile') ? 'active' : '' }}">
                <i class="bi bi-person-badge-fill"></i> My Profile
            </a>
            <a href="{{ route('portal.giving') }}" class="nav-item {{ request()->routeIs('portal.giving') ? 'active' : '' }}">
                <i class="bi bi-wallet2"></i> My Giving
            </a>
            <a href="{{ route('portal.pledges') }}" class="nav-item {{ request()->routeIs('portal.pledges') ? 'active' : '' }}">
                <i class="bi bi-flag-fill"></i> My Pledges
            </a>
            <a href="{{ route('portal.events') }}" class="nav-item {{ request()->routeIs('portal.events') ? 'active' : '' }}">
                <i class="bi bi-calendar-check-fill"></i> Upcoming Events
            </a>
            @endrole
        </nav>

        <div class="sidebar-footer">
            <a href="{{ route('home') }}" class="nav-item"><i class="bi bi-box-arrow-up-right"></i> Public Site</a>
        </div>
    </aside>

    <div class="app-main">
        <header class="topbar">
            <button class="btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                <i class="bi bi-list fs-3"></i>
            </button>
            <div class="topbar-title">
                <h1>@yield('title', 'Dashboard')</h1>
                @hasSection('subtitle')<p>@yield('subtitle')</p>@endif
            </div>
            <div class="topbar-user dropdown">
                <button class="btn user-pill dropdown-toggle" data-bs-toggle="dropdown">
                    <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-gear me-2"></i>Account Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Log Out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="content">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Please fix the following:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

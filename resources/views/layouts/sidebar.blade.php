<!-- Main Sidebar Container -->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="light">

    <!-- Sidebar Brand -->
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <img src="{{ asset('logo_bg.png') }}" alt="Logo" style="opacity: 0.8; max-width:40px !important">
            <span class="brand-text fw-light">First Aid & RS</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation"
                data-accordion="false">

                @auth

                    <!-- Dashboard -->
                    @can('view_dashboard')
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link {{ Request::is('dashboard*', 'dashboard') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                    @endcan

                    <!-- Notifications -->
                    @auth
                        <li class="nav-item">
                            <a href="{{ route('notifications.index') }}" class="nav-link {{ Request::is('notifications*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-bell"></i>
                                <p>
                                    Notifications
                                    @php
                                        $unreadCount = auth()->user()->notifications()->where('read', false)->count();
                                    @endphp
                                    @if($unreadCount > 0)
                                        <span class="badge badge-danger">{{ $unreadCount }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                    @endauth


                    <!-- ================= USER MANAGEMENT ================= -->
                    @canany(['list roles', 'list permissions', 'list users'])
                        <li class="nav-item {{ Request::is('roles*', 'permissions*', 'users*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-user-lock"></i>
                                <p>User Management <i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>

                            <ul class="nav nav-treeview">

                                @can('view-any', App\Models\User::class)
                                    <li class="nav-item">
                                        <a href="{{ route('users.index') }}"
                                            class="nav-link {{ Request::is('users*') ? 'active' : '' }}">
                                            <p>Users</p>
                                        </a>
                                    </li>
                                @endcan

                                @can('list roles')
                                    <li class="nav-item">
                                        <a href="{{ route('roles.index') }}"
                                            class="nav-link {{ Request::is('roles*') ? 'active' : '' }}">
                                            <p>Roles</p>
                                        </a>
                                    </li>
                                @endcan

                                @can('list permissions')
                                    <li class="nav-item">
                                        <a href="{{ route('permissions.index') }}"
                                            class="nav-link {{ Request::is('permissions*') ? 'active' : '' }}">
                                            <p>Permissions</p>
                                        </a>
                                    </li>
                                @endcan

                            </ul>
                        </li>
                    @endcanany



                    <!-- ================= ACCIDENT MANAGEMENT ================= -->
                    @canany(['view_accident_reports', 'create_accident_reports', 'view_own_accident_reports'])
                        <li class="nav-item {{ Request::is('accidents*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-car-crash"></i>
                                <p>
                                    Accident Management
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">

                                @canany(['view_accident_reports', 'view_own_accident_reports'])
                                    <li class="nav-item">
                                        <a href="{{ route('accidents.index') }}"
                                            class="nav-link {{ Request::is('accidents') ? 'active' : '' }}">
                                            <p>Accident Reports</p>
                                        </a>
                                    </li>
                                @endcanany

                                @can('create_accident_reports')
                                    <li class="nav-item">
                                        <a href="{{ route('accidents.create') }}"
                                            class="nav-link {{ Request::is('accidents/create') ? 'active' : '' }}">
                                            <p>Report Accident</p>
                                        </a>
                                    </li>
                                @endcan

                            </ul>
                        </li>
                    @endcanany



                    <!-- ================= FIRST AID MANAGEMENT ================= -->
                    @auth
                        <li class="nav-item {{ Request::is('first-aid*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-briefcase-medical"></i>
                                <p>
                                    First Aid Management
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">

                                <li class="nav-item">
                                    <a href="{{ route('first-aid.guide') }}"
                                        class="nav-link {{ Request::is('first-aid*') ? 'active' : '' }}">
                                        <p>First Aid Guides</p>
                                    </a>
                                </li>

                            </ul>
                        </li>
                    @endauth



                    <!-- ================= EMERGENCY RESPONSE ================= -->
                    @role(['admin', 'emergency_team'])
                        <li class="nav-item {{ Request::is('emergency-dispatches*', 'incident-map*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-ambulance"></i>
                                <p>
                                    Emergency Response
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">

                                @can('view_emergency_dispatches')
                                    <li class="nav-item">
                                        <a href="{{ route('emergency-dispatches.index') }}"
                                            class="nav-link {{ Request::is('emergency-dispatches*') ? 'active' : '' }}">
                                            <p>Emergency Dispatch</p>
                                        </a>
                                    </li>
                                @endcan

                                @role('admin')
                                    <li class="nav-item">
                                        <a href="{{ route('incident-map.index') }}"
                                            class="nav-link {{ Request::is('incident-map*') ? 'active' : '' }}">
                                            <p>Incident Map</p>
                                        </a>
                                    </li>
                                @endrole

                            </ul>
                        </li>
                    @endrole



                    <!-- ================= CLINICAL MANAGEMENT ================= -->
                    @role(['admin', 'healthcare_professional'])
                        <li class="nav-item {{ Request::is('clinical-reviews*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-user-md"></i>
                                <p>
                                    Clinical Management
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">

                                @can('review_accident_reports')
                                    <li class="nav-item">
                                        <a href="{{ route('clinical-reviews.index') }}"
                                            class="nav-link {{ Request::is('clinical-reviews*') ? 'active' : '' }}">
                                            <p>Clinical Reviews</p>
                                        </a>
                                    </li>
                                @endcan

                            </ul>
                        </li>
                    @endrole



                    <!-- ================= REPORTS & ANALYTICS ================= -->
                    @role('admin')
                        <li class="nav-item {{ Request::is('reports*', 'analytics*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-chart-bar"></i>
                                <p>
                                    Reports & Analytics
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">

                                @can('view_analytics')
                                    <li class="nav-item">
                                        <a href="{{ route('reports.accident-statistics') }}"
                                            class="nav-link {{ Request::is('reports/accident-statistics*') ? 'active' : '' }}">
                                            <p>Accident Statistics</p>
                                        </a>
                                    </li>
                                @endcan

                                @can('view_analytics')
                                    <li class="nav-item">
                                        <a href="{{ route('reports.response-performance') }}"
                                            class="nav-link {{ Request::is('reports/response-performance*') ? 'active' : '' }}">
                                            <p>Response Performance</p>
                                        </a>
                                    </li>
                                @endcan

                                @can('view_analytics')
                                    <li class="nav-item">
                                        <a href="{{ route('reports.incident-heatmap') }}"
                                            class="nav-link {{ Request::is('reports/incident-heatmap*') ? 'active' : '' }}">
                                            <p>Incident Heatmap</p>
                                        </a>
                                    </li>
                                @endcan

                            </ul>
                        </li>
                    @endrole



                    <!-- ================= SYSTEM SETTINGS ================= -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-cog"></i>
                            <p>System Settings</p>
                        </a>
                    </li>
                @endauth

            </ul>
        </nav>
    </div>
</aside>

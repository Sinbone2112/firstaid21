<!-- Main Sidebar Container -->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="light">

    <!-- Sidebar Brand -->
    <div class="sidebar-brand">
        <a href="{{ route('home') }}" class="brand-link">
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
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link">
                            <i class="nav-icon bi bi-speedometer"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>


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
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-car-crash"></i>
                            <p>
                                Accident Management
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <p>Accident Reports</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <p>Accident Types</p>
                                </a>
                            </li>

                        </ul>
                    </li>



                    <!-- ================= FIRST AID MANAGEMENT ================= -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-briefcase-medical"></i>
                            <p>
                                First Aid Management
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <p>First Aid Guides</p>
                                </a>
                            </li>

                        </ul>
                    </li>



                    <!-- ================= EMERGENCY RESPONSE ================= -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-ambulance"></i>
                            <p>
                                Emergency Response
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <p>Emergency Dispatch</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <p>Incident Map</p>
                                </a>
                            </li>

                        </ul>
                    </li>



                    <!-- ================= CLINICAL MANAGEMENT ================= -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-user-md"></i>
                            <p>
                                Clinical Management
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <p>Clinical Reviews</p>
                                </a>
                            </li>

                        </ul>
                    </li>



                    <!-- ================= REPORTS & ANALYTICS ================= -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>
                                Reports & Analytics
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <p>Accident Reports</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <p>Response Statistics</p>
                                </a>
                            </li>

                        </ul>
                    </li>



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

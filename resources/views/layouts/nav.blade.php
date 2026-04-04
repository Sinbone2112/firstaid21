      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
          <!--begin::Container-->
          <div class="container-fluid">
              <!--begin::Start Navbar Links-->
              <ul class="navbar-nav">
                  <li class="nav-item">
                      <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                          <i class="fas fa-list"></i>
                      </a>
                  </li>
                  <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Home</a></li>
                  <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Contact</a></li>
              </ul>
              <!--end::Start Navbar Links-->
              <!--begin::End Navbar Links-->
              <ul class="navbar-nav ms-auto">
                  <!--begin::Navbar Search-->
                  <li class="nav-item">
                      <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                          <i class="bi bi-search"></i>
                      </a>
                  </li>
                  <!--end::Navbar Search-->
                  <!--begin::Notifications Dropdown Menu-->
                  <li class="nav-item dropdown">
                      <a class="nav-link" href="{{ route('notifications.index') }}">
                          @php
                              $unreadCount = auth()->user()->notifications()->where('read', false)->count();
                          @endphp
                          <i class="bi bi-bell-fill"></i>
                          <span class="navbar-badge badge text-bg-warning">{{ $unreadCount }}</span>
                      </a>
                  </li>
                  <!--begin::Fullscreen Toggle-->
                  <li class="nav-item">
                      <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                          <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                          <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                      </a>
                  </li>
                  <ul class="navbar-nav ml-auto">
                      <li class="nav-item dropdown">

                          <a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
                              {{ Auth::user()->name ?? '-' }}
                          </a>

                          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                              <span class="dropdown-item dropdown-header"> My profile </span>
                              <div class="dropdown-divider"></div>
                              <a href="/user/profile" class="dropdown-item">
                                  <i class="fas fa-user mr-2"></i>Profile
                              </a>
                              <a href="#" id="change-room" class="dropdown-item change-room">
                                  <i class="fa fa-exchange-alt"></i>
                                  Change Room
                                  <span class="badge badge-info">Current room:Opd 1</span>

                              </a>
                              <div class="dropdown-divi#der"></div>
                          </div>

                      </li>

                      <li class="nav-item">
                          <a href="{{ route('logout') }}"
                              onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                              title="Logout" class="nav-link">
                              <i class="fa fa-sign-out-alt" aria-hidden="true"></i>Logout
                          </a>
                          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                              @csrf
                          </form>
                      </li>


                  </ul>
              </ul>
              <!--end::End Navbar Links-->
          </div>
          <!--end::Container-->
      </nav>
      <!--end::Header-->

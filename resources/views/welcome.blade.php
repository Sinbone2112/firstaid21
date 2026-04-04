<!DOCTYPE html>
<html lang="en">
  <head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
   <title>{{ config('app.name', 'First Aid & Accident Reporting System') }}</title>
   <meta name="csrf-token" content="{{ csrf_token() }}">
   <!-- Project Theme (AdminLTE + Fonts/Icons) -->
   <link rel="preload" href="{{ asset('dist/css/adminlte.css') }}" as="style" />
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
         integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" media="print"
         onload="this.media='all'" />
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
   <link rel="stylesheet" href="{{ asset('dist/css/adminlte.css') }}" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

     body {
       font-family: 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
      background-color: #ffffff;
      scroll-behavior: smooth;
      color: #1e2a3e;
    }

    /* Jimha Health Bureau theme colors: deep teal + healthcare green accent */
    :root {
      --jimma-primary: #0B4F6C;
      --jimma-primary-dark: #073b51;
      --jimma-accent: #20A39E;
      --jimma-light-bg: #F0F7F4;
      --jimma-warning: #E07A5F;
    }

    .navbar {
      background: rgba(255, 255, 255, 0.98);
      backdrop-filter: blur(8px);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02), 0 1px 0 rgba(0, 0, 0, 0.05);
      transition: all 0.2s ease;
    }

    .hero-section {
      background: linear-gradient(135deg, #F0F7F4 0%, #E6F3EF 100%);
      position: relative;
      overflow: hidden;
    }

    .hero-section::before {
      content: '';
      position: absolute;
      top: -20%;
      right: -10%;
      width: 350px;
      height: 350px;
      background: radial-gradient(circle, rgba(32, 163, 158, 0.08) 0%, rgba(32, 163, 158, 0) 70%);
      border-radius: 50%;
      z-index: 0;
    }

    .btn-primary-jimma {
      background: var(--jimma-primary);
      border: none;
      padding: 12px 32px;
      font-weight: 600;
      letter-spacing: -0.2px;
      border-radius: 40px;
      transition: all 0.2s ease;
      box-shadow: 0 8px 20px rgba(11, 79, 108, 0.25);
    }

    .btn-primary-jimma:hover {
      background: var(--jimma-primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 14px 28px rgba(11, 79, 108, 0.3);
    }

    .btn-outline-jimma {
      border: 1.5px solid var(--jimma-primary);
      color: var(--jimma-primary);
      border-radius: 40px;
      padding: 10px 28px;
      font-weight: 500;
      transition: all 0.2s;
    }

    .btn-outline-jimma:hover {
      background: var(--jimma-primary);
      color: white;
      transform: translateY(-2px);
    }

    .feature-card {
      border: none;
      border-radius: 32px;
      background: white;
      transition: all 0.25s ease;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.03), 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    .feature-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 25px 40px -12px rgba(11, 79, 108, 0.15);
      border: 1px solid rgba(11, 79, 108, 0.1);
    }

    .icon-circle {
      width: 64px;
      height: 64px;
      background: #E6F3EF;
      border-radius: 32px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: var(--jimma-primary);
      font-size: 28px;
      margin-bottom: 1.25rem;
    }

    .stat-badge {
      background: rgba(11, 79, 108, 0.08);
      border-radius: 40px;
      padding: 0.3rem 1rem;
      font-size: 0.85rem;
      font-weight: 500;
      color: var(--jimma-primary);
      display: inline-block;
    }

    .testimonial-card {
      background: #ffffff;
      border-radius: 2rem;
      transition: all 0.2s;
      border: 1px solid #edf2f7;
    }
 
     /* Mobile app mockup */
     .phone-mockup {
       width: 280px;
       max-width: 100%;
       aspect-ratio: 9 / 19.5;
       background: #0b0b0b;
       border-radius: 36px;
       padding: 14px;
       box-shadow: 0 30px 60px rgba(0,0,0,0.25), 0 8px 16px rgba(0,0,0,0.12);
       border: 1px solid rgba(0,0,0,0.08);
       position: relative;
       display: inline-block;
     }
     .phone-mockup .phone-screen {
       width: 100%;
       height: 100%;
       border-radius: 28px;
       overflow: hidden;
       position: relative;
       background: #000;
     }
     .phone-mockup .phone-screen img {
       width: 100%;
       height: 100%;
       object-fit: cover;
       display: block;
     }
     .phone-mockup .phone-notch {
       position: absolute;
       top: 8px;
       left: 50%;
       transform: translateX(-50%);
       width: 120px;
       height: 16px;
       background: #0b0b0b;
       border-bottom-left-radius: 12px;
       border-bottom-right-radius: 12px;
     }
     @media (min-width: 992px) {
       .phone-mockup {
         width: 320px;
       }
     }

     /* Desktop/browser mockup */
     .desktop-mockup {
       max-width: 720px;
       background: #ffffff;
       border-radius: 16px;
       box-shadow: 0 25px 60px rgba(0,0,0,0.12), 0 8px 20px rgba(0,0,0,0.08);
       border: 1px solid rgba(0,0,0,0.06);
       overflow: hidden;
     }
     .desktop-mockup .desktop-header {
       height: 44px;
       background: #f5f6f8;
       border-bottom: 1px solid rgba(0,0,0,0.06);
       display: flex;
       align-items: center;
       padding: 0 12px;
       gap: 8px;
     }
     .desktop-mockup .desktop-header .dot {
       width: 12px;
       height: 12px;
       border-radius: 50%;
       display: inline-block;
     }
     .desktop-mockup .desktop-screen img {
       width: 100%;
       height: auto;
       display: block;
     }

    .footer {
      background: #0A2F3A;
      color: #CDE3E8;
      border-top: 1px solid rgba(255,255,255,0.05);
    }

    .emergency-banner {
      background: var(--jimma-warning);
      color: white;
      border-radius: 60px;
      padding: 8px 20px;
      font-weight: 500;
      font-size: 0.85rem;
    }

    .jimma-header-badge {
      background: white;
      border-radius: 100px;
      padding: 6px 18px;
      font-weight: 500;
      color: var(--jimma-primary);
      box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }

    @media (max-width: 768px) {
      .hero-section {
        text-align: center;
      }
      .btn-primary-jimma, .btn-outline-jimma {
        width: 100%;
        text-align: center;
        margin-bottom: 12px;
      }
    }

    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }
    ::-webkit-scrollbar-thumb {
      background: var(--jimma-primary);
      border-radius: 10px;
    }
  </style>
</head>
<body>

<!-- Navbar with Jimma Health Bureau branding -->
 <nav class="navbar navbar-expand-lg sticky-top py-3 bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold fs-3" href="#" style="color: var(--jimma-primary);">
      <i class="fas fa-heartbeat me-2" style="color: var(--jimma-accent);"></i>Jimma<span style="font-weight: 600; color: var(--jimma-primary-dark);">HealthBureau</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-2">
        <li class="nav-item"><a class="nav-link fw-semibold" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" href="#features">Features</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" href="#modules">Modules</a></li>
      </ul>
      <div class="d-flex gap-2">
        @auth
          @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('admin.accidents.create') }}" class="btn btn-primary-jimma rounded-pill px-4"><i class="fas fa-flag-checkered me-1"></i> Report Incident</a>
          @elseif(auth()->user()->can('create_accident_reports'))
            <a href="{{ route('accidents.create') }}" class="btn btn-primary-jimma rounded-pill px-4"><i class="fas fa-flag-checkered me-1"></i> Report Incident</a>
          @else
            <a href="{{ route('dashboard') }}" class="btn btn-primary-jimma rounded-pill px-4"><i class="fas fa-tachometer-alt me-1"></i> Dashboard</a>
          @endif
        @else
          <a href="{{ route('login') }}" class="btn btn-primary-jimma rounded-pill px-4"><i class="fas fa-sign-in-alt me-1"></i> Login</a>
        @endauth
      </div>
    </div>
  </div>
</nav>

<!-- Hero Section with Jimma Health Bureau context -->
<section class="hero-section py-5 overflow-hidden">
  <div class="container py-lg-4 py-3">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 order-lg-1 order-2">
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="stat-badge"><i class="fas fa-building me-1"></i> Jimma Health Bureau Official</span>
          <span class="stat-badge"><i class="fas fa-map-marker-alt me-1"></i> South West Ethiopia</span>
        </div>
        <h1 class="display-4 fw-bold mb-3" style="line-height: 1.2; letter-spacing: -0.02em;">First Aid & Accident Reporting <br>for Jimma's Health Network</h1>
        <p class="lead text-secondary mb-4">Built specifically for Jimma Health Bureau — empowering health facilities, rural clinics, and emergency responders with real-time incident logging, guided first aid, and data-driven public health insights.</p>
        <div class="d-flex flex-wrap gap-3 align-items-center">
           @auth
             <a href="{{ route('dashboard') }}" class="btn btn-primary-jimma rounded-pill px-5 py-3 fs-6"><i class="fas fa-tachometer-alt me-2"></i>Go to dashboard</a>
           @else
             <a href="{{ route('login') }}" class="btn btn-primary-jimma rounded-pill px-5 py-3 fs-6"><i class="fas fa-sign-in-alt me-2"></i>Login</a>
             <a href="{{ route('register') }}" class="btn btn-outline-jimma rounded-pill px-4 py-3 fs-6"><i class="fas fa-user-plus me-2"></i>Create account</a>
           @endauth
        </div>
        <div class="mt-5 d-flex flex-wrap gap-4 align-items-center">
        </div>
      </div>
      <div class="col-lg-6 order-lg-2 order-1 text-center text-lg-end">
        <div class="desktop-mockup d-inline-block ms-lg-auto">
          <div class="desktop-header">
            <span class="dot red"></span>
            <span class="dot yellow"></span>
            <span class="dot green"></span>
          </div>
          <div class="desktop-screen">
            <img src="{{ asset('images/jimma-health-bureau-dashboard.png') }}" alt="Jimma Health Bureau first aid dashboard">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

 <!-- Features Section - tailored to Jimma Health Bureau needs -->
<section id="features" class="py-5 py-md-6 bg-white">
  <div class="container py-4">
    <div class="text-center mb-5">
      <span class="stat-badge mb-2"><i class="fas fa-microphone-alt me-1"></i> Designed for Jimma Bureau</span>
      <h2 class="display-6 fw-bold mt-2">Complete incident management for the health system</h2>
      <p class="text-secondary col-lg-7 mx-auto">From Jimma Medical Center to rural health posts — unified reporting, first aid protocols, and district-level oversight.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4">
        <div class="feature-card card h-100 p-4">
          <div class="icon-circle"><i class="fas fa-notes-medical"></i></div>
          <h4 class="fw-bold">Localized first aid guides</h4>
          <p class="text-secondary">Step-by-step emergency care in Amharic & Afan Oromo, plus visual aids adapted for Jimma's community health workers.</p>
          <div class="mt-auto pt-3"><span class="badge bg-light text-dark rounded-pill">+ dual language</span></div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="feature-card card h-100 p-4">
          <div class="icon-circle"><i class="fas fa-file-alt"></i></div>
          <h4 class="fw-bold">Accident reporting for facilities</h4>
          <p class="text-secondary">Digital logs for hospitals, health centers, and clinics. Track incidents, generate reports for Jimma Health Bureau HQ.</p>
          <div class="mt-auto pt-3"><span class="badge bg-light text-dark rounded-pill">DHIS2 integration ready</span></div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="feature-card card h-100 p-4">
          <div class="icon-circle"><i class="fas fa-bell"></i></div>
          <h4 class="fw-bold">Emergency escalation & ambulance</h4>
          <p class="text-secondary">Direct alert to Jimma zone emergency coordination center. Real-time location sharing for faster ambulance dispatch.</p>
          <div class="mt-auto pt-3"><span class="badge bg-light text-dark rounded-pill">24/7 coordination</span></div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="feature-card card h-100 p-4">
          <div class="icon-circle"><i class="fas fa-chart-pie"></i></div>
          <h4 class="fw-bold">Bureau-wide analytics</h4>
          <p class="text-secondary">Monitor trends, identify hotspots, and allocate resources using built-in dashboards and exportable reports.</p>
          <div class="mt-auto pt-3"><a href="{{ route('reports.accident-statistics') }}" class="btn btn-sm btn-outline-jimma rounded-pill"><i class="fas fa-chart-line me-1"></i> View analytics</a></div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="feature-card card h-100 p-4">
          <div class="icon-circle"><i class="fas fa-mobile-alt"></i></div>
          <h4 class="fw-bold">Offline-first for rural areas</h4>
          <p class="text-secondary">Works without internet in remote kebeles. Data syncs when connectivity returns — built for Jimma's diverse geography.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="feature-card card h-100 p-4">
          <div class="icon-circle"><i class="fas fa-lock"></i></div>
          <h4 class="fw-bold">HIPAA & Ethiopian data law</h4>
          <p class="text-secondary">Patient data and incident reports encrypted, role-based access for JHB administrators and facility heads.</p>
        </div>
      </div>
    </div>
  </div>
</section>

 <!-- Modules mapped to project functionalities -->
 <section id="modules" class="py-5" style="background: var(--jimma-light-bg);">
   <div class="container py-3">
     <div class="text-center mb-4">
       <span class="stat-badge mb-2"><i class="fas fa-cubes me-1"></i> Core modules</span>
       <h2 class="h2 fw-bold">Everything you need to run the program</h2>
     </div>
     <div class="row g-3">
       <div class="col-md-6 col-lg-3">
         <div class="feature-card card h-100 p-3">
           <div class="icon-circle"><i class="fas fa-truck-medical"></i></div>
           <h5 class="fw-semibold">Emergency Dispatches</h5>
           <p class="text-secondary">Create, assign, and track dispatches with status updates.</p>
           <a href="{{ route('emergency-dispatches.index') }}" class="btn btn-outline-jimma btn-sm rounded-pill"><i class="fas fa-list me-1"></i> View</a>
         </div>
       </div>
       <div class="col-md-6 col-lg-3">
         <div class="feature-card card h-100 p-3">
           <div class="icon-circle"><i class="fas fa-user-doctor"></i></div>
           <h5 class="fw-semibold">Clinical Reviews</h5>
           <p class="text-secondary">Healthcare professionals review and update cases.</p>
           <a href="{{ route('clinical-reviews.index') }}" class="btn btn-outline-jimma btn-sm rounded-pill"><i class="fas fa-stethoscope me-1"></i> Open</a>
         </div>
       </div>
       <div class="col-md-6 col-lg-3">
         <div class="feature-card card h-100 p-3">
           <div class="icon-circle"><i class="fas fa-clipboard-list"></i></div>
           <h5 class="fw-semibold">Accident Reports</h5>
           <p class="text-secondary">List and create incident reports with geo-location.</p>
           <div class="d-flex gap-2">
             <a href="{{ route('accidents.index') }}" class="btn btn-outline-jimma btn-sm rounded-pill"><i class="fas fa-list me-1"></i> List</a>
             @auth
               @if(auth()->user()->hasRole('admin'))
                 <a href="{{ route('admin.accidents.create') }}" class="btn btn-primary-jimma btn-sm rounded-pill"><i class="fas fa-plus me-1"></i> New</a>
               @elseif(auth()->user()->can('create_accident_reports'))
                 <a href="{{ route('accidents.create') }}" class="btn btn-primary-jimma btn-sm rounded-pill"><i class="fas fa-plus me-1"></i> New</a>
               @endif
             @endauth
           </div>
         </div>
       </div>
       <div class="col-md-6 col-lg-3">
         <div class="feature-card card h-100 p-3">
           <div class="icon-circle"><i class="fas fa-shield-alt"></i></div>
           <h5 class="fw-semibold">Users & Roles</h5>
           <p class="text-secondary">Manage users, roles and permissions (Spatie).</p>
           <div class="d-flex gap-2">
             <a href="{{ route('users.index') }}" class="btn btn-outline-jimma btn-sm rounded-pill"><i class="fas fa-users me-1"></i> Users</a>
             <a href="{{ route('roles.index') }}" class="btn btn-outline-jimma btn-sm rounded-pill"><i class="fas fa-user-shield me-1"></i> Roles</a>
           </div>
         </div>
       </div>
     </div>
   </div>
 </section>

<!-- Impact stats with Jimma context -->
<section class="py-4 border-bottom border-top bg-white">
  <div class="container">
    <div class="row text-center g-4">
      <div class="col-sm-6 col-md-3">
        <div class="display-4 fw-bold" style="color: var(--jimma-primary);">45+</div>
        <p class="text-secondary mb-0">health facilities connected</p>
      </div>
      <div class="col-sm-6 col-md-3">
        <div class="display-4 fw-bold" style="color: var(--jimma-primary);">210+</div>
        <p class="text-secondary mb-0">incidents reported (pilot)</p>
      </div>
      <div class="col-sm-6 col-md-3">
        <div class="display-4 fw-bold" style="color: var(--jimma-primary);">32%</div>
        <p class="text-secondary mb-0">faster emergency response</p>
      </div>
      <div class="col-sm-6 col-md-3">
        <div class="display-4 fw-bold" style="color: var(--jimma-primary);">6</div>
        <p class="text-secondary mb-0">woredas active rollout</p>
      </div>
    </div>
  </div>
</section>



<!-- Footer with Jimma Health Bureau details -->
<footer class="footer pt-5 pb-4">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-5">
        <div class="d-flex align-items-center gap-2 mb-3">
          <i class="fas fa-heartbeat fs-3" style="color: var(--jimma-accent);"></i>
          <span class="fs-3 fw-bold text-white">Jimma Health Bureau</span>
        </div>
        <p class="small opacity-75">Official First Aid & Accident Reporting System — enhancing emergency response and public health surveillance across Jimma Zone.</p>
        <div class="d-flex gap-3 mt-3">
          <a href="#" class="text-white-50"><i class="fab fa-twitter fa-lg"></i></a>
          <a href="#" class="text-white-50"><i class="fab fa-linkedin fa-lg"></i></a>
          <a href="#" class="text-white-50"><i class="fab fa-github fa-lg"></i></a>
        </div>
      </div>
      <div class="col-md-2 col-6">
        <h6 class="text-white fw-semibold mb-3">System</h6>
        <ul class="list-unstyled small">
          <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Features</a></li>
          <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">For health facilities</a></li>
          <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Data privacy</a></li>
        </ul>
      </div>
      <div class="col-md-2 col-6">
        <h6 class="text-white fw-semibold mb-3">Resources</h6>
        <ul class="list-unstyled small">
          <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">First aid guides</a></li>
          <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">JHB reports</a></li>
          <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Training portal</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h6 class="text-white fw-semibold mb-3">Bureau emergency line</h6>
        <p class="small text-white-50"><i class="fas fa-phone-alt me-2"></i> +251-471-112-345<br><i class="fas fa-envelope me-2"></i> incidents@jimmahb.gov.et</p>
        <div class="mt-2"><span class="badge bg-warning text-dark px-3 py-2"><i class="fas fa-ambulance me-1"></i> 24/7 Incident hotline</span></div>
      </div>
    </div>
    <hr class="opacity-25 mt-4">
    <div class="row align-items-center">
      <div class="col-md-6 text-center text-md-start small opacity-75">
        &copy; 2025 Jimma Health Bureau — Integrated First Aid & Accident Reporting System. All data protected.
      </div>
      <div class="col-md-6 text-center text-md-end small">
        <a href="#" class="text-white-50 text-decoration-none me-3">Bureau policy</a>
        <a href="#" class="text-white-50 text-decoration-none">Terms of use</a>
      </div>
    </div>
  </div>
</footer>

 <!-- Project JS (AdminLTE stack) -->
 <script src="{{ asset('dist/js/jquery.min.js') }}"></script>
 <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
 <script src="{{ asset('dist/js/adminlte.js') }}"></script>
</body>
</html>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'StudentHub')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>

<body>

    @auth
    <aside class="sidebar">

        <div class="brand">
            STUDENT<span>HUB.</span>
        </div>

        <div class="sidebar-menu">

            <div class="menu-label">MAIN MENU</div>

            <nav class="nav flex-column">

                <a href="{{ route('students.index') }}"
                   class="nav-link {{ request()->routeIs('students.index') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('students.index') }}"
                   class="nav-link {{ request()->routeIs('students.*') && !request()->routeIs('students.index') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Students</span>
                </a>

                <a href="#" class="nav-link">
                    <i class="bi bi-book"></i>
                    <span>Courses</span>
                </a>

                <a href="#" class="nav-link">
                    <i class="bi bi-graph-up"></i>
                    <span>Reports</span>
                </a>

            </nav>

            <div class="menu-label settings-label">SETTINGS</div>

            <nav class="nav flex-column">
                <a href="#" class="nav-link">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>
            </nav>

        </div>

        <div class="sidebar-bottom">

            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf

                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>

            <div class="sidebar-footer">

                <div class="footer-icon">
                    <i class="bi bi-mortarboard"></i>
                </div>

                <div class="footer-text">
                    <h6>StudentHub</h6>
                    <small>Management System</small>
                </div>

            </div>

        </div>

    </aside>
    @endauth

    <main class="{{ auth()->check() ? 'main-content' : 'guest-content' }}">

        <header class="topbar">

            <div class="topbar-left">

                <h1 class="page-heading">
                    @yield('page-heading', auth()->check() ? 'Dashboard' : 'StudentHub')
                </h1>

                <p class="page-subtitle">
                    @auth
                        Welcome back! Here's what's happening today.
                    @else
                        Welcome to StudentHub Admin Portal.
                    @endauth
                </p>

            </div>

            @auth
            <div class="profile">

                <div class="notification-icon">
                    <i class="bi bi-bell"></i>
                </div>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="profile-details">
                    <div class="profile-name">{{ auth()->user()->name }}</div>
                    <div class="profile-role">Administrator</div>
                </div>

            </div>
            @endauth

        </header>

        <section class="page-content">
            @yield('content')
        </section>

        <footer class="text-center text-secondary small mt-5 pb-3">
            © {{ date('Y') }} StudentHub. All rights reserved.
        </footer>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

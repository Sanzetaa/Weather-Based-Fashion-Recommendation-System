<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard | Weather Fashion')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4F46E5;
            --primary-dark: #4338CA;
            --sidebar-bg: #1E293B;
            --sidebar-text: #94A3B8;
            --sidebar-active: #F8FAFC;
            --content-bg: #F1F5F9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--content-bg);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
        }

        .sidebar-header {
            padding: 2rem;
            font-size: 1.25rem;
            font-weight: 800;
            color: white;
            text-decoration: none;
            display: block;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-nav {
            flex: 1;
            padding: 1.5rem 0;
        }

        .nav-item {
            padding: 0.75rem 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            color: var(--sidebar-text);
            text-decoration: none;
            transition: all 0.2s;
            font-weight: 500;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(255,255,255,0.05);
            color: var(--sidebar-active);
        }

        .nav-item i {
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .logout-btn {
            width: 100%;
            padding: 0.75rem;
            background: rgba(239, 68, 68, 0.1);
            color: #F87171;
            border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.2);
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 2.5rem;
        }

        .top-bar {
            background: white;
            padding: 1rem 2.5rem;
            position: fixed;
            top: 0;
            right: 0;
            left: 260px;
            z-index: 10;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            position: relative;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.5rem;
            transition: background 0.2s;
        }

        .admin-profile:hover {
            background: #F8FAFC;
        }

        .admin-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #E2E8F0;
        }

        .admin-info {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .admin-name {
            font-weight: 700;
            color: #1E293B;
            font-size: 0.9rem;
        }

        /* Profile Dropdown */
        .profile-dropdown-content {
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            min-width: 200px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            border-radius: 0.75rem;
            border: 1px solid #E2E8F0;
            overflow: hidden;
            z-index: 100;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }

        /* Buffer to bridge the gap between trigger and dropdown */
        .admin-profile::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            height: 15px;
        }

        .admin-profile:hover .profile-dropdown-content {
            opacity: 1;
            visibility: visible;
            transform: translateY(5px);
            pointer-events: auto;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1.25rem;
            color: #475569;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background 0.2s, color 0.2s;
            border: none;
            width: 100%;
            text-align: left;
            background: none;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background: #F8FAFC;
            color: var(--primary);
        }

        .dropdown-item i {
            font-size: 1rem;
            color: #64748B;
            transition: color 0.2s;
        }

        .dropdown-item:hover i {
            color: var(--primary);
        }

        .dropdown-divider {
            height: 1px;
            background: #F1F5F9;
            margin: 0;
        }

        .dropdown-item.logout {
            color: #EF4444;
        }

        .dropdown-item.logout i {
            color: #EF4444;
        }

        .dropdown-item.logout:hover {
            background: #FEF2F2;
            color: #B91C1C;
        }

        .dropdown-item.logout:hover i {
            color: #B91C1C;
        }

        .content-wrapper {
            margin-top: 5rem;
        }

        /* Utility Classes */
        .card {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <a href="/" class="sidebar-header">
            Weather Fashion
        </a>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="{{ route('admin.products.index') }}" class="nav-item {{ request()->routeIs('admin.*products*') ? 'active' : '' }}">
                <i class="fas fa-box"></i> Products
            </a>
            <a href="{{ route('admin.orders.index') }}" class="nav-item {{ request()->routeIs('admin.*orders*') ? 'active' : '' }}">
                <i class="fas fa-shopping-bag"></i> Orders
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="nav-item {{ request()->routeIs('admin.*reviews*') ? 'active' : '' }}">
                <i class="fas fa-star"></i> Reviews
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.*users*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Users
            </a>
            <a href="{{ route('admin.contacts.index') }}" class="nav-item {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                <i class="fas fa-envelope"></i> Messages
            </a>
            <a href="{{ route('admin.shipping.index') }}" class="nav-item {{ request()->routeIs('admin.shipping.*') ? 'active' : '' }}">
                <i class="fas fa-truck"></i> Shipping
            </a>
        </nav>
        <div class="sidebar-footer">
            <p style="color: #475569; font-size: 0.75rem; text-align: center;">&copy; {{ date('Y') }} Weather Fashion Admin</p>
        </div>
    </aside>

    <div class="main-content">
        <header class="top-bar">
            <div class="admin-profile">
                <img src="{{ auth()->user()->profile_image_url }}" alt="" class="admin-avatar">
                <div class="admin-info">
                    <span class="admin-name">{{ auth()->user()->name }}</span>
                </div>
                <i class="fas fa-chevron-down" style="font-size: 0.7rem; color: #64748B;"></i>

                <div class="profile-dropdown-content">
                    <a href="{{ route('home') }}" class="dropdown-item">
                        <i class="fas fa-external-link-alt"></i> Visit Store
                    </a>
                    <a href="{{ route('profile.show') }}" class="dropdown-item">
                        <i class="fas fa-user-circle"></i> My Profile
                    </a>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item logout">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>
        <main class="content-wrapper">
            @if(session('success'))
                <div style="background: #D1FAE5; color: #065F46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; border-left: 4px solid #10B981;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background: #FEE2E2; color: #991B1B; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; border-left: 4px solid #EF4444;">
                    {{ session('error') }}
                </div>
            @endif

            @yield('admin_content')
        </main>
    </div>
</body>
</html>

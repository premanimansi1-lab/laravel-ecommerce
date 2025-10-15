<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <!-- Custom Page CSS -->
    @yield('styles')
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* Navbar */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #343a40;
            color: white;
            padding: 0.8rem 1rem;
            position: fixed;
            top: 0;
            left: 200px; /* sidebar width */
            right: 0;
            z-index: 1000;
        }

        nav span {
            font-weight: bold;
        }

        nav button {
            background: none;
            border: none;
            color: #f8f9fa;
            cursor: pointer;
            font: inherit;
        }

        nav button:hover {
            text-decoration: underline;
        }

        /* Sidebar */
        .sidebar {
            margin: 0;
            padding: 0;
            width: 200px;
            background-color: #f1f1f1;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            overflow: auto;
            padding-top: 60px; /* navbar ki jagah */
        }

        .sidebar a {
            display: block;
            color: black;
            padding: 14px 20px;
            text-decoration: none;
        }
        
        .sidebar a.active {
            background-color: #1613ad;
            color: white;
        }

        .sidebar a:hover:not(.active) {
            background-color: #555;
            color: white;
        }

        /* Content Area */
        .content {
            margin-left: 200px;
            padding: 80px 20px 20px; /* navbar ke liye upar space */
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        @media screen and (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding-top: 0;
            }
            nav {
                left: 0;
            }
            .content {
                margin-left: 0;
                padding-top: 120px;
            }
        }

    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="#">Users</a>
        <a href="{{ route('admin.category') }}">Categories</a>
        <a href="#">Orders</a>
        <a href="{{ route('admin.product.add') }}">Products</a>
        <a href="#">Settings</a>
    </div>

    <!-- Navbar -->
    <nav>
        <div>
            <span>Welcome, {{ Auth::user()->name }}</span>
        </div>
        <div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="content">
        @yield('content')
    </div>
</body>
</html>

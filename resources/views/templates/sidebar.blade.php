<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            display: flex;
            margin: 0;
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar {
            width: 220px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0d6efd, #0b5ed7);
            color: white;
            transition: all 0.3s ease;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 20px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .sidebar-header h3 {
            font-size: 1.2rem;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .sidebar-header small {
            font-size: 0.8rem;
            opacity: 0.8;
            display: block;
            transition: all 0.3s;
        }

        .nav-custom {
            padding: 15px 10px;
        }

        .nav-item {
            margin-bottom: 5px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            padding: 12px 15px !important;
            border-radius: 8px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            font-weight: 500;
        }

        .nav-link i {
            min-width: 25px;
            text-align: center;
            font-size: 1.1rem;
        }

        .dropdown-menu-custom {
            background-color: white;
            border: none;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-left: 10px !important;
        }

        .dropdown-item {
            padding: 10px 15px;
            color: #333;
            transition: all 0.2s;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .user-info {
            padding: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
            display: flex;
            align-items: center;
        }

        .avatar img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .name {
            margin-left: 10px;
        }

        .name p {
            margin: 0;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .main-content {
            margin-left: 220px;
            padding: 20px;
            width: calc(100% - 220px);
            transition: all 0.3s ease;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        @if (Auth::check() && Auth::user()->role == 'admin')
            <div class="sidebar-header">
                <h3><i class="fas fa-ticket-alt"></i> <span>Penjualan Tiket Wikrama Festival</span></h3>
                <small class="text-white-50"><span>Sistem Penjualan Tiket</span></small>
            </div>

            <div class="nav-custom">
                <div class="nav-item">
                    <a class="nav-link active" href="{{ route('admin.dashboard')}}">
                        <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                    </a>
                </div>

                <div class="nav-item">
                    <li class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-database"></i> <span>Data Master</span>
                    </li>
                    <ul class="dropdown-menu dropdown-menu-custom">
                        <li><a class="dropdown-item" href="{{ route('admin.users.index')}}"><i class="fas fa-users"></i> <span>Data
                                    Petugas</span></a>
                        </li>
                        <li><a class="dropdown-item" href="{{ route('admin.tickets.index')}}"><i class="fas fa-ticket-alt"></i> <span>Data
                                    Tiket</span></a>
                        </li>
                    </ul>
                </div>

                <div class="user-info">
                    <div class="avatar">
                        <img src="{{ asset('images/Logosis.jpg') }}" alt="Admin Avatar">
                    </div>
                    <div class="name">
                        <p>{{ Auth::user()->name }}</p>
                    </div>
                </div>

                <div class="nav-item">
                    <a class="nav-link" href="{{ route('logout') }}">
                        <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                    </a>
                </div>
            </div>
        @else
            <div class="sidebar-header">
                <h3><i class="fas fa-ticket-alt"></i> <span>Schedule Wikrama Festival</span></h3>
                <small class="text-white-50"><span>Sistem Penjualan Tiket</span></small>
            </div>
            <div class="nav-custom">
                <div class="nav-item">
                    <a class="nav-link active" href="{{ route('staff.dashboard')}}">
                        <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-database"></i> <span>Data Master</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-custom">
                        <li><a class="dropdown-item" href="{{ route('staff.schedules.index')}}"><i class="fas fa-users"></i> <span>Data
                                    Schedule</span></a>
                        </li>
                    </ul>
                </div>

                <div class="user-info">
                    <div class="avatar">
                        <img src="{{ asset('images/Logosis.jpg') }}" alt="Staff Avatar">
                    </div>
                    <div class="name">
                        <p>{{ Auth::user()->name }}</p>
                    </div>
                </div>

                <div class="nav-item">
                    <a class="nav-link" href="{{ route('logout') }}">
                        <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                    </a>
                </div>
            </div>
        @endif
    </div>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>

</html>

<!DOCTYPE html>
<html>
<head>
    <title>Account Codes Reference</title>

    <!-- ✅ Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            width: 220px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #212529;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: #ccc;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #343a40;
            color: #fff;
        }

        .active-link {
            background-color: #0d6efd;
            color: #fff !important;
        }

        /* Content */
        .main-content {
            margin-left: 220px;
            padding: 20px;
        }

        .logo {
            color: #fff;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<!-- 🔷 SIDEBAR -->
<div class="sidebar">
    <div class="logo">Account Codes Referencing</div>

    <a href="/" class="{{ request()->is('/') ? 'active-link' : '' }}">
        🏠 Insert Data
    </a>

    <a href="/view" class="{{ request()->is('view') ? 'active-link' : '' }}">
        📊 View Data
    </a>
</div>

<!-- 🔷 MAIN CONTENT -->
<div class="main-content">
    @yield('content')
</div>

</body>
</html>
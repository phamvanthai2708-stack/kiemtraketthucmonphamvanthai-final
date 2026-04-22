<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trang Quản Trị - Hệ Thống Bán Hàng</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Core CSS -->
    <link href="{{ asset('source/admin/bower_components/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="{{ asset('source/admin/bower_components/metisMenu/dist/metisMenu.min.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('source/admin/dist/css/sb-admin-2.css') }}" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="{{ asset('source/admin/bower_components/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css">
    
    <style>
        :root {
            --primary-blue: #3b71ca;
            --sidebar-bg: #2b50d8;
            --sidebar-hover: #3f66f2;
            --sidebar-active: #1e3bb3;
            --light-gray: #f4f7fe;
            --text-dark: #2d3748;
            --text-muted: #718096;
        }

        body {
            font-family: 'Inter', sans-serif !important;
            background-color: var(--light-gray);
            color: var(--text-dark);
            margin: 0;
            overflow-x: hidden;
        }

        #wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background-color: var(--sidebar-bg);
            color: #fff;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(0,0,0,0.05);
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            background: #fff;
            color: var(--sidebar-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-weight: 800;
            font-size: 18px;
        }

        .brand-text h4 {
            margin: 0;
            color: #fff;
            font-size: 16px;
            font-weight: 700;
        }

        .brand-text p {
            margin: 0;
            color: rgba(255,255,255,0.6);
            font-size: 12px;
        }

        .sidebar-menu {
            flex: 1;
            padding: 20px 0;
            overflow-y: auto;
        }

        .menu-label {
            padding: 10px 24px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: rgba(255,255,255,0.5);
            letter-spacing: 1px;
        }

        .sidebar-menu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu ul li a {
            padding: 12px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.8) !important;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .sidebar-menu ul li a:hover {
            background: var(--sidebar-hover);
            color: #fff !important;
        }

        .sidebar-menu ul li.active > a {
            background: var(--sidebar-active);
            color: #fff !important;
            border-left: 4px solid #fff;
        }

        .nav-second-level {
            background: rgba(0,0,0,0.1);
        }

        .nav-second-level li a {
            padding-left: 52px !important;
            font-size: 13px !important;
            opacity: 0.8;
        }

        .sidebar-footer {
            padding: 20px;
            background: rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        /* Top Navbar */
        .topbar {
            height: 70px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .page-title-box h4 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
        }

        .breadcrumb {
            margin: 0;
            background: transparent;
            padding: 0;
            font-size: 13px;
        }

        /* Main Content */
        #page-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            max-height: 100vh;
        }

        .content-body {
            padding: 30px;
            flex: 1;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            padding: 30px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: transparent;
            padding: 0;
            border: none;
        }

        .card-title h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
        }

        .card-title p {
            margin: 5px 0 0 0;
            color: var(--text-muted);
            font-size: 14px;
        }

        /* Table */
        .table thead th {
            border-top: none;
            border-bottom: 2px solid #f4f7fe;
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 15px;
        }

        .table tbody td {
            padding: 20px 15px;
            vertical-align: middle;
            border-top: 1px solid #f4f7fe;
            font-size: 14px;
        }

        /* Buttons */
        .btn-add-new {
            background: var(--primary-blue);
            color: #fff;
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-add-new:hover {
            background: #2b50d8;
            color: #fff;
            transform: translateY(-2px);
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border: 1px solid transparent;
            transition: all 0.2s;
        }

        .btn-edit-outline {
            color: var(--primary-blue);
            border-color: #e0e7ff;
        }

        .btn-edit-outline:hover {
            background: #f0f7ff;
        }

        .btn-delete-outline {
            color: #ef4444;
            border-color: #fee2e2;
        }

        .btn-delete-outline:hover {
            background: #fef2f2;
        }

        footer {
            padding: 20px 30px;
            text-align: center;
            color: var(--text-muted);
            font-size: 13px;
            background: transparent;
        }
    </style>
    @yield('css')
</head>
<body>
    <div id="wrapper">
        @include('admin.header')
        @yield('content')
    </div>
    <!-- jQuery -->
    <script src="{{ asset('source/admin/bower_components/jquery/dist/jquery.js') }}"></script>
    <script src="{{ asset('source/admin/bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <!-- Metis Menu Plugin JavaScript -->
    <script src="{{ asset('source/admin/bower_components/metisMenu/dist/metisMenu.min.js') }}"></script>
    <!-- Custom Theme JavaScript -->
    <script src="{{ asset('source/admin/dist/js/sb-admin-2.js') }}"></script>
    @yield('script')
</body>
</html>

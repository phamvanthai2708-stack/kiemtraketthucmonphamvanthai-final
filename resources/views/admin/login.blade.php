<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Đăng nhập Hệ Thống Quản Trị</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="{{ asset('source/admin/bower_components/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.98);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
            width: 100%;
            max-width: 400px;
            animation: fadeIn 0.6s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .login-card h3 {
            text-align: center;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
        }
        .login-card p {
            text-align: center;
            color: #718096;
            margin-bottom: 30px;
        }
        .form-control {
            border-radius: 10px;
            padding: 14px;
            height: auto;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #4e73df;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
        }
        .btn-login {
            background: #4e73df;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-weight: 700;
            color: white;
            font-size: 16px;
            margin-top: 10px;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background: #2e59d9;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(78, 115, 223, 0.3);
            color: white;
        }
        .alert {
            border-radius: 10px;
            border: none;
            font-weight: 500;
        }
        .brand-logo {
            text-align: center;
            margin-bottom: 15px;
        }
        .brand-logo i {
            font-size: 48px;
            color: #4e73df;
        }
    </style>
    <!-- Custom Fonts -->
    <link href="{{ asset('source/admin/bower_components/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="login-card">
        <div class="brand-logo">
            <i class="fa fa-shield"></i>
        </div>
        <h3>QUẢN TRỊ VIÊN</h3>
        <p>Vui lòng đăng nhập để tiếp tục</p>
        
        @if(Session::has('flag'))
            <div class="alert alert-{{ Session::get('flag') }}">
                <i class="fa fa-info-circle"></i> {{ Session::get('thongbao') ?? Session::get('message') }}
            </div>
        @endif
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin-bottom: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.postLogin') }}" method="post">
            @csrf
            <div class="form-group" style="margin-bottom: 20px;">
                <label style="font-weight: 600; color: #4a5568; margin-bottom: 8px;">Địa chỉ Email</label>
                <input class="form-control" placeholder="admin@gmail.com" name="email" type="email" autofocus required>
            </div>
            <div class="form-group" style="margin-bottom: 25px;">
                <label style="font-weight: 600; color: #4a5568; margin-bottom: 8px;">Mật khẩu</label>
                <input class="form-control" placeholder="******" name="password" type="password" required>
            </div>
            <button type="submit" class="btn btn-login btn-block">ĐĂNG NHẬP NGAY</button>
        </form>
    </div>
</body>
</html>

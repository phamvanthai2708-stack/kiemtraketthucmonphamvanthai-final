@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <header class="topbar">
        <div class="topbar-left" style="display: flex; align-items: center; gap: 20px;">
            <i class="fa fa-bars" style="font-size: 20px; color: #666; cursor: pointer;"></i>
            <div class="page-title-box">
                <h4>Thêm mới danh mục sản phẩm</h4>
                <div class="breadcrumb">
                    <span style="color: #999;">Dashboard</span> 
                    <span style="color: #ccc; margin: 0 8px;">></span> 
                    <span style="color: #666;">Thêm mới danh mục</span>
                </div>
            </div>
        </div>
        <div class="topbar-right" style="display: flex; align-items: center; gap: 25px;">
            <div style="position: relative;">
                <i class="fa fa-bell-o" style="font-size: 20px; color: #666;"></i>
                <span style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: #fff; font-size: 10px; padding: 2px 5px; border-radius: 10px; font-weight: 700;">3</span>
            </div>
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="text-align: right;">
                    <div style="font-weight: 700; font-size: 14px;">Admin</div>
                    <div style="font-size: 11px; color: #999;">Quản trị viên</div>
                </div>
                <div style="width: 35px; height: 35px; background: #4e73df; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa fa-user"></i>
                </div>
            </div>
        </div>
    </header>

    <div class="content-body">
        @if ($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 25px; border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <ul style="margin-bottom: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card" style="max-width: 800px; margin: 0 auto;">
            <div class="card-header">
                <div class="card-title">
                    <h2>Nhập thông tin danh mục</h2>
                    <p>Vui lòng điền đầy đủ các thông tin bên dưới để tạo danh mục mới</p>
                </div>
            </div>

            <form action="{{ route('admin.postCateAdd') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 25px;">
                    <label style="font-weight: 600; color: #4a5568; margin-bottom: 10px; display: block;">Tên danh mục <span style="color: red;">*</span></label>
                    <input class="form-control" name="name" placeholder="Ví dụ: Bánh ngọt, Bánh mặn..." required style="border-radius: 10px; padding: 12px; border: 1px solid #e2e8f0; height: auto;" />
                </div>
                
                <div class="form-group" style="margin-bottom: 25px;">
                    <label style="font-weight: 600; color: #4a5568; margin-bottom: 10px; display: block;">Mô tả danh mục</label>
                    <textarea class="form-control" rows="5" name="description" placeholder="Nhập mô tả ngắn về danh mục này..." style="border-radius: 10px; border: 1px solid #e2e8f0; padding: 12px;"></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 35px;">
                    <label style="font-weight: 600; color: #4a5568; margin-bottom: 10px; display: block;">Hình ảnh (Tên file hoặc URL)</label>
                    <div class="input-group">
                        <span class="input-group-addon" style="border-radius: 10px 0 0 10px; border: 1px solid #e2e8f0; border-right: none;"><i class="fa fa-image"></i></span>
                        <input class="form-control" name="image" placeholder="example.jpg" style="border-radius: 0 10px 10px 0; padding: 12px; border: 1px solid #e2e8f0; height: auto;" />
                    </div>
                </div>
                
                <div style="border-top: 1px solid #f4f7fe; padding-top: 25px; display: flex; gap: 15px;">
                    <button type="submit" class="btn-add-new" style="border: none; cursor: pointer;">
                        <i class="fa fa-save"></i> Lưu danh mục
                    </button>
                    <button type="reset" class="btn-action" style="padding: 10px 20px; background: #f8fafc; border: 1px solid #e2e8f0; color: #64748b; border-radius: 10px;">
                        Làm mới
                    </button>
                    <a href="{{ route('admin.getCateList') }}" class="btn-action" style="padding: 10px 20px; background: #fff; border: 1px solid #fee2e2; color: #ef4444; border-radius: 10px; margin-left: auto; text-decoration: none;">
                        Hủy bỏ
                    </a>
                </div>
            </form>
        </div>
    </div>

    <footer>
        © 2024 Hệ Thống Quản Trị. Tất cả quyền được bảo lưu.
    </footer>
</div>
@endsection

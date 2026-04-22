@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <header class="topbar">
        <div class="topbar-left" style="display: flex; align-items: center; gap: 20px;">
            <i class="fa fa-bars" style="font-size: 20px; color: #666; cursor: pointer;"></i>
            <div class="page-title-box">
                <h4>Quản lý danh mục sản phẩm</h4>
                <div class="breadcrumb">
                    <span style="color: #999;">Dashboard</span> 
                    <span style="color: #ccc; margin: 0 8px;">></span> 
                    <span style="color: #666;">Danh mục sản phẩm</span>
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
        @if(session('success'))
            <div class="alert alert-success alert-dismissible" style="margin-bottom: 25px; border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <i class="fa fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <h2>Danh sách danh mục sản phẩm</h2>
                    <p>Quản lý và tổ chức các danh mục sản phẩm của hệ thống</p>
                </div>
                <a href="{{ route('admin.getCateAdd') }}" class="btn-add-new">
                    <i class="fa fa-plus"></i> Thêm danh mục mới
                </a>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th width="10%">MÃ ID</th>
                            <th width="20%">TÊN DANH MỤC</th>
                            <th width="50%">MÔ TẢ</th>
                            <th width="20%" class="text-right">HÀNH ĐỘNG</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cates as $cate)
                        <tr>
                            <td style="color: #999;">#{{ $cate->id }}</td>
                            <td style="font-weight: 600; color: #3b71ca;">{{ $cate->name }}</td>
                            <td style="color: #666; font-size: 13px; line-height: 1.6;">
                                {{ Str::limit($cate->description, 120) }}
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.getCateEdit', $cate->id) }}" class="btn-action btn-edit-outline">
                                    <i class="fa fa-pencil"></i> Sửa
                                </a>
                                <a href="{{ route('admin.getCateDelete', $cate->id) }}" class="btn-action btn-delete-outline" style="margin-left: 8px;" onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');">
                                    <i class="fa fa-trash-o"></i> Xóa
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 30px;">
                <div style="color: #999; font-size: 13px;">Hiển thị {{ $cates->count() }} danh mục</div>
                <nav>
                    <ul class="pagination" style="margin: 0;">
                        <li class="page-item disabled"><a class="page-link" href="#" style="border-radius: 8px 0 0 8px; color: #ccc;">Trước</a></li>
                        <li class="page-item active"><a class="page-link" href="#" style="background: #2b50d8; border-color: #2b50d8;">1</a></li>
                        <li class="page-item disabled"><a class="page-link" href="#" style="border-radius: 0 8px 8px 0; color: #ccc;">Sau</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <footer>
        © 2024 Hệ Thống Quản Trị. Tất cả quyền được bảo lưu.
    </footer>
</div>
@endsection

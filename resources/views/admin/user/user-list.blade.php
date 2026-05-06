@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Người dùng <small style="color: #718096; font-size: 60%;">Danh sách</small></h1>
            </div>
            
            <div class="col-lg-12 mb-3" style="margin-bottom: 20px;">
                <a href="{{ route('admin.getUserAdd') }}" class="btn btn-primary" style="background: #2a5298; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600; box-shadow: 0 4px 6px rgba(42, 82, 152, 0.3);">
                    <i class="fa fa-plus"></i> Thêm người dùng mới
                </a>
            </div>

            <div class="col-lg-12">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible" style="background-color: #c6f6d5; color: #2f855a; border: none;">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <i class="fa fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover" id="dataTables-example">
                        <thead>
                            <tr align="center">
                                <th>ID</th>
                                <th>Họ tên</th>
                                <th>Email</th>
                                <th>Số điện thoại</th>
                                <th>Quyền hạn</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr class="odd gradeX" align="center">
                                <td>#{{ $user->id }}</td>
                                <td>{{ $user->full_name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone }}</td>
                                <td>
                                    @if($user->level == 1) <span class="label label-danger">Quản trị viên</span>
                                    @elseif($user->level == 2) <span class="label label-warning">Nhân viên</span>
                                    @else <span class="label label-success">Khách hàng</span>
                                    @endif
                                </td>
                                <td class="center">
                                    <a href="{{ route('admin.getUserEdit', $user->id) }}" class="btn btn-custom btn-edit"><i class="fa fa-pencil"></i> Sửa</a>
                                    <a href="{{ route('admin.getUserDelete', $user->id) }}" class="btn btn-custom btn-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này?');"><i class="fa fa-trash-o"></i> Xóa</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

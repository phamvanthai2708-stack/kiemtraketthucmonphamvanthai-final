@extends('banhang.layout.master')
@section('content')
<div class="container">
    <div id="content">
        <h2>Trang Cá Nhân</h2>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        <div class="row">
            <div class="col-sm-6">
                <h4>Cập nhật thông tin</h4>
                <form action="{{ route('profile.post') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Họ tên</label>
                        <input type="text" name="full_name" class="form-control" value="{{ $user->full_name }}">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" value="{{ $user->email }}" readonly>
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại</label>
                        <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                    </div>
                    <div class="form-group">
                        <label>Địa chỉ</label>
                        <input type="text" name="address" class="form-control" value="{{ $user->address }}">
                    </div>
                    <div class="form-group">
                        <label>Mật khẩu mới (Bỏ trống nếu không đổi)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                </form>
            </div>

            <div class="col-sm-6">
                <h4>Lịch sử đơn hàng</h4>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bills as $bill)
                        <tr>
                            <td>#{{ $bill->id }}</td>
                            <td>{{ $bill->date_order }}</td>
                            <td>{{ number_format($bill->total) }}đ</td>
                            <td><span class="label label-info">{{ $bill->status }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

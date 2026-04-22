@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="page-header">
            <h1 style="margin: 0;">Quản Lý Đơn Hàng <small style="color: #858796; font-size: 60%; font-weight: 400;">Danh sách</small></h1>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <i class="fa fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <ul class="nav nav-tabs" style="margin-bottom: 20px;">
            <li class="{{ $status == 'tất cả' ? 'active' : '' }}"><a href="{{ route('admin.getBillList', ['status' => 'tất cả']) }}">Tất cả</a></li>
            <li class="{{ $status == 'mới' ? 'active' : '' }}"><a href="{{ route('admin.getBillList', ['status' => 'mới']) }}">Mới</a></li>
            <li class="{{ $status == 'đang giao' ? 'active' : '' }}"><a href="{{ route('admin.getBillList', ['status' => 'đang giao']) }}">Đang giao</a></li>
            <li class="{{ $status == 'đã giao' ? 'active' : '' }}"><a href="{{ route('admin.getBillList', ['status' => 'đã giao']) }}">Đã giao</a></li>
            <li class="{{ $status == 'đã hủy' ? 'active' : '' }}"><a href="{{ route('admin.getBillList', ['status' => 'đã hủy']) }}">Đã hủy</a></li>
        </ul>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover" id="dataTables-example">
                    <thead>
                        <tr align="center">
                            <th>Mã Đơn</th>
                            <th>Tên Khách Hàng</th>
                            <th>Ngày Đặt</th>
                            <th>Tổng Tiền</th>
                            <th>Thanh Toán</th>
                            <th>Trạng Thái</th>
                            <th>Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bills as $bill)
                        <tr align="center">
                            <td style="font-weight: 600;">#{{ $bill->id }}</td>
                            <td>{{ $bill->customer->name ?? 'Không xác định' }}</td>
                            <td>{{ \Carbon\Carbon::parse($bill->date_order)->format('d/m/Y') }}</td>
                            <td style="color: #e74a3b; font-weight: 700;">{{ number_format($bill->total) }}đ</td>
                            <td>{{ $bill->payment }}</td>
                            <td>
                                @if($bill->status == 'mới') <span class="label label-primary" style="background-color: #4e73df;">Mới</span>
                                @elseif($bill->status == 'đang giao') <span class="label label-warning" style="background-color: #f6c23e;">Đang Giao</span>
                                @elseif($bill->status == 'đã giao') <span class="label label-success" style="background-color: #1cc88a;">Đã Giao</span>
                                @elseif($bill->status == 'đã hủy') <span class="label label-danger" style="background-color: #e74a3b;">Đã Hủy</span>
                                @else <span class="label label-default">{{ $bill->status }}</span>
                                @endif
                            </td>
                            <td class="center">
                                <a href="{{ route('admin.getBillDetail', $bill->id) }}" class="btn btn-default" style="color: #4e73df; border: 1px solid #e3e6f0;">
                                    <i class="fa fa-eye"></i> Chi tiết
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

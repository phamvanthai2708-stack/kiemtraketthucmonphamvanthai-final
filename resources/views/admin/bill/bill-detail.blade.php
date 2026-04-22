@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Order Detail <small style="color: #718096; font-size: 60%;">#{{ $bill->id }}</small></h1>
            </div>

            <div class="col-lg-12">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible" style="background-color: #c6f6d5; color: #2f855a; border: none;">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <i class="fa fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif
                
                <div class="panel panel-default" style="border-radius: 8px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div class="panel-body" style="padding: 30px;">
                        <div class="row">
                            <div class="col-md-6">
                                <h3 style="margin-top:0;">Customer Information</h3>
                                <table class="table">
                                    <tr><th>Name:</th><td>{{ $bill->customer->name ?? 'N/A' }}</td></tr>
                                    <tr><th>Gender:</th><td>{{ $bill->customer->gender ?? 'N/A' }}</td></tr>
                                    <tr><th>Email:</th><td>{{ $bill->customer->email ?? 'N/A' }}</td></tr>
                                    <tr><th>Phone:</th><td>{{ $bill->customer->phone_number ?? 'N/A' }}</td></tr>
                                    <tr><th>Address:</th><td>{{ $bill->customer->address ?? 'N/A' }}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h3 style="margin-top:0;">Order Information</h3>
                                <table class="table">
                                    <tr><th>Order ID:</th><td>#{{ $bill->id }}</td></tr>
                                    <tr><th>Date:</th><td>{{ \Carbon\Carbon::parse($bill->date_order)->format('d/m/Y') }}</td></tr>
                                    <tr><th>Total:</th><td style="color:#c53030;font-weight:bold;">{{ number_format($bill->total) }}đ</td></tr>
                                    <tr><th>Payment:</th><td>{{ $bill->payment }}</td></tr>
                                    <tr><th>Note:</th><td>{{ $bill->note }}</td></tr>
                                </table>
                                
                                <form action="{{ route('admin.postBillUpdateStatus', $bill->id) }}" method="POST" style="margin-top: 20px;">
                                    @csrf
                                    <div class="input-group">
                                        <select name="status" class="form-control" style="border-radius: 8px 0 0 8px;">
                                            <option value="mới" {{ $bill->status == 'mới' ? 'selected' : '' }}>Mới</option>
                                            <option value="đang giao" {{ $bill->status == 'đang giao' ? 'selected' : '' }}>Đang Giao</option>
                                            <option value="đã giao" {{ $bill->status == 'đã giao' ? 'selected' : '' }}>Đã Giao</option>
                                            <option value="đã hủy" {{ $bill->status == 'đã hủy' ? 'selected' : '' }}>Đã Hủy</option>
                                        </select>
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary" type="submit" style="background:#2a5298;border:none;border-radius:0 8px 8px 0;">Update Status</button>
                                        </span>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <hr>
                        <h3>Products</h3>
                        <table class="table table-hover">
                            <thead>
                                <tr style="background:#f4f7fc;">
                                    <th>#</th>
                                    <th>Product Name</th>
                                    <th>Image</th>
                                    <th>Unit Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bill->bill_detail as $index => $detail)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $detail->product->name ?? 'N/A' }}</td>
                                    <td>
                                        @if(isset($detail->product->image))
                                            <img src="{{ asset('source/image/product/'.$detail->product->image) }}" height="50">
                                        @endif
                                    </td>
                                    <td>{{ number_format($detail->unit_price) }}đ</td>
                                    <td>{{ $detail->quantity }}</td>
                                    <td style="font-weight:bold;">{{ number_format($detail->unit_price * $detail->quantity) }}đ</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        <a href="{{ route('admin.getBillList') }}" class="btn btn-default" style="border-radius:8px; margin-top:20px;">Back to List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

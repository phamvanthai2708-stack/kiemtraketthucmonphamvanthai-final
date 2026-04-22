@extends('master')
@section('content')
<div class="container">
    <div id="content">
        <h2>Danh sách Yêu thích</h2>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Giá</th>
                        <th>Mua ngay</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($wishlist as $id => $item)
                    <tr>
                        <td><img src="{{ asset('source/image/product/'.$item['image']) }}" height="50"></td>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ number_format($item['unit_price']) }}đ</td>
                        <td><a href="{{ route('addToCart', $id) }}" class="btn btn-primary">Thêm vào giỏ</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

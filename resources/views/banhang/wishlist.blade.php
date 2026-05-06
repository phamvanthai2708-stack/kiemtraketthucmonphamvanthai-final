@extends('banhang.layout.master')
@section('content')
<div class="container">
    <div id="content">
        <div class="space20">&nbsp;</div>
        <h2>Danh sách Yêu thích</h2>
        <div class="space20">&nbsp;</div>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(count($wishlist) > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Giá</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($wishlist as $id => $item)
                    <tr>
                        <td><img src="image/product/{{ $item['image'] }}" height="80" style="object-fit: cover;"></td>
                        <td style="vertical-align: middle; font-weight: bold;">{{ $item['name'] }}</td>
                        <td style="vertical-align: middle;">{{ number_format($item['unit_price']) }}đ</td>
                        <td style="vertical-align: middle;">
                            <a href="{{ route('addToCart', $id) }}" class="beta-btn primary">Thêm vào giỏ <i class="fa fa-chevron-right"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <div class="alert alert-info">Danh sách yêu thích của bạn đang trống.</div>
        @endif
        <div class="space40">&nbsp;</div>
    </div>
</div>
@endsection

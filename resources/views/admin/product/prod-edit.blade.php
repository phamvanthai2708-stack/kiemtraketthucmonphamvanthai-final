@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Sản phẩm <small style="color: #718096; font-size: 60%;">Chỉnh sửa</small></h1>
            </div>
            
            <div class="col-lg-12">
                <div class="panel panel-default" style="border-radius: 8px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div class="panel-body" style="padding: 30px;">
                        <form action="{{ route('admin.postProductEdit', $product->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>Tên sản phẩm</label>
                                <input class="form-control" name="name" value="{{ $product->name }}" required />
                            </div>
                            <div class="form-group">
                                <label>Danh mục</label>
                                <select class="form-control" name="id_type">
                                    @foreach($cates as $cate)
                                        <option value="{{ $cate->id }}" {{ $product->id_type == $cate->id ? 'selected' : '' }}>{{ $cate->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Mô tả</label>
                                <textarea class="form-control" rows="3" name="description">{{ $product->description }}</textarea>
                            </div>
                            <div class="form-group">
                                <label>Giá gốc</label>
                                <input type="number" class="form-control" name="unit_price" value="{{ $product->unit_price }}" required />
                            </div>
                            <div class="form-group">
                                <label>Giá khuyến mãi</label>
                                <input type="number" class="form-control" name="promotion_price" value="{{ $product->promotion_price }}" />
                            </div>
                            <div class="form-group">
                                <label>Đơn vị (cái/hộp/...)</label>
                                <input class="form-control" name="unit" value="{{ $product->unit }}" />
                            </div>
                            <div class="form-group">
                                <label>Mới (1=Có, 0=Không)</label>
                                <input type="number" class="form-control" name="new" value="{{ $product->new }}" min="0" max="1" />
                            </div>
                            <div class="form-group">
                                <label>Hình ảnh</label>
                                <input class="form-control" name="image" value="{{ $product->image }}" />
                            </div>
                            <button type="submit" class="btn btn-primary" style="background: #2a5298; border: none; border-radius: 8px;">Cập nhật sản phẩm</button>
                            <a href="{{ route('admin.getProductList') }}" class="btn btn-default" style="border-radius: 8px; float: right;">Hủy bỏ</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Slide <small style="color: #718096; font-size: 60%;">Thêm mới</small></h1>
            </div>
            
            <div class="col-lg-12">
                @if ($errors->any())
                    <div class="alert alert-danger" style="border-radius: 8px;">
                        <ul style="margin-bottom: 0;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="panel panel-default" style="border-radius: 8px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div class="panel-body" style="padding: 30px;">
                        <form action="{{ route('admin.slide.postAdd') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>Tên file hình ảnh (trong thư mục source/image/slide/)</label>
                                <input class="form-control" name="image" required />
                            </div>
                            <div class="form-group">
                                <label>Đường dẫn (Link)</label>
                                <input class="form-control" name="link" />
                            </div>
                            <button type="submit" class="btn btn-primary" style="background: #2a5298; border: none; border-radius: 8px;">Thêm slide</button>
                            <a href="{{ route('admin.slide.list') }}" class="btn btn-default" style="border-radius: 8px; float: right;">Hủy bỏ</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

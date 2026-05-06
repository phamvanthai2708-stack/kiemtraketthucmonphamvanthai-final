@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Slide <small style="color: #718096; font-size: 60%;">Danh sách</small></h1>
            </div>
            
            <div class="col-lg-12 mb-3" style="margin-bottom: 20px;">
                <a href="{{ route('admin.slide.add') }}" class="btn btn-primary" style="background: #2a5298; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600; box-shadow: 0 4px 6px rgba(42, 82, 152, 0.3);">
                    <i class="fa fa-plus"></i> Thêm slide mới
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
                    <table class="table table-hover">
                        <thead>
                            <tr align="center">
                                <th>ID</th>
                                <th>Hình ảnh</th>
                                <th>Đường dẫn (Link)</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($slides as $slide)
                            <tr class="odd gradeX" align="center">
                                <td>#{{ $slide->id }}</td>
                                <td>
                                    <img src="{{ asset('source/image/slide/'.$slide->image) }}" height="50" style="border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                </td>
                                <td>{{ $slide->link }}</td>
                                <td class="center">
                                    <a href="{{ route('admin.slide.delete', $slide->id) }}" class="btn btn-custom btn-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa slide này?');"><i class="fa fa-trash-o"></i> Xóa</a>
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

@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Product <small style="color: #718096; font-size: 60%;">Add</small></h1>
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
                        <form action="{{ route('admin.postProductAdd') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>Name</label>
                                <input class="form-control" name="name" required />
                            </div>
                            <div class="form-group">
                                <label>Category</label>
                                <select class="form-control" name="id_type">
                                    @foreach($cates as $cate)
                                        <option value="{{ $cate->id }}">{{ $cate->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control" rows="3" name="description"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Unit Price</label>
                                <input type="number" class="form-control" name="unit_price" required />
                            </div>
                            <div class="form-group">
                                <label>Promotion Price</label>
                                <input type="number" class="form-control" name="promotion_price" value="0" />
                            </div>
                            <div class="form-group">
                                <label>Unit (cái/hộp/...)</label>
                                <input class="form-control" name="unit" value="hộp" />
                            </div>
                            <div class="form-group">
                                <label>New (1=Yes, 0=No)</label>
                                <input type="number" class="form-control" name="new" value="0" min="0" max="1" />
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <input class="form-control" name="image" />
                            </div>
                            <button type="submit" class="btn btn-primary" style="background: #2a5298; border: none; border-radius: 8px;">Add Product</button>
                            <a href="{{ route('admin.getProductList') }}" class="btn btn-default" style="border-radius: 8px; float: right;">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

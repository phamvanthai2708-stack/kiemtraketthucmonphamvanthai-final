@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Product <small style="color: #718096; font-size: 60%;">List</small></h1>
            </div>
            
            <div class="col-lg-12 mb-3" style="margin-bottom: 20px;">
                <a href="{{ route('admin.getProductAdd') }}" class="btn btn-primary" style="background: #2a5298; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600; box-shadow: 0 4px 6px rgba(42, 82, 152, 0.3);">
                    <i class="fa fa-plus"></i> Add New Product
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
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Promo Price</th>
                                <th>New</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr class="odd gradeX" align="center">
                                <td>#{{ $product->id }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->product_type->name ?? 'N/A' }}</td>
                                <td>{{ number_format($product->unit_price) }}đ</td>
                                <td>{{ number_format($product->promotion_price) }}đ</td>
                                <td>{{ $product->new == 1 ? 'Yes' : 'No' }}</td>
                                <td class="center">
                                    <a href="{{ route('admin.getProductEdit', $product->id) }}" class="btn btn-custom btn-edit"><i class="fa fa-pencil"></i> Edit</a>
                                    <a href="{{ route('admin.getProductDelete', $product->id) }}" class="btn btn-custom btn-delete" onclick="return confirm('Are you sure you want to delete this product?');"><i class="fa fa-trash-o"></i> Delete</a>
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

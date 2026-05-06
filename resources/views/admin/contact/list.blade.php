@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Liên hệ <small style="color: #718096; font-size: 60%;">Danh sách</small></h1>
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
                                <th>Họ tên</th>
                                <th>Email</th>
                                <th>Tin nhắn</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($contacts as $contact)
                            <tr class="odd gradeX" align="center">
                                <td>#{{ $contact->id }}</td>
                                <td>{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ Str::limit($contact->message, 50) }}</td>
                                <td>
                                    @if($contact->status == 'Chưa liên hệ') 
                                        <span class="label label-danger">Chưa liên hệ</span>
                                    @else 
                                        <span class="label label-success">Đã liên hệ</span>
                                    @endif
                                </td>
                                <td class="center">
                                    <a href="{{ route('admin.contact.reply', $contact->id) }}" class="btn btn-custom btn-edit"><i class="fa fa-reply"></i> Phản hồi</a>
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

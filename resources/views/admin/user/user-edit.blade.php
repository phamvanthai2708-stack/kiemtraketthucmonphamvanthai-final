@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">User <small style="color: #718096; font-size: 60%;">Edit</small></h1>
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
                        <form action="{{ route('admin.postUserEdit', $user->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>Full Name</label>
                                <input class="form-control" name="full_name" value="{{ $user->full_name }}" required />
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control" name="email" value="{{ $user->email }}" required />
                            </div>
                            <div class="form-group">
                                <label>Password (Leave blank to keep current)</label>
                                <input type="password" class="form-control" name="password" />
                            </div>
                            <div class="form-group">
                                <label>Phone</label>
                                <input class="form-control" name="phone" value="{{ $user->phone }}" />
                            </div>
                            <div class="form-group">
                                <label>Address</label>
                                <input class="form-control" name="address" value="{{ $user->address }}" />
                            </div>
                            <div class="form-group">
                                <label>Level</label>
                                <select class="form-control" name="level">
                                    <option value="3" {{ $user->level == 3 ? 'selected' : '' }}>Customer (3)</option>
                                    <option value="2" {{ $user->level == 2 ? 'selected' : '' }}>Staff (2)</option>
                                    <option value="1" {{ $user->level == 1 ? 'selected' : '' }}>Admin (1)</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary" style="background: #2a5298; border: none; border-radius: 8px;">Update User</button>
                            <a href="{{ route('admin.getUserList') }}" class="btn btn-default" style="border-radius: 8px; float: right;">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

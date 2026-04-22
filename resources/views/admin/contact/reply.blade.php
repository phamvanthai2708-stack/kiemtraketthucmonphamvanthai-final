@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Contact <small style="color: #718096; font-size: 60%;">Reply</small></h1>
            </div>
            
            <div class="col-lg-12">
                <div class="panel panel-default" style="border-radius: 8px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div class="panel-body" style="padding: 30px;">
                        <div class="well">
                            <strong>From:</strong> {{ $contact->name }} ({{ $contact->email }})<br>
                            <strong>Date:</strong> {{ $contact->created_at }}<br><br>
                            <strong>Message:</strong><br>
                            <p>{{ $contact->message }}</p>
                        </div>
                        <hr>
                        <form action="{{ route('admin.contact.postReply', $contact->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>Your Reply Message</label>
                                <textarea class="form-control" rows="5" name="reply_message" required>{{ $contact->reply_message }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="background: #2a5298; border: none; border-radius: 8px;"><i class="fa fa-paper-plane"></i> Send Reply</button>
                            <a href="{{ route('admin.contact.list') }}" class="btn btn-default" style="border-radius: 8px; float: right;">Back</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

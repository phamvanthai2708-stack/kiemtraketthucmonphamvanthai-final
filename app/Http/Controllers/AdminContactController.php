<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactReplyMail;

class AdminContactController extends Controller
{
    public function getList(){
        $contacts = Contact::orderBy('created_at', 'desc')->get();
        return view('admin.contact.list', compact('contacts'));
    }

    public function getReply($id){
        $contact = Contact::findOrFail($id);
        return view('admin.contact.reply', compact('contact'));
    }

    public function postReply(Request $request, $id){
        $request->validate(['reply_message' => 'required']);
        $contact = Contact::findOrFail($id);
        $contact->reply_message = $request->reply_message;
        $contact->status = 'Đã liên hệ';
        $contact->save();

        try {
            Mail::raw($request->reply_message, function($message) use ($contact) {
                $message->to($contact->email)
                        ->subject('Phản hồi từ Ban Quản Trị');
            });
        } catch (\Exception $e) {
            return redirect()->route('admin.contact.list')->with('success', 'Đã lưu phản hồi. Nhưng gửi email thất bại: ' . $e->getMessage());
        }

        return redirect()->route('admin.contact.list')->with('success', 'Đã gửi email phản hồi thành công');
    }
}

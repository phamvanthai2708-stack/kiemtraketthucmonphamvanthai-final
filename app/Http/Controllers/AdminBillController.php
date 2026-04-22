<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Bill;
use App\Models\BillDetail;

class AdminBillController extends Controller
{
    public function getBillList(Request $request){
        $status = $request->status ?? 'tất cả';
        $query = Bill::with('customer')->orderBy('created_at', 'desc');
        if($status != 'tất cả'){
            $query->where('status', $status);
        }
        $bills = $query->get();
        return view('admin.bill.bill-list', compact('bills', 'status'));
    }

    public function getBillDetail($id){
        $bill = Bill::with(['customer', 'bill_detail.product'])->findOrFail($id);
        return view('admin.bill.bill-detail', compact('bill'));
    }

    public function postBillUpdateStatus(Request $request, $id){
        $bill = Bill::findOrFail($id);
        $bill->status = $request->status;
        $bill->save();

        // Gửi email thông báo trạng thái
        try {
            $customer = $bill->customer;
            $status = $bill->status;
            \Illuminate\Support\Facades\Mail::raw("Chào {$customer->name}, đơn hàng #{$bill->id} của bạn đã chuyển sang trạng thái: {$status}.", function($message) use ($customer) {
                $message->to($customer->email)->subject('Cập nhật trạng thái đơn hàng');
            });
        } catch (\Exception $e) {
            // log error
        }

        return redirect()->back()->with('success', 'Cập nhật trạng thái đơn hàng thành công');
    }
}

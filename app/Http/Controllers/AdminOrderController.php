<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\BillDetail;
use App\Notifications\OrderStatusUpdatedNotification;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderStatusUpdated;

class AdminOrderController extends Controller
{
    public function getList()
    {
        $bills = Bill::orderBy('created_at', 'desc')->get();
        return view('admin.bill.list', compact('bills'));
    }

    public function getDetail($id)
    {
        $bill = Bill::find($id);
        return view('admin.bill.detail', compact('bill'));
    }

    public function postUpdateStatus(Request $request, $id)
    {
        $bill = Bill::find($id);
        $bill->status = $request->status;
        $bill->save();

        // Gửi email thông báo cập nhật trạng thái đơn hàng
        try {
            Mail::to($bill->customer->email)->send(new OrderStatusUpdated($bill));
        } catch (\Exception $e) {
            \Log::error("Lỗi gửi mail cập nhật trạng thái đơn hàng: " . $e->getMessage());
        }

        // Gửi thông báo hệ thống (Hòm thư)
        if ($bill->id_user) {
            $user = \App\Models\User::find($bill->id_user);
            if ($user) {
                $user->notify(new OrderStatusUpdatedNotification($bill));
            }
        }

        return redirect()->back()->with('thongbao', 'Cập nhật trạng thái đơn hàng thành công');
    }

    public function getDelete($id)
    {
        $bill = Bill::find($id);
        $bill->delete();
        return redirect()->route('admin.billList')->with('thongbao', 'Xóa đơn hàng thành công');
    }
}

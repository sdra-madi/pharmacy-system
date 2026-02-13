<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WarehouseOrderController extends Controller
{
    /**
     * عرض جميع الطلبات الواردة لهذا المستودع
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $orders = Order::where('warehouse_id', $user->warehouse->id)
                        ->with('pharmacy', 'items.batch.medicine')
                        ->orderBy('created_at', 'desc')
                        ->get();

        return response()->json($orders);
    }

    /**
     * عرض تفاصيل طلب محدد
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();

        $order = Order::where('warehouse_id', $user->warehouse->id)
                      ->with('pharmacy', 'items.batch.medicine', 'statusHistory')
                      ->findOrFail($id);

        return response()->json($order);
    }

    /**
     * قبول الطلب
     */
    public function accept(Request $request, $id)
    {
        $user = $request->user();

        $order = Order::where('warehouse_id', $user->warehouse->id)
                      ->where('status', 'pending')
                      ->findOrFail($id);

        $order->update(['status' => 'accepted']);

        $order->statusHistory()->create([
            'status' => 'accepted',
            'changed_by' => $user->id
        ]);

        return response()->json([
            'message' => 'Order accepted successfully'
        ]);
    }

    /**
     * رفض الطلب
     */
    public function reject(Request $request, $id)
    {
        $user = $request->user();

        $order = Order::where('warehouse_id', $user->warehouse->id)
                      ->where('status', 'pending')
                      ->findOrFail($id);

        $order->update(['status' => 'rejected']);

        $order->statusHistory()->create([
            'status' => 'rejected',
            'changed_by' => $user->id
        ]);

        return response()->json([
            'message' => 'Order rejected successfully'
        ]);
    }

    /**
     * تحديث حالة الطلب (بعد القبول فقط)
     */
    public function updateStatus(Request $request, $id)
    {
        $user = $request->user();

        $request->validate([
            'status' => 'required|in:preparing,out_for_delivery,delivered'
        ]);

        $order = Order::where('warehouse_id', $user->warehouse->id)
                      ->whereNotIn('status', ['rejected','cancelled'])
                      ->findOrFail($id);

        // لا يمكن تغيير الحالة إذا لم يتم قبوله
        if ($order->status == 'pending') {
            return response()->json([
                'message' => 'Order must be accepted first'
            ], 400);
        }

        $order->update(['status' => $request->status]);

        $order->statusHistory()->create([
            'status' => $request->status,
            'changed_by' => $user->id
        ]);

        return response()->json([
            'message' => 'Order status updated successfully'
        ]);
    }
}


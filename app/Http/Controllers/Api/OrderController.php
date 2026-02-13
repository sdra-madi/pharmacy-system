<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MedicineBatch;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    /**
     * إنشاء طلب جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'payment_method' => 'required|in:cash_on_delivery,sham_cash',
            'items' => 'required|array|min:1',
            'items.*.batch_id' => 'required|exists:medicine_batches,id',
            'items.*.quantity' => 'required|integer|min:1'
        ]);

        $user = $request->user();

        DB::beginTransaction();

        try {

            $totalAmount = 0;

            $order = Order::create([
                'pharmacy_id' => $user->id,
                'warehouse_id' => $request->warehouse_id,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
                'total_amount' => 0
            ]);

            foreach ($request->items as $item) {

                $batch = MedicineBatch::lockForUpdate()->findOrFail($item['batch_id']);

                // التحقق من الحد الأدنى
                if ($item['quantity'] < $batch->minimum_order_quantity) {
                    throw new \Exception(
                        "Quantity too low for medicine: {$batch->medicine->name}, batch: {$batch->batch_number}. Minimum required is {$batch->minimum_order_quantity}."
                    );
                }

                // التحقق من الكمية
                if ($batch->quantity < $item['quantity']) {
                    throw new \Exception(
                        "Insufficient stock for medicine: {$batch->medicine->name}, batch: {$batch->batch_number}. Available: {$batch->quantity}."
                    );
                }

                $lineTotal = $batch->price * $item['quantity'];
                $totalAmount += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'medicine_batch_id' => $batch->id,
                    'quantity' => $item['quantity'],
                    'price' => $batch->price
                ]);

                // خصم الكمية
                $batch->decrement('quantity', $item['quantity']);
            }

            // تحديث المجموع
            $order->update([
                'total_amount' => $totalAmount
            ]);

            // تسجيل أول حالة
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'pending',
                'changed_by' => $user->id
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Order created successfully',
                'order_id' => $order->id,
                'total' => $totalAmount
            ], 201);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }
    public function index(Request $request)
    {
        $user = $request->user();

        $orders = $user->pharmacyOrders()
            ->with('warehouse.user:id,name,city', 'items.batch.medicine')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['orders'=> $orders]);
    }

    public function show(Request $request, $id)
    {
        $user = $request->user();

        $order = $user->pharmacyOrders()
            ->with('warehouse.user:id,name,city', 'items.batch.medicine', 'statusHistory')
            ->findOrFail($id);

        return response()->json($order);
    }

    public function cancel(Request $request, $id)
    {
        $user = $request->user();

        $order = $user->pharmacyOrders()->findOrFail($id);

        if (!in_array($order->status, ['pending', 'accepted'])) {
            return response()->json([
                'message' => 'Cannot cancel this order at current status.'
            ], 403);
        }

        $order->update(['status' => 'cancelled']);

        $order->statusHistory()->create([
            'status' => 'cancelled',
            'changed_by' => $user->id
        ]);

        return response()->json(['message' => 'Order cancelled successfully']);
    }
}

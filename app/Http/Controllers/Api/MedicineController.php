<?php

namespace App\Http\Controllers\Api;

use App\Models\Warehouse;
use App\Models\Medicine;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MedicineController extends Controller
{
    /**
     * عرض أدوية مستودع معين للصيدلية
     */
    public function byWarehouse(Request $request, $warehouseId)
    {
        $user = $request->user();

        // 1️⃣ التأكد أن المستخدم صيدلية
        if ($user->role !== 'pharmacy') {
            return response()->json([
                'message' => 'Only pharmacies can access this resource'
            ], 403);
        }

        // 2️⃣ التأكد أن المستودع موجود
        $warehouse = Warehouse::with('user')->find($warehouseId);

        if (!$warehouse) {
            return response()->json([
                'message' => 'Warehouse not found',
                'id'=>$warehouseId
            ], 404);
        }

        // 3️⃣ التأكد أن المستودع في نفس المدينة
        if ($warehouse->user->city !== $user->city) {
            return response()->json([
                'message' => 'You cannot access warehouses outside your city'
            ], 403);
        }

        // 4️⃣ جلب الأدوية التي لديها batches صالحة فقط
        $medicines = Medicine::where('warehouse_id', $warehouseId)
            ->whereHas('batches', function ($query) {
                $query->where('quantity', '>', 0)
                      ->whereDate('expiry_date', '>', now());
            })
            ->with(['batches' => function ($query) {
                $query->where('quantity', '>', 0)
                      ->whereDate('expiry_date', '>', now())
                      ->orderBy('expiry_date', 'asc');
            }])
            ->paginate(10); // pagination مهم جداً

        return response()->json([
            'warehouse' => [
                'id'   => $warehouse->id,
                'name' => $warehouse->user->name,
                'city' => $warehouse->user->city,
            ],
            'medicines' => $medicines
        ]);
    }
}



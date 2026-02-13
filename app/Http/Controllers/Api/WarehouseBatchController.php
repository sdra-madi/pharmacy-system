<?php

namespace App\Http\Controllers\Api;


use App\Models\Medicine;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\MedicineBatch;

class WarehouseBatchController extends Controller
{
    /**
     * عرض تشغيلات دواء معين
     */
    public function index(Request $request, $medicineId)
    {
        $user = $request->user();

        $medicine = Medicine::where('warehouse_id', $user->warehouse->id)
                            ->findOrFail($medicineId);

        return response()->json($medicine->batches);
    }

    /**
     * إضافة تشغيله لدواء موجود
     */
    public function store(Request $request, $medicineId)
    {
        $user = $request->user();

        $medicine = Medicine::where('warehouse_id', $user->warehouse->id)
                            ->findOrFail($medicineId);

        $request->validate([
            'batch_number' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'expiry_date' => 'required|date|after:today',
            'minimum_quantity' => 'required|integer|min:1'
        ]);

        $batch = $medicine->batches()->create([
            'batch_number' => $request->batch_number,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'expiry_date' => $request->expiry_date,
            'minimum_quantity' => $request->minimum_quantity
        ]);

        return response()->json([
            'message' => 'Batch created successfully',
            'batch' => $batch
        ], 201);
    }

    /**
     * تعديل تشغيله
     */
    public function update(Request $request, $batchId)
    {
        $user = $request->user();

        $batch = MedicineBatch::whereHas('medicine', function ($q) use ($user) {
            $q->where('warehouse_id', $user->warehouse->id);
        })->findOrFail($batchId);

        $request->validate([
            'quantity' => 'sometimes|integer|min:0',
            'price' => 'sometimes|numeric|min:0',
            'expiry_date' => 'sometimes|date|after:today',
            'minimum_quantity' => 'sometimes|integer|min:1'
        ]);

        $batch->update($request->only(
            'quantity',
            'price',
            'expiry_date',
            'minimum_quantity'
        ));

        return response()->json([
            'message' => 'Batch updated successfully',
            'batch' => $batch
        ]);
    }

    /**
     * حذف تشغيله
     */
    public function destroy(Request $request, $batchId)
    {
        $user = $request->user();

        $batch = MedicineBatch::whereHas('medicine', function ($q) use ($user) {
            $q->where('warehouse_id', $user->warehouse->id);
        })->findOrFail($batchId);

        $batch->delete();

        return response()->json([
            'message' => 'Batch deleted successfully'
        ]);
    }
}

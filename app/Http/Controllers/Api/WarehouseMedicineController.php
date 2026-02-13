<?php

namespace App\Http\Controllers\Api;

use App\Models\Medicine;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class WarehouseMedicineController extends Controller
{
    /**
     * عرض جميع أدوية المستودع
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $medicines = Medicine::where('warehouse_id', $user->warehouse->id)
            ->with('batches')
            ->get();

        return response()->json($medicines);
    }

    /**
     * إضافة دواء جديد
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'classification' => 'required|string',
            'description' => 'nullable|string',
            'manufacturer' => 'required|string',
            'photo' => 'nullable|image',
            'batches' => 'required|array|min:1',

            'batches.*.batch_number' => 'required|string',
            'batches.*.quantity' => 'required|integer|min:1',
            'batches.*.price' => 'required|numeric|min:0',
            'batches.*.expiry_date' => 'required|date|after:today',
            'batches.*.minimum_quantity' => 'required|integer|min:1'
        ]);
        DB::beginTransaction();

        try {
            $medicine = Medicine::create([
                'warehouse_id' => $user->warehouse->id,
                'name' => $request->name,
                'classification' => $request->classification,
                'description' => $request->description ?? null,
                'manufacturer' => $request->manufacturer,
                'photo' => $request->photo
            ]);
            foreach ($request->batches as $batchData) {
                $medicine->batches()->create($batchData);
            }

            DB::commit();
            return response()->json([
                'message' => 'Medicine and batches created successfully',
                'medicine' => $medicine->load('batches')
            ], 201);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * تعديل دواء
     */
    public function update(Request $request, $id)
    {
        $user = $request->user();

        $medicine = Medicine::where('warehouse_id', $user->warehouse->id)
            ->findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'classification' => 'sometimes|string',
            'description' => 'sometimes|string',
            'manufacturer' => 'sometimes|string',
            'photo' => 'nullable|image',
        ]);

        $medicine->update([
            'name' => $request->name,
            'classification' => $request->classification,
            'description' => $request->description ?? null,
            'manufacturer' => $request->manufacturer,
            'photo' => $request->photo
        ]);

        return response()->json([
            'message' => 'Medicine updated successfully',
            'medicine' => $medicine
        ]);
    }

    /**
     * حذف دواء
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user();

        $medicine = Medicine::where('warehouse_id', $user->warehouse->id)
            ->findOrFail($id);

        $medicine->delete();

        return response()->json([
            'message' => 'Medicine deleted successfully'
        ]);
    }
}

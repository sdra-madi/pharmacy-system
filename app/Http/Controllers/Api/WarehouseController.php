<?php

namespace App\Http\Controllers\Api;

use App\Models\Warehouse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WarehouseController extends Controller
{
    /**
     * عرض المستودعات الموجودة في نفس مدينة الصيدلية
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // نتأكد أن المستخدم صيدلية
        if ($user->role !== 'pharmacy') {
            return response()->json([
                'message' => 'Only pharmacies can access this resource'
            ], 403);
        }

        $warehouses = Warehouse::whereHas('user', function ($query) use ($user) {
            $query->where('city', $user->city)
                  ->where('role', 'warehouse');
        })->with('user:id,name,city,phone')
          ->get();

        return response()->json([
            'city' => $user->city,
            'warehouses' => $warehouses
        ]);
    }
}

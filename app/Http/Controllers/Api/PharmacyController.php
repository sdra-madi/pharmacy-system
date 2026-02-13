<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Warehouse;
use App\Models\Medicine;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PharmacyController extends Controller
{

    public function profile(Request $request)
    {
        return response()->json($request->user());
    }
    /**
     * تحديث معلومات الصيدلية
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name'  => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'city'  => 'sometimes|string|max:100',
        ]);

        $user->update($request->only('name', 'phone', 'city'));

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user
        ]);
    }

    /**
     * البحث عن مستودعات حسب الاسم أو المدينة
     */
    public function searchWarehouses(Request $request)
    {
        return response()->json($request->query('query'));
        $user = $request->user();

        $request->validate([
            'query' => 'required|string|max:255'
        ]);

        $query = $request->query('query');

        $warehouses = Warehouse::whereHas('user', function ($q) use ($user, $query) {
            $q->where('role', 'warehouse')
                ->where('city', $user->city) // فقط نفس المدينة
                ->where(function ($sub) use ($query) {
                    $sub->where('name', 'like', "%$query%")
                        ->orWhere('email', 'like', "%$query%");
                });
        })->with('user:id,name,city,email')->get();

        return response()->json($warehouses);
    }

    /**
     * البحث عن أدوية في المستودعات بنفس المدينة
     */
    public function searchMedicines(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'query' => 'required|string|max:255'
        ]);

        $query = $request->query('query');

        $medicines = Medicine::whereHas('warehouse.user', function ($q) use ($user) {
            $q->where('role', 'warehouse')
                ->where('city', $user->city);
        })->where('name', 'like', "%$query%")
            ->with(['warehouse.user:id,name,city'])->get();

        return response()->json($medicines);
    }
}

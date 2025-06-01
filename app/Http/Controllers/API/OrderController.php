<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    //
    

    // تحديث حالة الطلب (عادة بواسطة المورد)
    public function updateStatus(Request $request, Order $order)
    {
        // تحقق إذا المورد هو صاحب الطلب
        if ($order->supplier_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Accès refusé'], 403);
        }

        $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);

        $order->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Statut mis à jour avec succès',
            'data' => $order,
        ]);
    }

    // عرض طلبات المورد الحالي فقط
    public function indexForSupplier()
    {
        $orders = Order::with(['pharmacy', 'medicine'])
            ->where('supplier_id', auth()->id())
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders,
        ]);
    }
}

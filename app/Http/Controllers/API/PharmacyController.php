<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medicaments;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PharmacyApiController extends Controller
{
    // عرض جميع الأدوية
    public function index()
    {
        $medicines = Medicaments::all();
        return response()->json([
            'success' => true,
            'data' => $medicines,
        ]);
    }

    // عرض تفاصيل دواء معين (اختياري)
    public function show($id)
    {
        $medicine = Medicaments::find($id);

        if (!$medicine) {
            return response()->json(['success' => false, 'message' => 'Médicament non trouvé'], 404);
        }

        return response()->json(['success' => true, 'data' => $medicine]);
    }

    // إنشاء طلب جديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'quantite'        => 'required|integer|min:1',
            'medicine_id'     => 'required|exists:medicaments,id',
            'supplier_id'     => 'required|exists:users,id',
            'payment_method'  => 'required|string|max:255',
            'payment_proof'   => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // تخزين ملف إثبات الدفع
        $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');

        $medicine = Medicaments::findOrFail($data['medicine_id']);
        $totalPrice = $medicine->prix * $data['quantite'];

        $order = Order::create([
            'medicine_id'    => $data['medicine_id'],
            'supplier_id'    => $data['supplier_id'],
            'pharmacy_id'    => Auth::id(),
            'quantite'       => $data['quantite'],
            'payment_method' => $data['payment_method'],
            'payment_proof'  => $paymentProofPath,
            'total_price'    => $totalPrice,
            'status'         => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Commande envoyée avec succès',
            'data'    => $order,
        ], 201);
    }

    // عرض طلبات الصيدلية المتصلة
    public function myOrders()
    {
        $orders = Order::with(['medicine', 'supplier'])
            ->where('pharmacy_id', Auth::id())
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders,
        ]);
    }
}

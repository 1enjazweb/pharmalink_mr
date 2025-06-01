<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\medicaments;
use App\Models\Orders;

use Illuminate\Support\Facades\Storage;

class SupplierApiController extends Controller
{
    // ✅ عرض جميع الأدوية الخاصة بالمورد
    public function index(Request $request)
    {
        $medicines = $request->user()->medicaments;
        return response()->json($medicines);
    }

    // ✅ إضافة دواء
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string',
            'description' => 'required|string',
            'prix' => 'required|numeric',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'quantite' => 'required|numeric',
            'categorie' => 'required|string',
            'manufacture' => 'required|string',
            'expiration_date' => 'required|date',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('image', 'public');
        }

        $validated['supplier_id'] = $request->user()->id;

        $medicament = medicaments::create($validated);

        return response()->json($medicament, 201);
    }

    // ✅ تحديث دواء
    public function update(Request $request, $id)
    {
        $medicament = medicaments::findOrFail($id);

        if ($medicament->supplier_id !== $request->user()->id) {
            return response()->json(['error' => 'غير مصرح'], 403);
        }

        $validated = $request->validate([
            'nom' => 'required|string',
            'description' => 'required|string',
            'prix' => 'required|numeric',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'quantite' => 'required|numeric',
            'categorie' => 'required|string',
            'manufacture' => 'required|string',
            'expiration_date' => 'required|date',
        ]);

        if ($request->hasFile('photo')) {
            if ($medicament->photo && Storage::exists('public/' . $medicament->photo)) {
                Storage::delete('public/' . $medicament->photo);
            }
            $validated['photo'] = $request->file('photo')->store('image', 'public');
        }

        $medicament->update($validated);

        return response()->json($medicament);
    }

    // ✅ حذف دواء
    public function destroy(Request $request, $id)
    {
        $medicament = medicaments::findOrFail($id);

        if ($medicament->supplier_id !== $request->user()->id) {
            return response()->json(['error' => 'غير مصرح'], 403);
        }

        if ($medicament->photo && Storage::exists('public/' . $medicament->photo)) {
            Storage::delete('public/' . $medicament->photo);
        }

        $medicament->delete();

        return response()->json(['message' => 'تم حذف الدواء بنجاح']);
    }

    // ✅ عرض كل الطلبات التي استلمها هذا المورد
    public function orders(Request $request)
    {
        $orders = Orders::whereHas('medicament', function ($query) use ($request) {
            $query->where('supplier_id', $request->user()->id);
        })->with(['pharmacy', 'medicament'])->get();

        return response()->json($orders);
    }

    // ✅ قبول الطلب
    public function acceptOrder(Request $request, $id)
    {
        $order = Orders::findOrFail($id);

        if ($order->medicament->supplier_id !== $request->user()->id) {
            return response()->json(['error' => 'غير مصرح'], 403);
        }

        $order->etat = 'accepté';
        $order->save();

        return response()->json(['message' => 'تم قبول الطلب بنجاح']);
    }

    // ✅ رفض الطلب
    public function rejectOrder(Request $request, $id)
    {
        $order = Orders::findOrFail($id);

        if ($order->medicament->supplier_id !== $request->user()->id) {
            return response()->json(['error' => 'غير مصرح'], 403);
        }

        $order->etat = 'refusé';
        $order->save();

        return response()->json(['message' => 'تم رفض الطلب']);
    }
}


<?php

namespace App\Http\Controllers;
use App\Models\Orders;

use App\Models\medicaments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SupplierController extends Controller
{
    /**
     * عرض قائمة الأدوية الخاصة بالمورد المتصل.
     */
    public function index()
    {
$user = auth()->user();
        $suppliers = $user->medicaments; // فقط الأدوية الخاصة بالمورد
        return view('suppliers.index', compact('suppliers'));
    }

    /**
     * عرض نموذج إضافة دواء جديد.
     */
    public function create()
    {
        return view('suppliers.create');
    }

    /**
     * تخزين دواء جديد في قاعدة البيانات.
     */
    public function store(Request $request)
{
    $user = auth()->user();

    // تحقق من الاشتراك
    $subscription = $user->subscription;

    if (!$subscription || !$subscription->is_active || $subscription->end_date->lt(now())) {
        return redirect()->route('subscription.form')->with('error', 'عليك تجديد الاشتراك الخاص بك قبل إضافة أدوية جديدة.');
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
        $validated['photo'] = $request->file('photo')->store('image', 'public');
    }

    $validated['supplier_id'] = $user->id; // ربط الدواء بالمورد الحالي

    medicaments::create($validated);

    return redirect()->route('suppliers.index')->with('success', 'تمت إضافة الدواء بنجاح');
}


    /**
     * عرض نموذج تعديل دواء.
     */
    public function edit(string $id)
    {
        $medicament = medicaments::findOrFail($id);
        return view('suppliers.edit', compact('medicament'));
    }

    /**
     * تحديث بيانات دواء معين.
     */
    public function update(Request $request, string $id)
    {
        $supplier = medicaments::findOrFail($id);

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
                    if ($supplier->photo && Storage::exists('public/' . $supplier->photo)) {
                Storage::delete('public/' . $supplier->photo);
            }
            $validated['photo'] = $request->file('photo')->store('image', 'public');
        }

        $supplier->update($validated);

        return redirect()->route('suppliers.index')->with('success', 'تم تحديث بيانات الدواء بنجاح');
    }

    /**
     * حذف دواء معين.
     */
    public function destroy(string $id)
    {
        $supplier = medicaments::findOrFail($id);

        if ($supplier->photo && Storage::exists('public/' . $supplier->photo)) {
            Storage::delete('public/' . $supplier->photo);
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'تم حذف الدواء بنجاح');
    }
}

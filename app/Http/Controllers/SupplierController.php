<?php

namespace App\Http\Controllers;
use App\Models\Orders;
use App\Models\GlobalMedicine;
use Carbon\Carbon;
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
    $subscription = $user->subscription;

    // إذا لا يوجد اشتراك نشط
    if (!$subscription || !$subscription->is_active) {
        
        // إذا لا يوجد تاريخ نهاية تجربة، نعطيه 25 يوم من الآن
        if (!$user->trial_ends_at) {
            $user->trial_ends_at = Carbon::now()->addDays(25);
            $user->save();

            session()->flash('info', 'لقد بدأت فترة تجريبية مجانية لمدة 25 يومًا.');
        }

        // إذا انتهت الفترة التجريبية
        if (Carbon::now()->gt($user->trial_ends_at)) {
            return redirect()->route('subscription.form')
                ->with('error', 'انتهت فترة تجربتك المجانية. يُرجى الاشتراك لمواصلة استخدام المنصة.');
        }

        // ما زال في الفترة التجريبية
        $remainingDays = Carbon::now()->diffInDays($user->trial_ends_at, false);
        session()->flash('info', 'أنت في فترة تجريبية. تبقى ' . $remainingDays . ' يومًا.');
    }

    // إذا كان الاشتراك موجود لكن انتهى
    if ($subscription && Carbon::now()->gt($subscription->end_date)) {
        return redirect()->route('subscription.form')
            ->with('error', 'انتهى اشتراكك، يُرجى التجديد لمواصلة استخدام المنصة.');
    }

    // التحقق من صحة البيانات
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

    // معالجة الصورة إن وُجدت
    if ($request->hasFile('photo')) {
        $validated['photo'] = $request->file('photo')->store('image', 'public');
    }

    $validated['supplier_id'] = $user->id;

    medicaments::create($validated);

    return redirect()->route('suppliers.index')->with('success', 'تمت إضافة الدواء بنجاح');
}
/**
     * عرض نموذج تعديل دواء.
     */
    public function edit(string $id)
    {
        if (auth()->user()->role !== 'supplier') {
    abort(403, 'غير مصرح لك.');
}

$medicament = Medicaments::where('id', $id)
    ->where('supplier_id', auth()->id())
    ->firstOrFail();
        return view('suppliers.edit', compact('medicament'));
    }

    /**
     * تحديث بيانات دواء معين.
     */
    public function update(Request $request, string $id)
    {
        if (auth()->user()->role !== 'supplier') {
    abort(403, 'غير مصرح لك.');
}

$medicament = Medicaments::where('id', $id)
    ->where('supplier_id', auth()->id())
    ->firstOrFail();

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
        if (auth()->user()->role !== 'supplier') {
    abort(403, 'غير مصرح لك.');
}

$medicament = Medicaments::where('id', $id)
    ->where('supplier_id', auth()->id())
    ->firstOrFail();

        if ($supplier->photo && Storage::exists('public/' . $supplier->photo)) {
            Storage::delete('public/' . $supplier->photo);
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'تم حذف الدواء بنجاح');
    }

 public function search(Request $request)
    {
        $query = $request->get('query');

        $medicines = GlobalMedicine::where('name', 'LIKE', "%{$query}%")->get();

        return response()->json($medicines);
    }
public function documents()
{
    $supplier = auth()->user();
    $fileName = 'subscription_' . $supplier->id . '.pdf';
    $filePath = public_path('documents/' . $fileName); // ✅ بدل storage_path

    if (file_exists($filePath)) {
        return response()->file($filePath); // عرض في المتصفح
    }

    return back()->with('error', 'لا يوجد ملف وثائق بعد.');
}



}

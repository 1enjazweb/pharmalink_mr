<?php 

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Medicaments;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\subscription;

class AdminAuthController extends Controller
{
    /**
     * عرض جميع الموردين
     */
    
     public function dashboard() {
    return view('admin.dashboard');
}

    public function activateSubscription($id)
{
    // البحث عن الاشتراك باستخدام الـ ID
    $subscription = Subscription::findOrFail($id);

    // تحديث حالة الاشتراك إلى مفعّل
    $subscription->is_active = true;

    // حفظ التغييرات
    $subscription->save();

    // إعادة التوجيه مع رسالة نجاح
    return redirect()->route('admin.subscriptions')->with('success', 'تم تفعيل الاشتراك بنجاح.');
}

    public function allSubscriptions()
{
    $subscriptions = subscription::all(); // أو استخدم pagination إن شئت
    return view('admin.subscriptions', compact('subscriptions'));
}

    public function allSuppliers()
    {
        $suppliers = User::where('role', 'supplier')->get();
        return view('admin.suppliers', compact('suppliers'));
    }

    /**
     * عرض تفاصيل مورد معين مع الأدوية والطلبات الخاصة به
     */
    public function viewSupplier($id)
    {
        $supplier = User::findOrFail($id);
        $medicines = Medicaments::where('supplier_id', $id)->get();
        $orders = Order::where('supplier_id', $id)
            ->with(['pharmacy', 'medicine'])
            ->get();

        return view('admin.view_supplier', compact('supplier', 'medicines', 'orders'));
    }

    /**
     * عرض جميع الصيدليات
     */
    public function allPharmacies()
    {
        $pharmacies = User::where('role', 'pharmacy')->get();
        return view('admin.pharmacies', compact('pharmacies'));
    }

    /**
     * عرض تفاصيل صيدلية معينة مع الطلبات الخاصة بها
     */
    public function viewPharmacy($id)
    {
        $pharmacy = User::findOrFail($id);
        $orders = Order::where('pharmacy_id', $id)
            ->with(['supplier', 'medicine'])
            ->get();

        return view('admin.view_pharmacy', compact('pharmacy', 'orders'));
    }

    /**
     * عرض صفحة تسجيل الدخول للإدارة
     */
    public function showLogin()
    {
        return view('admin.login');
    }

    /**
     * معالجة تسجيل الدخول للإدارة
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $request->input('username');
        $password = $request->input('password');

        // تحقق بسيط من بيانات الدخول (يمكن تحسينه لاحقًا بقاعدة بيانات أو غيرها)
        if ($username === 'admin' && $password === 'admin1234') {
            Session::put('is_admin', true);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Nom d’utilisateur ou mot de passe incorrect.');
    }

    /**
     * لوحة التحكم للإدارة
     */
    

    /**
     * تسجيل خروج المسؤول
     */
    public function logout()
    {
        Session::forget('is_admin');
        return redirect()->route('admin.login');
    }
}

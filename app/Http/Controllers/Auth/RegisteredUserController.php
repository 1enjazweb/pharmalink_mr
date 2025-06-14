<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class RegisteredUserController extends Controller
{
    /**
     * عرض نموذج التسجيل.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * معالجة طلب التسجيل.
     */
    public function store(Request $request)
    {
        // التحقق من صحة البيانات
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:supplier,pharmacy'],
            'banquely_account' => ['nullable', 'string', 'max:255'],
            'masrafi_account' => ['nullable', 'string', 'max:255'],
            'sedade_account' => ['nullable', 'string', 'max:255'],
        ]);

        // إنشاء المستخدم وإعطاؤه 25 يوم تجريبي
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'banquely_account' => $request->role === 'supplier' ? $request->banquely_account : null,
            'masrafi_account' => $request->role === 'supplier' ? $request->masrafi_account : null,
            'sedade_account' => $request->role === 'supplier' ? $request->sedade_account : null,
            'trial_ends_at' => Carbon::now()->addDays(25), // ✅ منح فترة تجريبية 25 يوم
        ]);

        // إطلاق حدث التسجيل
        event(new Registered($user));

        // تسجيل دخول المستخدم
        Auth::login($user);

        // توجيه المستخدم حسب الدور
        return redirect()->route('redirect.role');
    }
}
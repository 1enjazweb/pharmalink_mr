<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Validation\Rules;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create()
    {
        return view('auth.register');
    
    }
    /**
     * التعامل مع طلب التسجيل
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        // التحقق من صحة البياناتr
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:supplier,pharmacy'],
            'banquely_account' => ['nullable', 'string', 'max:255'],
            'masrafi_account' => ['nullable', 'string', 'max:255'],
            'sedade_account' => ['nullable', 'string', 'max:255'],
        ]);
// إنشاء المستخدم مع حفظ الحقول الإضافية فقط إذا كان المورد (supplier)
        $user = User::create([
            'name' =>$request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'banquely_account' =>$request->role === 'supplier' ? $request->banquely_account : null,
            'masrafi_account' =>$request->role === 'supplier' ?$request->masrafi_account : null,
            'sedade_account' =>$request->role === 'supplier' ? $request->sedade_account : null,
        ]);

        // حدث المستخدم مباشرة بعد التسجيل
        event(new Registered($user));

        // تسجيل دخول المستخدم مباشرة بعد التسجيل
        Auth::login($user);

        // توجيه المستخدم إلى صفحة مناسبة بناءً على الدور
        return redirect()->route('redirect.role');
    }
}

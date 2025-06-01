<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SubscriptionController extends Controller
{
    public function form()
    {
        return view('subscription.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:monthly,yearly',
            'start_date' => 'required|date',
            'payment_proof' => 'required|image|max:2048',
        ]);

        $path = $request->file('payment_proof')->store('payment_proofs', 'public');

        $startDate = Carbon::parse($request->start_date);

        $end_date = $request->type === 'monthly'
            ? $startDate->copy()->addMonth()
            : $startDate->copy()->addYear();

        $user = auth()->user();

        $amount = 0;
        if ($request->type === 'monthly') {
            $amount = $user->role === 'supplier' ? 1000 : 500;
        } else { // yearly
            $amount = $user->role === 'supplier' ? 12000 : 6000;
        }

        Subscription::updateOrCreate(
            ['user_id' => $user->id],
            [
                'type' => $request->type,
                'start_date' => $startDate,
                'end_date' => $end_date,
                'is_active' => false,
                'payment_proof' => $path,
                'amount' => $amount,
            ]
        );

        return redirect()->route('subscription.form')->with('success', 'تم إرسال طلب الاشتراك بنجاح. في انتظار التفعيل.');
    }
}

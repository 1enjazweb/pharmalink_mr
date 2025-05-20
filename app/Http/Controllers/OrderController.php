<?php

namespace App\Http\Controllers;
use App\Models\Order;               // ← استيراد موديل Order

use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }



    public function indexForSupplier()
    {
        // يجلب الطلبات المرتبطة بالمورد الحالي مع بيانات الصيدلية والدواء
        $orders = Order::with(['pharmacy', 'medicine'])
                       ->where('supplier_id', auth()->id())
                       ->latest()
                       ->get();
    
        return view('suppliers.orders_index', compact('orders'));
    }
    
    public function updateStatus(Request $request, Order $order)
    {
        // يتأكد أن هذا المورد هو صاحب الطلب
        $this->authorize('update', $order);
    
        $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);
    
        $order->update(['status' => $request->status]);
    
        return back()->with('success', 'تم تحديث حالة الطلب بنجاح.');
    }
    






}

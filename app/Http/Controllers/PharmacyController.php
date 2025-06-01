<?php

namespace App\Http\Controllers;

use App\Models\Medicaments;
use App\Models\Order;
use App\Models\subscription;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacyController extends Controller
{
    /**
     * Affiche la liste de tous les médicaments.
     */
    public function index()
    {
        $medicines = Medicaments::all();
        return view('pharmacie.index', compact('medicines'));
    }

    /**
     * Affiche le formulaire de commande pour un médicament.
     */
   public function create(Medicaments $medicine)
{
    $medicine->load('user');
    return view('pharmacie.create', compact('medicine'));
}

    /**
     * Enregistre la nouvelle commande.
     */
    public function store(Request $request)
    {

        $user = auth()->user(); // ✅ تصحيح الكتابة

        // ✅ التحقق من صلاحية الاشتراك
        if (
            !$user->subscription || 
            !$user->subscription->is_active || 
            now()->gt($user->subscription->end_date)
        ) {
            return redirect()->route('subscription.form')->with('error', 'انتهى اشتراكك أو غير مفعل، يرجى التجديد.');
        }
        $data = $request->validate([
        'quantite'        => 'required|integer|min:1',
        'medicine_id'     => 'required|exists:medicaments,id',
        'supplier_id'     => 'required|exists:users,id',
        'payment_method'  => 'required|string|max:255',
        'payment_proof'   => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    // Stocker le fichier de preuve de paiement
    $paymentProofPath = $request->file('payment_proof')->store('images', 'public');

    // Récupérer le médicament et calculer le prix total
    $medicine = Medicaments::findOrFail($data['medicine_id']);
    $totalPrice = $medicine->prix * $data['quantite'];

    // Créer la commande
    Order::create([
        'medicine_id'    => $data['medicine_id'],
        'supplier_id'    => $data['supplier_id'],
        'pharmacy_id'    => Auth::id(),
        'quantite'       => $data['quantite'],
        'payment_method' => $data['payment_method'],
        'payment_proof'  => $paymentProofPath,
        'total_price'    => $totalPrice,
        'status'         => 'pending',
    ]);

    return redirect()
        ->route('pharmacie.index')
        ->with('success', 'Commande envoyée avec succès !');}





public function myOrders()
{
    // Vérifie que l'utilisateur connecté est bien une pharmacie (optionnel)
    if (Auth::user()->role !== 'pharmacy') {
        abort(403, 'Accès non autorisé.');
    }

    // Récupère les commandes de la pharmacie connectée
    $orders = Order::with(['medicine', 'supplier'])
        ->where('pharmacy_id', Auth::id())
        ->latest()
        ->get();

    return view('pharmacie.orders', compact('orders'));
}









}

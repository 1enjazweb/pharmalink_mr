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
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        // Validation des données de l'utilisateur
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:supplier,pharmacy'],
        ]);
    
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // Déclenchement de l'événement "Registered" pour toute logique supplémentaire
        event(new Registered($user));

        // Connexion automatique de l'utilisateur après l'inscription
        Auth::login($user);
        return redirect()->route('redirect.role'); // سيتم إنشاؤه الآن

        // Rediriger l'utilisateur en fonction de son rôle
       // if ($user->role == 'supplier') {
            // Rediriger vers la page des fournisseurs
           // return redirect()->route('suppliers.index');
      //  }

        // Sinon, rediriger vers la page des pharmacies
        //return redirect()->route('pharmacy.index');
    }
}

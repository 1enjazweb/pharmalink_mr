<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectByRole
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if ($user->role === 'supplier') {
            return redirect()->route('suppliers.index');
        } elseif ($user->role === 'pharmacy') {
            return redirect()->route('pharmacies.index');
        }

        return $next($request);
    }
}

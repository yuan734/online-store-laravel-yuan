<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Memeriksa apakah pengguna adalah admin
        if ($user instanceof User && $user->getRole() === 'admin') {
            return $next($request);
        }

        // Jika bukan admin, kembali ke halaman utama
        return redirect()->route('home.index');
    }
}

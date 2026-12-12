<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Pastikan pengguna sudah login sebagai role yang dibutuhkan route.
     * Pemakaian: ->middleware('role:kasir'), 'role:dapur', atau 'role:pelanggan'.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $sudahMasuk = $role === 'pelanggan'
            ? $request->session()->has('pelanggan')
            : $request->session()->get('role') === $role;

        if (! $sudahMasuk) {
            return redirect()->route(match ($role) {
                'kasir' => 'login.kasir',
                'dapur' => 'login.dapur',
                default => 'pelanggan',
            });
        }

        return $next($request);
    }
}

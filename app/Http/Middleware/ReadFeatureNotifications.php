<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReadFeatureNotifications
{
    public function handle(Request $request, Closure $next): Response
    {
        // Membuka halaman tidak otomatis menandai notifikasi sebagai dibaca.
        // Status notifikasi hanya berubah melalui tindakan pengguna.

        return $next($request);
    }
}

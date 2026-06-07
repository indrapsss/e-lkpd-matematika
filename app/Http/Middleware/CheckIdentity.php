<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckIdentity
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('nama_siswa') || !session()->has('kelas_siswa')) {
            return redirect()->route('home')->with('warning', 'Silakan isi identitas terlebih dahulu!');
        }

        return $next($request);
    }
}

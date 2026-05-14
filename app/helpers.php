<?php

use App\Models\Log;
use Illuminate\Support\Facades\Auth;

if (! function_exists('registarLog')) {
    function registarLog(string $menu, string $acao): void
    {
        Log::create([
            'user_id' => Auth::id(),
            'menu' => $menu,
            'acao' => $acao,
            'ip' => request()->ip(),
            'dispositivo' => request()->userAgent(),
        ]);
    }
}

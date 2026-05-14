<?php

namespace App\Http\Controllers;

use App\Models\Log;
use Inertia\Inertia;

class LogController extends Controller
{
    public function index()
    {
        $logs = Log::with('user')
            ->latest()
            ->paginate(20);

        return Inertia::render('Logs/Index', [
            'logs' => $logs,
        ]);
    }
}

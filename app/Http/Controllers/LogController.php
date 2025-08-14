<?php

namespace App\Http\Controllers;

use App\Models\Log;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $logs = Log::with('user')
            ->when($request->filled('search'), fn ($q) =>
                $q->whereHas('user', fn ($q2) =>
                    $q2->where('name', 'like', '%' . $request->search . '%')
                )
            )
            ->when($request->filled('action'), fn ($q) =>
                $q->where('action', $request->action)
            )
            ->when($request->filled('target'), fn ($q) =>
                $q->where('target', $request->target)
            )
            ->when($request->filled('from'), fn ($q) =>
                $q->whereDate('created_at', '>=', $request->from)
            )
            ->when($request->filled('to'), fn ($q) =>
                $q->whereDate('created_at', '<=', $request->to)
            )
            ->latest()->paginate(10);

        return view('logs', compact('logs'));
    }
}
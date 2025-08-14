<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use App\Models\Log;
use App\Models\Returning;
use App\Models\User;

class WebController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'logs' => Log::latest()->take(10)->get(),
            'totalUsers' => User::count(),
            'totalItems' => Item::count(),
            'totalBorrows' => Borrowing::where('status', 'returned')->count(),
            'totalReturns' => Returning::count(),
            'recentUsers' => User::latest()->take(5)->get(),
            'recentItems' => Item::with('category')->latest()->take(5)->get(),
            'recentBorrows' => Borrowing::with(['user', 'details.unit'])->latest()->take(5)->get(),
            'recentReturns' => Returning::with(['borrowing.user', 'unit.item'])->latest()->take(5)->get()
        ]);
    }
}

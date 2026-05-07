<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItemUpload;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $totalOrders     = Order::where('user_id', $user->id)->count();
        $pendingOrders   = Order::where('user_id', $user->id)->whereIn('status', ['pending', 'processing', 'assigned'])->count();
        $completedOrders = Order::where('user_id', $user->id)->whereIn('status', ['delivered', 'completed'])->count();
        $recentOrders    = Order::where('user_id', $user->id)->with('items')->latest()->take(5)->get();

        return view('account.dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'recentOrders'
        ));
    }

    public function designs()
    {
        $user = Auth::user();

        // Fetch all designs uploaded by this user (via order uploads)
        $designs = OrderItemUpload::whereHas('orderItem.order', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->with(['orderItem.order'])
            ->latest()
            ->get();

        return view('account.designs', compact('designs'));
    }
}
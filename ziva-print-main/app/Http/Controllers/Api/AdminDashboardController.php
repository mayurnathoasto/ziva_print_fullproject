<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->query('period', 'week');
        $from = match ($period) {
            'today' => now()->startOfDay(),
            'month' => now()->startOfMonth(),
            default => now()->subDays(7)->startOfDay(),
        };

        $ordersQuery = Order::query()->where('created_at', '>=', $from);
        $totalOrders = (clone $ordersQuery)->count();
        $revenue = (float) (clone $ordersQuery)->sum('grand_total');

        $statusCounts = (clone $ordersQuery)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentOrders = Order::query()
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (Order $order) => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'status' => $order->status,
                'grand_total' => (float) $order->grand_total,
                'created_at' => optional($order->created_at)?->toDateTimeString(),
            ]);

        return response()->json([
            'stats' => [
                'total_orders' => $totalOrders,
                'revenue' => $revenue,
                'avg_order_value' => $totalOrders > 0 ? round($revenue / $totalOrders, 2) : 0,
                'processing' => (int) ($statusCounts['processing'] ?? 0),
                'printed' => (int) ($statusCounts['printed'] ?? 0),
                'shipped' => (int) ($statusCounts['shipped'] ?? 0),
                'products' => Product::count(),
                'customers' => User::where('role', 'customer')->count(),
                'vendors' => Vendor::count(),
            ],
            'recent_orders' => $recentOrders,
            'activities' => $recentOrders->map(fn ($order) => [
                'text' => "{$order['order_number']} received from {$order['customer_name']}",
                'time' => $order['created_at'],
            ])->values(),
        ]);
    }
}

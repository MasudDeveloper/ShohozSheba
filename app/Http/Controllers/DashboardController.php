<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Models\Order;
use App\Models\SystemNotice;
use App\Models\WalletLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // If admin, redirect to admin panel
        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Metrics
        $totalOrders = Order::where('user_id', $user->id)->count();
        $pendingOrders = Order::where('user_id', $user->id)->where('status', 'pending')->count();
        $completedOrders = Order::where('user_id', $user->id)->where('status', 'completed')->count();
        $todayOrders = Order::where('user_id', $user->id)->whereDate('created_at', today())->count();

        // Calculate rate/percentage or success rate
        $successRate = $totalOrders > 0 ? round(($completedOrders / $totalOrders) * 100) : 100;

        // Categories with services (include upcoming tin_certificate & marksheet_maker even when inactive)
        $categories = ServiceCategory::with(['services' => function ($query) {
            $query->where(function ($q) {
                $q->where('is_active', true)
                  ->orWhereIn('slug', ['tin_certificate', 'marksheet_maker']);
            })->orderBy('order_position');
        }])->where('is_active', true)->orderBy('order_position')->get();

        // Active Notices
        $notices = SystemNotice::where('is_active', true)->latest()->get();

        // Recent 5 orders
        $recentOrders = Order::with('service')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Recent 5 ledger transactions
        $recentLedgers = WalletLedger::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'user',
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'todayOrders',
            'successRate',
            'categories',
            'notices',
            'recentOrders',
            'recentLedgers'
        ));
    }
}

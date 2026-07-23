<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Cek apakah user admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Hanya untuk admin.');
        }

        // Statistik utama
        $totalMenus = Menu::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalRevenue = Order::where('status', 'done')->sum('total_price');

        // Statistik hari ini
        $todayOrders = Order::whereDate('created_at', Carbon::today())->count();
        $todayRevenue = Order::whereDate('created_at', Carbon::today())->where('status', 'done')->sum('total_price');

        // Statistik bulan ini
        $monthOrders = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        $monthRevenue = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->where('status', 'done')
            ->sum('total_price');

        // Statistik kategori
        $categoryStats = $this->getCategoryStats();

        return view('dashboard.index', compact(
            'totalMenus', 'totalOrders', 'pendingOrders', 'totalRevenue',
            'todayOrders', 'todayRevenue', 'monthOrders', 'monthRevenue',
            'categoryStats'
        ));
    }

    public function getOrderStats(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
    
        $monthlyData = $this->getMonthlyStats();
        $yearlyData = $this->getYearlyStats();
        $categoryStats = $this->getCategoryStats();
        
        // ===== TAMBAHKAN PENDING COUNT =====
        $pendingCount = Order::where('status', 'pending')->count();
    
        return response()->json([
            'monthly' => $monthlyData,
            'yearly' => $yearlyData,
            'category' => $categoryStats,
            'pending_count' => $pendingCount, // <- TAMBAHKAN INI
        ]);
    }

    /**
     * Get daily orders for the last 30 days
     */
    private function getMonthlyStats()
    {
        $dates = collect();
        $endDate = Carbon::now();
        $startDate = Carbon::now()->subDays(30);

        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            $dates->push($date->format('Y-m-d'));
        }

        $orders = Order::where('created_at', '>=', $startDate)
            ->where('status', 'done')
            ->get()
            ->groupBy(function ($order) {
                return $order->created_at->format('Y-m-d');
            });

        $data = [];
        $labels = [];
        foreach ($dates as $date) {
            $labels[] = Carbon::parse($date)->format('d M');
            $data[] = $orders->has($date) ? $orders[$date]->count() : 0;
        }

        $totalOrders = array_sum($data);
        $averageOrders = round($totalOrders / 30, 1);

        return [
            'labels' => $labels,
            'data' => $data,
            'total' => $totalOrders,
            'average' => $averageOrders,
        ];
    }

    /**
     * Get monthly orders for the last 12 months
     */
    private function getYearlyStats()
    {
        $months = collect();
        $endDate = Carbon::now();
        $startDate = Carbon::now()->subMonths(11)->startOfMonth();

        for ($date = $startDate->copy(); $date <= $endDate; $date->addMonth()) {
            $months->push($date->format('Y-m'));
        }

        $orders = Order::where('created_at', '>=', $startDate)
            ->where('status', 'done')
            ->get()
            ->groupBy(function ($order) {
                return $order->created_at->format('Y-m');
            });

        $data = [];
        $labels = [];
        $colors = [
            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', 
            '#9966FF', '#FF9F40', '#FF6384', '#C9CBCF',
            '#4BC0C0', '#FF6384', '#36A2EB', '#FFCE56'
        ];

        foreach ($months as $month) {
            $labels[] = Carbon::parse($month . '-01')->format('M Y');
            $data[] = $orders->has($month) ? $orders[$month]->count() : 0;
        }

        $totalOrders = array_sum($data);

        $pieData = [];
        $pieLabels = [];
        $pieColors = [];
        $colorIndex = 0;

        foreach ($months as $month) {
            $count = $orders->has($month) ? $orders[$month]->count() : 0;
            if ($count > 0) {
                $pieLabels[] = Carbon::parse($month . '-01')->format('M Y');
                $pieData[] = $count;
                $pieColors[] = $colors[$colorIndex % count($colors)];
                $colorIndex++;
            }
        }

        if (empty($pieData)) {
            $pieLabels = ['Belum Ada Pesanan'];
            $pieData = [1];
            $pieColors = ['#CCCCCC'];
        }

        return [
            'labels' => $labels,
            'data' => $data,
            'total' => $totalOrders,
            'pie_labels' => $pieLabels,
            'pie_data' => $pieData,
            'pie_colors' => $pieColors,
        ];
    }

    /**
     * Get order statistics per category
     */
    private function getCategoryStats()
    {
        $orders = Order::where('status', 'done')->get();
        
        $categoryCount = [
            'sempel' => 0,
            'telor_gulung' => 0,
            'bakso' => 0,
            'pentol' => 0,
        ];

        foreach ($orders as $order) {
            $items = $order->items;
            if (is_array($items)) {
                foreach ($items as $item) {
                    $category = $this->getCategoryFromName($item['name']);
                    if (isset($categoryCount[$category])) {
                        $categoryCount[$category] += $item['quantity'];
                    }
                }
            }
        }

        $labels = [
            'sempel' => 'Sempel',
            'telor_gulung' => 'Telor Gulung',
            'bakso' => 'Bakso',
            'pentol' => 'Pentol',
        ];

        $colors = [
            'sempel' => '#FF6384',
            'telor_gulung' => '#36A2EB',
            'bakso' => '#FFCE56',
            'pentol' => '#4BC0C0',
        ];

        $pieLabels = [];
        $pieData = [];
        $pieColors = [];
        $totalItems = array_sum($categoryCount);

        foreach ($categoryCount as $key => $count) {
            if ($count > 0) {
                $pieLabels[] = $labels[$key];
                $pieData[] = $count;
                $pieColors[] = $colors[$key];
            }
        }

        if (empty($pieData)) {
            $pieLabels = ['Belum Ada Pesanan'];
            $pieData = [1];
            $pieColors = ['#CCCCCC'];
        }

        $summary = [];
        foreach ($categoryCount as $key => $count) {
            $percentage = $totalItems > 0 ? round(($count / $totalItems) * 100, 1) : 0;
            $summary[] = [
                'category' => $labels[$key],
                'total' => $count,
                'percentage' => $percentage,
                'color' => $colors[$key],
            ];
        }

        return [
            'pie_labels' => $pieLabels,
            'pie_data' => $pieData,
            'pie_colors' => $pieColors,
            'summary' => $summary,
            'total_items' => $totalItems,
        ];
    }

    /**
     * Get category from menu name
     */
    private function getCategoryFromName($name)
    {
        $name = strtolower($name);
        
        if (strpos($name, 'sempel') !== false) {
            return 'sempel';
        } elseif (strpos($name, 'telor') !== false || strpos($name, 'gulung') !== false) {
            return 'telor_gulung';
        } elseif (strpos($name, 'bakso') !== false) {
            return 'bakso';
        } elseif (strpos($name, 'pentol') !== false) {
            return 'pentol';
        }
        
        return 'sempel';
    }
}
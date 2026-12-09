<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isOwner = $user->isOwner();
        $period = (int) $request->query('period', 7);
        if (! in_array($period, [7, 30, 90], true)) {
            $period = 7;
        }

        $start = now()->startOfDay()->subDays($period - 1);
        $end = now()->endOfDay();

        // Staff hanya melihat transaksi yang ia catat; Owner melihat semuanya.
        $salesQuery = DB::table('transactions')
            ->whereBetween('transaction_date', [$start, $end]);

        if (! $isOwner) {
            $salesQuery->where('user_id', $user->id);
        }

        $stats = [
            'revenue' => (clone $salesQuery)
                ->where('status', 'completed')->sum('total_price'),
            'completed' => (clone $salesQuery)
                ->where('status', 'completed')->count(),
            'pending' => (clone $salesQuery)
                ->where('status', 'pending')->count(),
            'products' => DB::table('products')->where('is_active', true)->count(),
            'ingredients' => DB::table('ingredients')->count(),
            'low_stock' => DB::table('ingredients')
                ->whereColumn('stock', '<=', 'minimum_stock')->count(),
        ];

        $dailySales = (clone $salesQuery)
            ->where('status', 'completed')
            ->selectRaw('DATE(transaction_date) AS sale_day, SUM(total_price) AS revenue')
            ->groupByRaw('DATE(transaction_date)')
            ->orderBy('sale_day')
            ->pluck('revenue', 'sale_day');

        $chartLabels = [];
        $chartValues = [];
        for ($i = 0; $i < $period; $i++) {
            $date = $start->copy()->addDays($i);
            $key = $date->toDateString();
            $chartLabels[] = $date->locale('id')->translatedFormat('d M');
            $chartValues[] = (float) ($dailySales[$key] ?? 0);
        }

        $lowStock = DB::table('ingredients')
            ->select('id', 'ingredient_name', 'unit', 'stock', 'minimum_stock')
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->orderBy('stock')
            ->limit(8)
            ->get();

        $recentTransactions = (clone $salesQuery)
            ->join('users', 'transactions.user_id', '=', 'users.id')
            ->select(
                'transactions.transaction_code',
                'transactions.transaction_date',
                'transactions.total_price',
                'transactions.status',
                'users.name AS cashier_name'
            )
            ->orderByDesc('transactions.transaction_date')
            ->limit(7)
            ->get();

        $movementQuery = DB::table('stock_movements')
            ->join('ingredients', 'stock_movements.ingredient_id', '=', 'ingredients.id')
            ->join('users', 'stock_movements.user_id', '=', 'users.id')
            ->select(
                'stock_movements.movement_type',
                'stock_movements.quantity',
                'stock_movements.created_at',
                'ingredients.ingredient_name',
                'ingredients.unit',
                'users.name AS actor_name'
            );

        if (! $isOwner) {
            $movementQuery->where('stock_movements.user_id', $user->id);
        }
        $recentMovements = $movementQuery
            ->orderByDesc('stock_movements.created_at')
            ->limit(5)
            ->get();

        $topProducts = collect();
        if ($isOwner) {
            $topProducts = DB::table('transaction_details')
                ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
                ->where('transactions.status', 'completed')
                ->whereBetween('transactions.transaction_date', [$start, $end])
                ->selectRaw('transaction_details.product_name AS name, SUM(transaction_details.quantity) AS sold')
                ->groupBy('transaction_details.product_name')
                ->orderByDesc('sold')
                ->limit(5)
                ->get();
        }

        return view('dashboard', compact(
            'user', 'isOwner', 'period', 'stats', 'chartLabels', 'chartValues',
            'lowStock', 'recentTransactions', 'recentMovements', 'topProducts'
        ));
    }
}

<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use InvalidArgumentException;

final class SalesMonitoring
{
    public static function fromQuery($filteredQuery): array
    {
        if (
            !($filteredQuery instanceof EloquentBuilder) &&
            !($filteredQuery instanceof QueryBuilder)
        ) {
            throw new InvalidArgumentException(
                'Berikan query riwayat sebelum pagination.'
            );
        }

        // Clone query agar query asli tidak berubah.
        $original = clone $filteredQuery;

        // Terapkan global scope Eloquent.
        $source = $original instanceof EloquentBuilder
            ? $original->toBase()
            : $original;

        // Hilangkan pengurutan dari query sumber.
        $source->reorder();

        // Buat Query Builder baru dengan koneksi,
        // grammar, dan processor yang sama.
        $newQuery = fn (): QueryBuilder => $source->newQuery();

        $authorized = $newQuery()
            ->fromSub($source, 'filtered_sales')
            ->select([
                'id',
                'transaction_code',
                'transaction_date',
                'payment_method',
                'status',
                'total_price',
            ])
            ->distinct();

        $base = $newQuery()
            ->fromSub($authorized, 'monitored_sales');

        // Ringkasan transaksi.
        $row = (clone $base)->selectRaw("
            COUNT(*) AS total_transactions,
            COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) AS completed_count,
            COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) AS pending_count,
            COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) AS cancelled_count,
            COALESCE(SUM(CASE WHEN status = ? THEN total_price ELSE 0 END), 0) AS completed_value,
            COALESCE(SUM(CASE WHEN status = ? THEN total_price ELSE 0 END), 0) AS pending_value
        ", [
            'completed',
            'pending',
            'cancelled',
            'completed',
            'pending',
        ])->first();

        $completed = (int) $row->completed_count;

        // Tren penjualan.
        $trend = (clone $base)
            ->where('status', 'completed')
            ->whereNotNull('transaction_date')
            ->selectRaw('
                DATE(transaction_date) AS sale_date,
                SUM(total_price) AS revenue,
                COUNT(*) AS transactions
            ')
            ->groupByRaw('DATE(transaction_date)')
            ->orderByDesc('sale_date')
            ->limit(14)
            ->get()
            ->reverse()
            ->values();

        // Metode pembayaran.
        $payments = (clone $base)
            ->where('status', 'completed')
            ->select('payment_method')
            ->selectRaw('
                COUNT(*) AS transactions,
                COALESCE(SUM(total_price), 0) AS revenue
            ')
            ->groupBy('payment_method')
            ->orderByDesc('transactions')
            ->get();

        // Transaksi terbaru.
        $recent = (clone $base)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return [
            'summary' => [
                'total_transactions' => (int) $row->total_transactions,
                'completed_count' => $completed,
                'pending_count' => (int) $row->pending_count,
                'cancelled_count' => (int) $row->cancelled_count,
                'completed_value' => $row->completed_value ?? 0,
                'pending_value' => $row->pending_value ?? 0,
                'average_value' => $completed > 0
                    ? $row->completed_value / $completed
                    : 0,
                'completion_rate' => $row->total_transactions > 0
                    ? $completed * 100 / $row->total_transactions
                    : 0,
            ],
            'trend' => $trend,
            'payments' => $payments,
            'recent' => $recent,
        ];
    }
}

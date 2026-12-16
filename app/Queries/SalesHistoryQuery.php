<?php

namespace App\Queries;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class SalesHistoryQuery
{
    public static function build(array $filters): Builder
    {
        $query = DB::table('transactions as t')
            ->leftJoin('users as u', 'u.id', '=', 't.user_id')
            ->leftJoin('payments as p', 'p.transaction_id', '=', 't.id')
            ->select(
                't.*',
                'u.name as cashier_name',
                'p.payment_method',
                'p.payment_status'
            );

        // Pencarian nomor transaksi
        if (!empty($filters['search'])) {
            $query->where(
                't.transaction_code',
                'like',
                '%'.$filters['search'].'%'
            );
        }

        // Filter status
        if (!empty($filters['status'])) {
            $query->where('t.status', $filters['status']);
        }

        $period = $filters['period'] ?? 'all';

        // Filter berdasarkan periode
        if (in_array($period, ['daily', 'weekly', 'monthly', 'yearly'], true)) {

            $date = Carbon::parse(
                $filters['period_date'] ?? now()->toDateString()
            );

            switch ($period) {
                case 'daily':
                    $start = $date->copy()->startOfDay();
                    $end = $date->copy()->endOfDay();
                    break;

                case 'weekly':
                    // Minggu dimulai hari Senin
                    $start = $date->copy()->startOfWeek(Carbon::MONDAY);
                    $end = $date->copy()->endOfWeek(Carbon::SUNDAY);
                    break;

                case 'monthly':
                    $start = $date->copy()->startOfMonth();
                    $end = $date->copy()->endOfMonth();
                    break;

                case 'yearly':
                    $start = $date->copy()->startOfYear();
                    $end = $date->copy()->endOfYear();
                    break;
            }

            $query->whereBetween('t.transaction_date', [
                $start,
                $end,
            ]);
        }

        // Filter rentang tanggal khusus
        elseif ($period === 'custom' || (
            $period === 'all' &&
            (!empty($filters['from']) || !empty($filters['to']))
        )) {
            if (!empty($filters['from'])) {
                $query->whereDate(
                    't.transaction_date',
                    '>=',
                    $filters['from']
                );
            }

            if (!empty($filters['to'])) {
                $query->whereDate(
                    't.transaction_date',
                    '<=',
                    $filters['to']
                );
            }
        }

        return $query;
    }
}
<?php

namespace App\Http\Controllers;

use App\Queries\SalesHistoryQuery;
use App\Support\SalesMonitoring;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        $sales = SalesHistoryQuery::build($filters)
            ->orderByDesc('t.id')
            ->paginate(12)
            ->withQueryString();

        return view('pos.history', [
            'sales' => $sales,
            ...$filters,
        ]);
    }

    /**
     * Halaman monitoring. Agregasi memakai query riwayat yang sama,
     * tanpa pagination agar total mencakup semua transaksi sesuai filter.
     */
    public function salesData(Request $request): View
    {
        $filters = $this->filters($request);

        $query = SalesHistoryQuery::build($filters);
        $monitoring = SalesMonitoring::fromQuery($query);

        return view('pos.sales-data', [
            'monitoring' => $monitoring,
            ...$filters,
        ]);
    }

    /**
     * Validasi dan normalisasi filter bersama kedua halaman.
     */
    private function filters(Request $request): array
    {
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:60'],

            'status' => [
                'nullable',
                'in:pending,completed,cancelled'
            ],

            'period' => [
                'nullable',
                'in:all,daily,weekly,monthly,yearly,custom'
            ],

            'period_date' => [
                'nullable',
                'date_format:Y-m-d'
            ],

            'from' => [
                'nullable',
                'date_format:Y-m-d'
            ],

            'to' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:from'
            ],
        ]);

        return [
            'search' => trim($data['search'] ?? ''),
            'status' => $data['status'] ?? '',
            'period' => $data['period'] ?? 'all',
            'period_date' => $data['period_date'] ?? now()->toDateString(),
            'from' => $data['from'] ?? '',
            'to' => $data['to'] ?? '',
        ];
    }
}

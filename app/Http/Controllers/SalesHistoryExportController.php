<?php

namespace App\Http\Controllers;

use App\Exports\SalesHistoryExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Queries\SalesHistoryQuery;
use Carbon\Carbon;

class SalesHistoryExportController extends Controller
{
        public function exportPdf(Request $request)
    {
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:60'],
            'status' => ['nullable', 'in:pending,completed,cancelled'],
            'period' => ['nullable', 'in:all,daily,weekly,monthly,yearly,custom'],
            'period_date' => ['nullable', 'date_format:Y-m-d'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);

        $filters = [
            'search' => trim($data['search'] ?? ''),
            'status' => $data['status'] ?? '',
            'period' => $data['period'] ?? 'all',
            'period_date' => $data['period_date'] ?? now()->toDateString(),
            'from' => $data['from'] ?? '',
            'to' => $data['to'] ?? '',
        ];

        $sales = SalesHistoryQuery::build($filters)
            ->orderByDesc('t.transaction_date')
            ->get();

        $totalSales = $sales
            ->where('status', 'completed')
            ->sum('total_price');

        $periodLabels = [
            'all' => 'Semua Periode',
            'daily' => 'Harian',
            'weekly' => 'Mingguan',
            'monthly' => 'Bulanan',
            'yearly' => 'Tahunan',
            'custom' => 'Rentang Tanggal',
        ];

        $statusLabels = [
            '' => 'Semua Status',
            'completed' => 'Selesai',
            'pending' => 'Pending',
            'cancelled' => 'Dibatalkan',
        ];

        $pdf = Pdf::loadView('pos.history-pdf', [
            'sales' => $sales,
            'totalSales' => $totalSales,
            'filters' => $filters,
            'printedAt' => now(),
            'periodLabel' => $periodLabels[$filters['period']],
            'statusLabel' => $statusLabels[$filters['status']],
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download(
            'Laporan_Penjualan_Sabana_' . now()->format('Ymd_His') . '.pdf'
        );
    }

    public function export(Request $request)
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

        $filters = [
            'search' => trim($data['search'] ?? ''),
            'status' => $data['status'] ?? '',
            'period' => $data['period'] ?? 'all',
            'period_date' => $data['period_date'] ?? now()->toDateString(),
            'from' => $data['from'] ?? '',
            'to' => $data['to'] ?? '',
        ];

        $filename = 'Laporan_Penjualan_Sabana_'
            .now()->format('Ymd_His')
            .'.xlsx';

        return Excel::download(
            new SalesHistoryExport($filters),
            $filename
        );
    }
}

<?php

namespace App\Http\Controllers;

use App\Exports\SalesHistoryExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SalesHistoryExportController extends Controller
{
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

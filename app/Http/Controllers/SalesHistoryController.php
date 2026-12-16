<?php

namespace App\Http\Controllers;

use App\Queries\SalesHistoryQuery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesHistoryController extends Controller
{
    public function index(Request $request): View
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

        $sales = SalesHistoryQuery::build($filters)
            ->orderByDesc('t.id')
            ->paginate(12)
            ->withQueryString();

        return view('pos.history', [
            'sales' => $sales,
            ...$filters,
        ]);
    }
}

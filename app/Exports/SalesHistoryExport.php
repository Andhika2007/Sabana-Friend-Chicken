<?php

namespace App\Exports;

use App\Queries\SalesHistoryQuery;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Events\AfterSheet;

class SalesHistoryExport implements
    FromQuery,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithEvents,
    WithColumnFormatting
{
    protected array $filters;

    public function __construct(array $filters)
    {
        $this->filters = $filters;
    }

    public function query(): Builder
    {
        return SalesHistoryQuery::build($this->filters)
            ->orderByDesc('t.id');
    }

    public function headings(): array
    {
        return [
            'Nomor Transaksi',
            'Tanggal Transaksi',
            'Kasir',
            'Metode Pembayaran',
            'Status',
            'Total Penjualan',
        ];
    }

    public function map($sale): array
    {
        $paymentMethod = match ($sale->payment_method) {
            'midtrans' => 'Midtrans Sandbox',
            'qr_demo' => 'QR Demo',
            'cash' => 'Cash',
            default => '-',
        };

        $status = match ($sale->status) {
            'completed' => 'Selesai',
            'pending' => 'Pending',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($sale->status),
        };

        return [
            $sale->transaction_code,

            Carbon::parse($sale->transaction_date)
                ->format('d/m/Y H:i'),

            $sale->cashier_name ?? '-',

            $paymentMethod,

            $status,

            (int) $sale->total_price,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => '"Rp" #,##0',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet;

                $lastRow = $sheet->getHighestRow();
                $totalRow = $lastRow + 1;

                // Baris total penjualan
                $sheet->mergeCells(
                    "A{$totalRow}:E{$totalRow}"
                );

                $sheet->setCellValue(
                    "A{$totalRow}",
                    'TOTAL PENJUALAN'
                );

                $formula = $lastRow >= 2
                ? '=SUMIF(E2:E'.$lastRow.',"Selesai",F2:F'.$lastRow.')'
                : '=0';

                $sheet->setCellValue(
                    "F{$totalRow}",
                    $formula
                );

                // Format baris total
                $sheet->getStyle(
                    "A{$totalRow}:F{$totalRow}"
                )->getFont()->setBold(true);

                $sheet->getStyle(
                    "A{$totalRow}:F{$totalRow}"
                )->getBorders()->getTop()->setBorderStyle(
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                );

                // Format header
                $sheet->getStyle('A1:F1')
                    ->getFont()
                    ->setBold(true);

                // Format angka rupiah
                $sheet->getStyle(
                    "F2:F{$totalRow}"
                )->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');
            },
        ];
    }
}

<?php

namespace App\Exports;

use App\Queries\SalesHistoryQuery;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SalesHistoryExport implements
    FromQuery,
    WithHeadings,
    WithMapping,
    WithEvents,
    WithColumnFormatting,
    WithColumnWidths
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

    /**
     * Mengatur lebar setiap kolom.
     */
    public function columnWidths(): array
    {
        return [
            'A' => 24,
            'B' => 23,
            'C' => 22,
            'D' => 25,
            'E' => 18,
            'F' => 23,
        ];
    }

    /**
     * Format angka mata uang Rupiah.
     */
    public function columnFormats(): array
    {
        return [
            'F' => '"Rp" #,##0',
        ];
    }

    /**
     * Mengatur tampilan Excel setelah data dimasukkan.
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet;

                $lastRow = $sheet->getHighestRow();
                $totalRow = $lastRow + 1;

                // =====================================
                // HEADER
                // =====================================

                $sheet->getStyle('A1:F1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => [
                            'rgb' => 'FFFFFF',
                        ],
                        'size' => 11,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => '1E3A5F',
                        ],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => [
                                'rgb' => 'D1D5DB',
                            ],
                        ],
                    ],
                ]);

                $sheet->getRowDimension(1)->setRowHeight(30);

                // =====================================
                // DATA TRANSAKSI
                // =====================================

                if ($lastRow >= 2) {

                    $sheet->getStyle("A2:F{$lastRow}")
                        ->applyFromArray([
                            'font' => [
                                'size' => 10,
                                'color' => [
                                    'rgb' => '374151',
                                ],
                            ],
                            'alignment' => [
                                'vertical' => Alignment::VERTICAL_CENTER,
                            ],
                            'borders' => [
                                'allBorders' => [
                                    'borderStyle' => Border::BORDER_THIN,
                                    'color' => [
                                        'rgb' => 'E5E7EB',
                                    ],
                                ],
                            ],
                        ]);

                    // Warna baris selang-seling
                    for ($row = 2; $row <= $lastRow; $row++) {

                        if ($row % 2 == 0) {

                            $sheet->getStyle("A{$row}:F{$row}")
                                ->getFill()
                                ->setFillType(Fill::FILL_SOLID);

                            $sheet->getStyle("A{$row}:F{$row}")
                                ->getFill()
                                ->getStartColor()
                                ->setRGB('F3F6FA');
                        }

                        $sheet->getRowDimension($row)->setRowHeight(23);
                    }

                    // Rata tengah beberapa kolom
                    $sheet->getStyle("B2:B{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("D2:E{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    // Kolom nominal rata kanan
                    $sheet->getStyle("F2:F{$lastRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                // =====================================
                // TOTAL PENJUALAN
                // =====================================

                $sheet->mergeCells("A{$totalRow}:E{$totalRow}");

                $sheet->setCellValue(
                    "A{$totalRow}",
                    'TOTAL PENJUALAN'
                );

                $formula = $lastRow >= 2
                    ? "=SUMIF(E2:E{$lastRow},\"Selesai\",F2:F{$lastRow})"
                    : '=0';

                $sheet->setCellValue(
                    "F{$totalRow}",
                    $formula
                );

                $sheet->getStyle("A{$totalRow}:F{$totalRow}")
                    ->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'size' => 11,
                            'color' => [
                                'rgb' => 'FFFFFF',
                            ],
                        ],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => [
                                'rgb' => '1E3A5F',
                            ],
                        ],
                        'alignment' => [
                            'vertical' => Alignment::VERTICAL_CENTER,
                        ],
                        'borders' => [
                            'top' => [
                                'borderStyle' => Border::BORDER_MEDIUM,
                                'color' => [
                                    'rgb' => '1E3A5F',
                                ],
                            ],
                        ],
                    ]);

                $sheet->getStyle("A{$totalRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $sheet->getStyle("F{$totalRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $sheet->getRowDimension($totalRow)->setRowHeight(28);

                // =====================================
                // FORMAT RUPIAH
                // =====================================

                $sheet->getStyle("F2:F{$totalRow}")
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

                // =====================================
                // PENGATURAN TAMPILAN
                // =====================================

                // Membekukan header
                $sheet->freezePane('A2');

                // Filter pada header tabel
                if ($lastRow >= 1) {
                    $sheet->setAutoFilter("A1:F{$lastRow}");
                }

                // Rata tengah secara vertikal
                $sheet->getStyle("A1:F{$totalRow}")
                    ->getAlignment()
                    ->setVertical(Alignment::VERTICAL_CENTER);

                // Pengaturan halaman cetak
                $sheet->getPageSetup()
                    ->setOrientation(
                        \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                    );

                $sheet->getPageSetup()
                    ->setPaperSize(
                        \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4
                    );

                $sheet->getPageSetup()
                    ->setFitToWidth(1);

                $sheet->getPageSetup()
                    ->setFitToHeight(0);

                $sheet->getPageSetup()
                    ->setFitToPage(true);

                // Margin halaman
                $sheet->getPageMargins()->setTop(0.5);
                $sheet->getPageMargins()->setBottom(0.5);
                $sheet->getPageMargins()->setLeft(0.3);
                $sheet->getPageMargins()->setRight(0.3);
            },
        ];
    }
}

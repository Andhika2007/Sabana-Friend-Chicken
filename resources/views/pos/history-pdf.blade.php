
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Riwayat Penjualan - Sabana Friend Chicken</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333333;
            margin: 0;
        }

        .header {
            background-color: #A61E22;
            color: white;
            padding: 18px 20px;
            border-radius: 5px;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .subtitle {
            font-size: 10px;
            color: #FFF4C7;
        }

        .report-title {
            margin-top: 22px;
            margin-bottom: 5px;
            font-size: 16px;
            font-weight: bold;
            color: #A61E22;
        }

        .report-info {
            color: #666666;
            margin-bottom: 16px;
            line-height: 1.7;
        }

        .summary-table {
            width: 100%;
            margin-bottom: 18px;
            border-collapse: collapse;
        }

        .summary-table td {
            width: 33.33%;
            padding: 12px;
            background-color: #FFF4C7;
            border: 1px solid #F0E2AE;
        }

        .summary-label {
            color: #777777;
            font-size: 9px;
        }

        .summary-value {
            font-size: 15px;
            font-weight: bold;
            color: #A61E22;
            margin-top: 5px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #A61E22;
            margin-bottom: 8px;
        }

        .sales-table {
            width: 100%;
            border-collapse: collapse;
        }

        .sales-table th {
            background-color: #A61E22;
            color: white;
            padding: 9px 7px;
            text-align: center;
            font-size: 9px;
        }

        .sales-table td {
            padding: 8px 7px;
            border-bottom: 1px solid #E8E1D5;
            font-size: 9px;
        }

        .sales-table tbody tr:nth-child(even) {
            background-color: #FFFCF2;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .status {
            font-weight: bold;
            color: #A61E22;
        }

        .total-row td {
            background-color: #FFF4C7;
            font-weight: bold;
            color: #A61E22;
            border-top: 2px solid #A61E22;
        }

        .footer {
            margin-top: 20px;
            padding-top: 8px;
            border-top: 1px solid #E5DCC5;
            font-size: 8px;
            color: #777777;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="brand">SABANA FRIEND CHICKEN</div>
        <div class="subtitle">
            Sales Management System
        </div>
    </div>

    <div class="report-title">
        LAPORAN RIWAYAT PENJUALAN
    </div>

    <div class="report-info">
        Periode:
        {{ $startDate ?? 'Semua Periode' }}
        sampai
        {{ $endDate ?? 'Sekarang' }}
        <br>
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Transaksi</div>
                <div class="summary-value">
                    {{ $totalTransactions ?? 0 }}
                </div>
            </td>

            <td>
                <div class="summary-label">Total Penjualan</div>
                <div class="summary-value">
                    Rp {{ number_format($totalSales ?? 0, 0, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="summary-label">Status Laporan</div>
                <div class="summary-value">
                    {{ $status ?? 'Semua Status' }}
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">
        Detail Transaksi
    </div>

    <table class="sales-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Metode Pembayaran</th>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($sales as $index => $sale)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td>
                        {{ $sale->transaction_code ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $sale->transaction_date ?? '-' }}
                    </td>

                    <td>
                        {{ $sale->cashier_name ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $sale->payment_method ?? '-' }}
                    </td>

                    <td class="center status">
                        {{ ucfirst($sale->status ?? '-') }}
                    </td>

                    <td class="right">
                        Rp {{ number_format($sale->total_price ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>

        @if (count($sales) > 0)
            <tfoot>
                <tr class="total-row">
                    <td colspan="6" class="right">
                        TOTAL PENJUALAN
                    </td>

                    <td class="right">
                        Rp {{ number_format($totalSales ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer">
        Sabana Friend Chicken | Laporan 
    </div>

</body>
</html>

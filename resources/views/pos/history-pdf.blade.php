<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Riwayat Penjualan</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 30px 30px 45px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #374151;
        }

        .header {
            border-bottom: 3px solid #1E3A5F;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            color: #1E3A5F;
            margin: 0 0 5px;
        }

        .subtitle {
            font-size: 10px;
            color: #6B7280;
        }

        .info {
            margin-bottom: 15px;
            font-size: 10px;
            line-height: 1.7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            display: table-header-group;
        }

        th {
            background-color: #1E3A5F;
            color: white;
            font-weight: bold;
            padding: 10px 7px;
            text-align: center;
            border: 1px solid #1E3A5F;
        }

        td {
            padding: 8px 7px;
            border: 1px solid #D1D5DB;
            vertical-align: middle;
        }

        tr:nth-child(even) {
            background-color: #F3F6FA;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .status {
            font-weight: bold;
        }

        .completed {
            color: #15803D;
        }

        .pending {
            color: #B45309;
        }

        .cancelled {
            color: #6B7280;
        }

        .total-row td {
            background-color: #1E3A5F;
            color: white;
            font-weight: bold;
            padding: 11px 8px;
            font-size: 11px;
        }

        .footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #6B7280;
        }

        .page-number:after {
            content: counter(page);
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="title">
            LAPORAN RIWAYAT PENJUALAN
        </div>

        <div class="subtitle">
            Laporan transaksi penjualan Sabana Friend Chicken
        </div>
    </div>

    <div class="info">
        <strong>Tanggal Cetak:</strong>
        {{ $printedAt->format('d/m/Y H:i') }}
        <br>

        <strong>Periode:</strong>
        {{ ucfirst($filters['period'] ?? 'all') }}
        <br>

        <strong>Status:</strong>
        {{ $filters['status'] ?? 'Semua Status' }}
        <br>

        <strong>Jumlah Transaksi:</strong>
        {{ $sales->count() }} transaksi
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="19%">Nomor Transaksi</th>
                <th width="17%">Tanggal Transaksi</th>
                <th width="16%">Kasir</th>
                <th width="17%">Metode Pembayaran</th>
                <th width="11%">Status</th>
                <th width="15%">Total Penjualan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($sales as $index => $sale)

                <tr>
                    <td class="center">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        {{ $sale->transaction_code }}
                    </td>

                    <td class="center">
                        {{ \Carbon\Carbon::parse($sale->transaction_date)->format('d/m/Y H:i') }}
                    </td>

                    <td>
                        {{ $sale->cashier_name ?? '-' }}
                    </td>

                    <td class="center">
                        @if($sale->payment_method === 'midtrans')
                            Midtrans Sandbox
                        @elseif($sale->payment_method === 'qr_demo')
                            QR Demo
                        @elseif($sale->payment_method === 'cash')
                            Cash
                        @else
                            -
                        @endif
                    </td>

                    <td class="center status
                        {{ $sale->status === 'completed'
                            ? 'completed'
                            : ($sale->status === 'pending'
                                ? 'pending'
                                : 'cancelled') }}">

                        @if($sale->status === 'completed')
                            Selesai
                        @elseif($sale->status === 'pending')
                            Pending
                        @elseif($sale->status === 'cancelled')
                            Dibatalkan
                        @else
                            {{ ucfirst($sale->status) }}
                        @endif
                    </td>

                    <td class="right">
                        Rp {{ number_format($sale->total_price, 0, ',', '.') }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7" class="center">
                        Tidak ada transaksi yang ditemukan.
                    </td>
                </tr>

            @endforelse

            <tr class="total-row">
                <td colspan="6" class="right">
                    TOTAL PENJUALAN
                </td>

                <td class="right">
                    Rp {{ number_format($totalSales, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Laporan Riwayat Penjualan -
        Halaman <span class="page-number"></span>
    </div>

</body>
</html>

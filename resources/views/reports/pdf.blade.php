<!DOCTYPE html>
<html>

<head>

    <title>Laporan Harian Cabang</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            padding: 30px;
            font-size: 12px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #D1D5DB;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 22px;
            margin-bottom: 5px;
        }

        .header p {
            color: #6B7280;
            font-size: 12px;
        }

        .summary {
            margin-bottom: 20px;
        }

        .summary table {
            width: 300px;
            margin-left: auto;
            border-collapse: collapse;
        }

        .summary td {
            padding: 6px 10px;
            border: 1px solid #D1D5DB;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .report-table th {
            background: #F3F4F6;
            border: 1px solid #D1D5DB;
            padding: 10px;
            text-align: left;
        }

        .report-table td {
            border: 1px solid #D1D5DB;
            padding: 10px;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            font-size: 11px;
            color: #6B7280;
            border-top: 1px solid #D1D5DB;
            padding-top: 10px;
        }
    </style>

</head>

<body>

    <div class="header">

        <h1>SMART REPORTING SYSTEM</h1>

        <p>
            Laporan Harian Operasional Cabang
        </p>

    </div>

    <div class="summary">

        <table>

            <tr>
                <td><strong>Total Laporan</strong></td>
                <td>{{ $reports->count() }}</td>
            </tr>

            <tr>
                <td><strong>Total Omzet</strong></td>
                <td>
                    Rp {{ number_format($reports->sum('omzet'), 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td><strong>Total Transaksi</strong></td>
                <td>
                    {{ $reports->sum('total_transaksi') }}
                </td>
            </tr>

        </table>

    </div>

    <table class="report-table">

        <thead>

            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Omzet</th>
                <th>Transaksi</th>
                <th>Produk Terlaris</th>
            </tr>

        </thead>

        <tbody>

            @foreach ($reports as $report)
                <tr>

                    <td>
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($report->report_date)->format('d-m-Y') }}
                    </td>

                    <td>
                        Rp {{ number_format($report->omzet, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ $report->total_transaksi }}
                    </td>

                    <td>
                        {{ $report->produk_terlaris }}
                    </td>

                </tr>
            @endforeach

        </tbody>

    </table>

    <div class="footer">

        © 2026 Smart Reporting System

    </div>

</body>

</html>

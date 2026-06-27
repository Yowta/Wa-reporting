@extends('layouts.app')

@section('title', 'Dashboard Admin - Smart Reporting')

@push('styles')
    <style>
        /* Admin Dashboard specific styling */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-bottom: 32px;
        }

        .kpi-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 28px;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
            border-color: var(--primary);
        }

        .kpi-icon-wrapper {
            position: absolute;
            top: 24px;
            right: 24px;
            width: 46px;
            height: 46px;
            border-radius: var(--radius-md);
            background: var(--primary-soft);
            color: var(--primary-text);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .kpi-icon-wrapper svg {
            width: 22px;
            height: 22px;
        }

        .kpi-card h3 {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            padding-right: 50px;
        }

        .kpi-card .value {
            font-size: 32px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -1px;
        }

        .dashboard-filter {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .dashboard-filter label {
            font-size: 14px;
            color: var(--muted);
            font-weight: 600;
        }

        .dashboard-filter input[type="month"] {
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            background: white;
            color: var(--text);
            font-size: 14px;
            outline: none;
            transition: var(--transition);
        }

        .dashboard-filter input[type="month"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        .dashboard-filter .btn-filter {
            padding: 10px 18px;
        }

        @media(max-width: 768px) {
            .kpi-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <div class="page-header">
        <div class="page-header-text">
            <h1>Dashboard</h1>
            <p>Ringkasan performa cabang dan aktivitas laporan harian Anda.</p>
        </div>
    </div>

    <form method="GET" class="dashboard-filter">
        <label for="report_month">Pilih Bulan</label>
        <input type="month" id="report_month" name="report_month" value="{{ $reportMonth ?? now()->format('Y-m') }}">
        <button type="submit" class="btn btn-primary btn-filter">Tampilkan Bulan</button>
    </form>

    <div class="kpi-grid">
        <!-- Total Omzet -->
        <div class="kpi-card">
            <div class="kpi-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h3>Total Omzet Cabang</h3>
                <div class="value">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="kpi-card">
            <div class="kpi-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </div>
            <div>
                <h3>Total Transaksi</h3>
                <div class="value">{{ $totalTransaksi }} Transaksi</div>
            </div>
        </div>
    </div>

    <!-- Recent Reports Table -->
    <div class="table-container">
        <div class="table-container-header">
            <div>
                <h2>Laporan Bulanan: {{ $displayMonth ?? now()->translatedFormat('F Y') }}</h2>
                <p style="color: var(--muted); margin-top: 6px;">Total laporan: {{ $totalLaporan ?? 0 }}, Omzet: Rp
                    {{ number_format($totalOmzet ?? 0, 0, ',', '.') }}, Transaksi: {{ $totalTransaksi ?? 0 }}</p>
            </div>
            <a href="{{ route('reports.index') }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    style="width: 18px; height: 18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Kelola Laporan</span>
            </a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal Laporan</th>
                        <th>Omzet Cabang</th>
                        <th>Jumlah Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td style="font-weight: 600;">{{ $report->report_date }}</td>
                            <td style="font-weight: 700; color: var(--primary-text);">
                                Rp {{ number_format($report->omzet, 0, ',', '.') }}
                            </td>
                            <td>{{ $report->total_transaksi }} Transaksi</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--muted); padding: 40px 20px;">
                                Belum ada laporan harian yang diisi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard Owner - Smart Reporting')

@push('styles')
<style>
    /* Unique Dashboard layout classes */
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-bottom: 32px;
    }

    .insight-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin-bottom: 32px;
    }

    .kpi-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 24px;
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
        top: 20px;
        right: 20px;
        width: 42px;
        height: 42px;
        border-radius: var(--radius-md);
        background: var(--primary-soft);
        color: var(--primary-text);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .kpi-icon-wrapper svg {
        width: 20px;
        height: 20px;
    }

    .kpi-card h3 {
        font-size: 13px;
        font-weight: 600;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 12px;
        padding-right: 40px;
    }

    .kpi-card .value {
        font-size: 28px;
        font-weight: 700;
        color: var(--text);
        letter-spacing: -0.5px;
    }

    .insight-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
    }

    .insight-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }

    .insight-card h3 {
        font-size: 13px;
        font-weight: 600;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 14px;
    }

    .insight-card .value {
        font-size: 20px;
        font-weight: 700;
        color: var(--primary-text);
        line-height: 1.4;
    }

    .insight-card .description {
        font-size: 14px;
        line-height: 1.6;
        color: var(--text);
    }

    .filter-section {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 20px 24px;
        margin-bottom: 32px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        box-shadow: var(--shadow-sm);
    }

    .filter-form {
        display: flex;
        align-items: flex-end;
        gap: 16px;
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .filter-group label {
        font-size: 12px;
        font-weight: 600;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-input {
        padding: 10px 14px;
        font-size: 14px;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        outline: none;
        background: white;
        color: var(--text);
        transition: var(--transition);
    }

    .filter-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-soft);
    }

    .chart-box {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 32px;
    }

    .chart-box-header {
        margin-bottom: 20px;
    }

    .chart-box-header h2 {
        font-size: 18px;
        font-weight: 700;
        color: var(--text);
    }

    @media(max-width: 1200px) {
        .kpi-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 768px) {
        .kpi-grid {
            grid-template-columns: 1fr;
        }
        .insight-grid {
            grid-template-columns: 1fr;
        }
        .filter-section {
            flex-direction: column;
            align-items: stretch;
        }
        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-text">
        <h1>Dashboard Owner</h1>
        <p>Monitoring performa bisnis seluruh cabang secara real-time.</p>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <form method="GET" class="filter-form">
        <div class="filter-group">
            <label>Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="filter-input">
        </div>
        <div class="filter-group">
            <label>Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="filter-input">
        </div>
        <button type="submit" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
            </svg>
            <span>Filter</span>
        </button>
    </form>
</div>

<!-- KPI Cards -->
<div class="kpi-grid">
    <!-- Total Cabang -->
    <div class="kpi-card">
        <div class="kpi-icon-wrapper">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
        </div>
        <div>
            <h3>Total Cabang</h3>
            <div class="value">{{ $totalCabang }}</div>
        </div>
    </div>

    <!-- Total Admin -->
    <div class="kpi-card">
        <div class="kpi-icon-wrapper">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
        <div>
            <h3>Total Admin</h3>
            <div class="value">{{ $totalAdmin }}</div>
        </div>
    </div>

    <!-- Total Omzet -->
    <div class="kpi-card">
        <div class="kpi-icon-wrapper">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div>
            <h3>Total Omzet</h3>
            <div class="value">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Total Transaksi -->
    <div class="kpi-card">
        <div class="kpi-icon-wrapper">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
        </div>
        <div>
            <h3>Total Transaksi</h3>
            <div class="value">{{ $totalTransaksi }}</div>
        </div>
    </div>
</div>

<!-- Insight Section -->
<div class="insight-grid">
    <!-- Best Branch -->
    <div class="insight-card">
        <h3>Cabang Terbaik</h3>
        <div class="value">
            @if ($bestBranch)
                <span class="badge badge-success" style="margin-bottom: 8px;">{{ $bestBranch->nama_cabang }}</span>
                <div>Rp {{ number_format($bestBranch->omzet, 0, ',', '.') }}</div>
            @else
                <span style="color: var(--muted); font-weight: 500;">Belum Ada Data</span>
            @endif
        </div>
    </div>

    <!-- Best Product -->
    <div class="insight-card">
        <h3>Produk Terlaris</h3>
        <div class="value">
            @if ($bestProduct && $bestProduct->produk_terlaris)
                <span class="badge badge-info" style="margin-bottom: 8px; max-width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $bestProduct->produk_terlaris }}</span>
                <div style="font-size: 14px; font-weight: 500; color: var(--muted)">Performa Tertinggi</div>
            @else
                <span style="color: var(--muted); font-weight: 500;">Belum Ada Data</span>
            @endif
        </div>
    </div>

    <!-- Latest Issue -->
    <div class="insight-card">
        <h3>Kendala Terakhir</h3>
        <div class="description">
            @if ($latestIssue && $latestIssue->kendala)
                <span class="badge badge-danger" style="margin-bottom: 8px;">Butuh Perhatian</span>
                <div style="font-weight: 500; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                    "{{ $latestIssue->kendala }}"
                </div>
            @else
                <span class="badge badge-success" style="margin-bottom: 8px;">Normal</span>
                <div style="color: var(--muted);">Tidak ada kendala operasional yang dilaporkan.</div>
            @endif
        </div>
    </div>
</div>

<!-- Chart Section -->
<div class="chart-box">
    <div class="chart-box-header">
        <h2>Trend Omzet Bisnis</h2>
    </div>
    <canvas id="omzetChart" style="max-height: 350px; width: 100%;"></canvas>
</div>

<!-- Recent Reports Table -->
<div class="table-container">
    <div class="table-container-header">
        <h2>Laporan Aktivitas Harian</h2>
        <a href="{{ route('summary-wa', request()->only(['start_date', 'end_date'])) }}" class="btn btn-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Riwayat Pengiriman</span>
        </a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Cabang</th>
                    <th>Omzet</th>
                    <th>Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $report)
                    <tr>
                        <td style="font-weight: 600;">{{ $report->report_date }}</td>
                        <td>{{ $report->branch->nama_cabang ?? '-' }}</td>
                        <td style="font-weight: 700; color: var(--primary-text);">
                            Rp {{ number_format($report->omzet, 0, ',', '.') }}
                        </td>
                        <td>{{ $report->total_transaksi }} Transaksi</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--muted); padding: 40px 20px;">
                            Tidak ada data laporan dalam rentang tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('omzetChart');
        if (!ctx) return;

        // Custom Gradient for Modern Line Chart
        const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(16, 185, 129, 0.25)');
        gradient.addColorStop(1, 'rgba(16, 185, 129, 0.00)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Total Omzet (Rp)',
                    data: @json($chartOmzet),
                    borderColor: '#10B981',
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointBackgroundColor: '#10B981',
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        padding: 12,
                        cornerRadius: 8,
                        backgroundColor: '#0F172A',
                        titleColor: '#FFFFFF',
                        bodyColor: '#A7F3D0',
                        bodyFont: {
                            weight: 'bold'
                        }
                    }
                },
                scales: {
                    y: {
                        grid: {
                            color: '#F1F5F9'
                        },
                        ticks: {
                            color: '#64748B',
                            font: {
                                family: 'Inter'
                            },
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#64748B',
                            font: {
                                family: 'Inter'
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endpush

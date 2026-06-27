@extends('layouts.app')

@section('title', 'Laporan Harian - Smart Reporting')

@push('styles')
    <style>
        /* Specific reports styling */
        .kpi-grid {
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

        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .action-left {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter-box {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-menu {
            position: relative;
        }

        .filter-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: white;
            color: var(--text);
            cursor: pointer;
            transition: var(--transition);
        }

        .filter-button:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        .filter-panel {
            position: absolute;
            top: 56px;
            right: 0;
            width: 280px;
            background: white;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 16px;
            z-index: 10;
            display: none;
            flex-direction: column;
            gap: 12px;
        }

        .filter-menu[open] .filter-panel {
            display: flex;
        }

        .filter-panel label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--text);
        }

        .filter-panel .filter-radio {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-panel .filter-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .filter-panel .filter-input {
            width: 100%;
        }

        .filter-input {
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            font-size: 14px;
            outline: none;
            background: white;
            color: var(--text);
            transition: var(--transition);
        }

        summary {
            list-style: none;
        }

        summary::-webkit-details-marker {
            display: none;
        }

        .hidden {
            display: none !important;
        }

        .filter-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        /* WhatsApp Button Override */
        .btn-whatsapp {
            background: #25D366;
            color: white;
        }

        .btn-whatsapp:hover {
            background: #20BA56;
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.2);
        }

        @media(max-width: 992px) {
            .kpi-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 768px) {
            .kpi-grid {
                grid-template-columns: 1fr;
            }

            .action-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .action-left {
                flex-direction: column;
            }

            .filter-box {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-input {
                width: 100%;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dateGroup = document.querySelector('.filter-group-date');
            const monthGroup = document.querySelector('.filter-group-month');
            const radios = document.querySelectorAll('input[name="filter_type"]');

            function updateFields() {
                const selected = document.querySelector('input[name="filter_type"]:checked');
                if (!selected) {
                    return;
                }

                if (selected.value === 'date') {
                    dateGroup.classList.remove('hidden');
                    monthGroup.classList.add('hidden');
                } else {
                    monthGroup.classList.remove('hidden');
                    dateGroup.classList.add('hidden');
                }
            }

            radios.forEach((radio) => {
                radio.addEventListener('change', updateFields);
            });

            updateFields();
        });
    </script>
@endpush

@section('content')
    <div class="page-header">
        <div class="page-header-text">
            <h1>Laporan Harian</h1>
            <p>Kelola dan pantau seluruh laporan operasional harian cabang Anda.</p>
        </div>
    </div>

    <!-- Laporan KPI Cards -->
    <div class="kpi-grid">
        <!-- Total Laporan -->
        <div class="kpi-card">
            <div class="kpi-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <h3>Total Laporan</h3>
                <div class="value">{{ $totalLaporan }}</div>
            </div>
        </div>

        <!-- Total Omzet -->
        <div class="kpi-card">
            <div class="kpi-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <div>
                <h3>Total Transaksi</h3>
                <div class="value">{{ $totalTransaksi }}</div>
            </div>
        </div>
    </div>

    <div class="table-container">
        <div class="table-container-header">
            <h2>Daftar Laporan Operasional</h2>
            <p style="color: var(--muted); margin-top: 8px;">
                Menampilkan:
                @if (request('report_month'))
                    {{ \Carbon\Carbon::createFromFormat('Y-m', request('report_month'))->translatedFormat('F Y') }}
                @elseif(request('report_date'))
                    {{ \Carbon\Carbon::parse(request('report_date'))->format('d-m-Y') }}
                @else
                    Semua laporan
                @endif
            </p>
        </div>

        <!-- Action Bar -->
        <div style="padding: 20px 24px; border-bottom: 1px solid var(--border);" class="action-bar">
            <div class="action-left">
                <a href="{{ route('reports.create') }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        style="width: 18px; height: 18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Input Laporan</span>
                </a>

                <a href="{{ route('reports.pdf') }}" class="btn btn-secondary"
                    style="border-color: #FCA5A5; color: #DC2626; background: #FEF2F2;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        style="width: 18px; height: 18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Ekspor PDF</span>
                </a>
                @if (request('report_month'))
                    <form id="send-month-form" method="POST" action="{{ route('reports.send-month') }}"
                        style="display: inline-flex; align-items: center; margin-left: 8px;">
                        @csrf
                        <input type="hidden" name="report_month" value="{{ request('report_month') }}">
                        <button type="button" class="btn btn-whatsapp"
                            style="display: inline-flex; align-items: center; gap: 6px;"
                            onclick="window.triggerGlobalConfirm('Kirim Rekap Bulanan','Kirim rekap laporan bulan {{ \Carbon\Carbon::createFromFormat('Y-m', request('report_month'))->translatedFormat('F Y') }} ke WhatsApp owner?', 'send-month-form', 'whatsapp')">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                style="width: 18px; height: 18px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <span>Kirim Rekap Bulanan</span>
                        </button>
                    </form>
                @endif
            </div>

            <details class="filter-menu">
                <summary class="filter-button" aria-label="Filter Laporan">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </summary>
                <form method="GET" class="filter-panel">
                    <div class="filter-radio">
                        <label>
                            <input type="radio" name="filter_type" value="date"
                                {{ request('filter_type') === 'date' || (!request('filter_type') && !request('report_month')) ? 'checked' : '' }}>
                            Filter Hari
                        </label>
                        <label>
                            <input type="radio" name="filter_type" value="month"
                                {{ request('filter_type') === 'month' || (!request('filter_type') && request('report_month')) ? 'checked' : '' }}>
                            Filter Bulan
                        </label>
                    </div>
                    <div class="filter-group filter-group-date">
                        <input type="date" name="report_date" value="{{ request('report_date') }}"
                            class="filter-input field-date">
                    </div>
                    <div class="filter-group filter-group-month hidden">
                        <input type="month" name="report_month" value="{{ request('report_month') }}"
                            class="filter-input field-month">
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                        <button type="submit" class="btn btn-primary" style="flex: 1;">Terapkan</button>
                        @if (request('report_month') || request('report_date'))
                            <a href="{{ route('reports.index') }}" class="btn btn-secondary"
                                style="flex: 1; text-align: center;">Reset</a>
                        @endif
                    </div>
                </form>
            </details>
        </div>

        <!-- Table content -->
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Tanggal Laporan</th>
                        <th>Omzet Harian</th>
                        <th>Jumlah Transaksi</th>
                        @unless ($isMonthly ?? false)
                            <th>Produk Terlaris</th>
                        @endunless
                        <th style="width: 280px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        <tr>
                            <td style="font-weight: 600; color: var(--muted);">{{ $loop->iteration }}</td>
                            <td style="font-weight: 600;">
                                {{ \Carbon\Carbon::parse($report->report_date)->format('d-m-Y') }}
                            </td>
                            <td style="font-weight: 700; color: var(--primary-text);">
                                Rp {{ number_format($report->omzet, 0, ',', '.') }}
                            </td>
                            <td>{{ $report->total_transaksi }} Transaksi</td>
                            @unless ($isMonthly ?? false)
                                <td>
                                    @if ($report->produk_terlaris)
                                        <span class="badge badge-info">{{ $report->produk_terlaris }}</span>
                                    @else
                                        <span style="color: var(--muted-light)">-</span>
                                    @endif
                                </td>
                            @endunless
                            <td>
                                <div style="display: flex; gap: 6px; justify-content: center;">
                                    <a href="{{ route('reports.show', $report->id) }}" class="btn btn-secondary"
                                        style="padding: 6px 10px; font-size: 13px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" style="width: 14px; height: 14px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span>Detail</span>
                                    </a>

                                    <a href="{{ route('reports.edit', $report->id) }}" class="btn btn-secondary"
                                        style="padding: 6px 10px; font-size: 13px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" style="width: 14px; height: 14px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    <form id="send-form-{{ $report->id }}"
                                        action="{{ route('reports.send-now', $report->id) }}" method="POST"
                                        style="display:none;">
                                        @csrf
                                    </form>
                                    <button type="button" class="btn btn-whatsapp"
                                        style="padding: 6px 10px; font-size: 13px;"
                                        onclick="window.triggerGlobalConfirm('Kirim Laporan','Apakah Anda yakin ingin mengirim laporan tanggal {{ \Carbon\Carbon::parse($report->report_date)->format('d-m-Y') }} ke WhatsApp owner sekarang?', 'send-form-{{ $report->id }}', 'whatsapp')">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            style="width: 14px; height: 14px; display: inline-block; vertical-align: middle;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                        </svg>
                                        <span>Kirim WA</span>
                                    </button>

                                    <form id="delete-form-{{ $report->id }}"
                                        action="{{ route('reports.destroy', $report->id) }}" method="POST"
                                        style="display:none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <button type="button" class="btn btn-danger"
                                        style="padding: 6px 10px; font-size: 13px;"
                                        @click="triggerConfirm('Hapus Laporan', 'Apakah Anda yakin ingin menghapus laporan tanggal {{ \Carbon\Carbon::parse($report->report_date)->format('d-m-Y') }} ini?', () => document.getElementById('delete-form-{{ $report->id }}').submit())">
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isMonthly ?? false ? 5 : 6 }}"
                                style="text-align: center; color: var(--muted); padding: 40px 20px;">
                                Tidak ada laporan yang tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination links -->
        @if ($reports->hasPages())
            <div style="padding: 20px 24px; border-top: 1px solid var(--border); display: flex; justify-content: center;">
                {{ $reports->links() }}
            </div>
        @endif
    </div>
@endsection

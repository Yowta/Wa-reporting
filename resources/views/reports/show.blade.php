@extends('layouts.app')

@section('title', 'Detail Laporan - Smart Reporting')

@push('styles')
<style>
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin-bottom: 32px;
    }

    .detail-item {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: flex-start;
        gap: 16px;
    }

    .detail-icon {
        width: 44px;
        height: 44px;
        border-radius: var(--radius-md);
        background: var(--primary-soft);
        color: var(--primary-text);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .detail-icon svg {
        width: 20px;
        height: 20px;
    }

    .detail-content {
        min-width: 0;
    }

    .detail-label {
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    .detail-value {
        font-size: 18px;
        font-weight: 700;
        color: var(--text);
        word-break: break-word;
    }

    .detail-item-full {
        grid-column: 1 / -1;
        flex-direction: column;
        gap: 8px;
    }

    .detail-item-full .detail-label {
        border-bottom: 1px solid var(--border);
        padding-bottom: 8px;
        width: 100%;
        margin-bottom: 4px;
    }

    .detail-item-full .detail-value {
        font-size: 15px;
        font-weight: 500;
        line-height: 1.6;
        color: #334155;
    }

    @media(max-width: 992px) {
        .detail-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 768px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-text">
        <h1>Detail Laporan Harian</h1>
        <p>Detail informasi operasional cabang tanggal {{ \Carbon\Carbon::parse($report->report_date)->format('d-m-Y') }}.</p>
    </div>
    <div style="display: flex; gap: 12px;">
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali</span>
        </a>
        <a href="{{ route('reports.edit', $report->id) }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            <span>Edit Laporan</span>
        </a>
    </div>
</div>

<div class="detail-grid">
    <!-- Tanggal Laporan -->
    <div class="detail-item">
        <div class="detail-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
        <div class="detail-content">
            <div class="detail-label">Tanggal Laporan</div>
            <div class="detail-value">{{ \Carbon\Carbon::parse($report->report_date)->format('d-m-Y') }}</div>
        </div>
    </div>

    <!-- Omzet -->
    <div class="detail-item">
        <div class="detail-icon" style="background: var(--success-soft); color: var(--success-text);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div class="detail-content">
            <div class="detail-label">Omzet Terkumpul</div>
            <div class="detail-value" style="color: var(--success-text);">Rp {{ number_format($report->omzet, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Total Transaksi -->
    <div class="detail-item">
        <div class="detail-icon" style="background: var(--info-soft); color: var(--info-text);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
        </div>
        <div class="detail-content">
            <div class="detail-label">Total Transaksi</div>
            <div class="detail-value">{{ $report->total_transaksi }} Transaksi</div>
        </div>
    </div>

    <!-- Produk Terlaris -->
    <div class="detail-item">
        <div class="detail-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
            </svg>
        </div>
        <div class="detail-content">
            <div class="detail-label">Produk Terlaris</div>
            <div class="detail-value">{{ $report->produk_terlaris ?: '-' }}</div>
        </div>
    </div>

    <!-- Stok Menipis -->
    <div class="detail-item">
        <div class="detail-icon" style="background: var(--warning-soft); color: var(--warning-text);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        <div class="detail-content">
            <div class="detail-label">Stok Menipis / Habis</div>
            <div class="detail-value" style="{{ $report->stok_menipis ? 'color: var(--warning-text);' : '' }}">
                {{ $report->stok_menipis ?: 'Tidak ada' }}
            </div>
        </div>
    </div>

    <!-- Kondisi Customer -->
    <div class="detail-item">
        <div class="detail-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
        <div class="detail-content">
            <div class="detail-label">Kondisi Pengunjung</div>
            <div class="detail-value">
                @if ($report->kondisi_customer === 'Ramai')
                    <span class="badge badge-success">Ramai</span>
                @elseif ($report->kondisi_customer === 'Sepi')
                    <span class="badge badge-danger">Sepi</span>
                @else
                    <span class="badge badge-info">Normal</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Kendala Operasional -->
    <div class="detail-item detail-item-full">
        <div class="detail-label">Kendala Operasional</div>
        <div class="detail-value">
            @if ($report->kendala)
                <div style="background: var(--danger-soft); color: var(--danger-text); padding: 12px 16px; border-radius: var(--radius-md); border-left: 4px solid var(--danger);">
                    {{ $report->kendala }}
                </div>
            @else
                <div style="color: var(--muted); font-style: italic;">Tidak ada kendala operasional yang dilaporkan.</div>
            @endif
        </div>
    </div>

    <!-- Catatan Tambahan -->
    <div class="detail-item detail-item-full">
        <div class="detail-label">Catatan Tambahan / Feedback</div>
        <div class="detail-value">
            @if ($report->catatan)
                <div style="background: #F8FAFC; border: 1px solid var(--border); padding: 12px 16px; border-radius: var(--radius-md);">
                    {{ $report->catatan }}
                </div>
            @else
                <div style="color: var(--muted); font-style: italic;">Tidak ada catatan tambahan.</div>
            @endif
        </div>
    </div>
</div>
@endsection

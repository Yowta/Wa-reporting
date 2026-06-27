@extends('layouts.app')

@section('title', 'Edit Laporan Harian - Smart Reporting')

@section('content')
    <div class="page-header">
        <div class="page-header-text">
            <h1>Edit Laporan Harian</h1>
            <p>Perbarui data operasional cabang untuk tanggal
                {{ \Carbon\Carbon::parse($report->report_date)->format('d-m-Y') }}.</p>
        </div>
        <div>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    style="width: 18px; height: 18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <div class="card" style="max-width: 900px;">
        @if ($errors->any())
            <div class="alert alert-danger" style="flex-direction: column; align-items: flex-start; gap: 8px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span style="font-weight: 700;">Terjadi Kesalahan Pengisian:</span>
                </div>
                <ul style="margin-left: 28px; font-size: 13px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('reports.update', $report->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="report_date">Tanggal Laporan</label>
                    <input type="date" id="report_date" name="report_date" class="form-control"
                        value="{{ old('report_date', $report->report_date) }}" required>
                </div>

                <div class="form-group">
                    <label for="omzet">Total Omzet Harian (Rp)</label>
                    <input type="number" id="omzet" name="omzet" class="form-control"
                        value="{{ old('omzet', $report->omzet) }}" required>
                </div>

                <div class="form-group">
                    <label for="total_transaksi">Total Transaksi</label>
                    <input type="number" id="total_transaksi" name="total_transaksi" class="form-control"
                        value="{{ old('total_transaksi', $report->total_transaksi) }}" required>
                </div>

                <div class="form-group">
                    <label for="produk_terlaris">Produk Terlaris</label>
                    <input type="text" id="produk_terlaris" name="produk_terlaris" list="products-list"
                        class="form-control" value="{{ old('produk_terlaris', $report->produk_terlaris) }}">
                </div>

                <div class="form-group">
                    <label for="stok_menipis">Stok Menipis / Habis</label>
                    <input type="text" id="stok_menipis" name="stok_menipis" list="products-list" class="form-control"
                        value="{{ old('stok_menipis', $report->stok_menipis) }}">
                </div>

                <div class="form-group">
                    <label for="kondisi_customer">Kondisi Pengunjung (Customer)</label>
                    <select id="kondisi_customer" name="kondisi_customer" class="form-control">
                        <option value="Normal"
                            {{ old('kondisi_customer', $report->kondisi_customer) == 'Normal' ? 'selected' : '' }}>Normal
                        </option>
                        <option value="Ramai"
                            {{ old('kondisi_customer', $report->kondisi_customer) == 'Ramai' ? 'selected' : '' }}>Ramai
                            (Sangat Padat)</option>
                        <option value="Sepi"
                            {{ old('kondisi_customer', $report->kondisi_customer) == 'Sepi' ? 'selected' : '' }}>Sepi
                        </option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label for="kendala">Kendala Operasional</label>
                    <textarea id="kendala" name="kendala" class="form-control" rows="3">{{ old('kendala', $report->kendala) }}</textarea>
                </div>

                <div class="form-group full-width">
                    <label for="catatan">Catatan Tambahan / Feedback</label>
                    <textarea id="catatan" name="catatan" class="form-control" rows="3">{{ old('catatan', $report->catatan) }}</textarea>
                </div>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 32px; justify-content: flex-end;">
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        style="width: 18px; height: 18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
@endsection

@if (isset($productNames) && $productNames->isNotEmpty())
    <datalist id="products-list">
        @foreach ($productNames as $p)
            <option value="{{ $p }}"></option>
        @endforeach
    </datalist>
@endif

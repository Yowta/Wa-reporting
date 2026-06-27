@extends('layouts.app')

@section('title', 'Riwayat Pengiriman WA - Smart Reporting')

@section('content')
    <div class="page-header">
        <div class="page-header-text">
            <h1>Riwayat Pengiriman WhatsApp</h1>
            <p>Pantau log laporan harian yang telah terkirim ke WhatsApp owner beserta status pengiriman.</p>
        </div>

    </div>

    <div class="table-container">
        <div class="table-container-header">
            <h2>Log Pengiriman WhatsApp</h2>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Waktu Kirim</th>
                        <th>Tanggal Laporan</th>
                        <th>Cabang</th>
                        <th>Dikirim Oleh</th>
                        <th>No. Tujuan</th>
                        <th>Status</th>
                        <th>Detail Respons / Log Error</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deliveries as $delivery)
                        <tr>
                            <td style="font-weight: 600; color: var(--text);">
                                {{ $delivery->sent_at?->format('d-m-Y H:i') ?? '-' }} WIB
                            </td>
                            <td style="font-weight: 600;">
                                {{ $delivery->report?->report_date ?? '-' }}
                            </td>
                            <td>
                                @if ($delivery->report?->branch)
                                    <span class="badge badge-info">{{ $delivery->report->branch->nama_cabang }}</span>
                                @else
                                    <span style="color: var(--muted-light)">-</span>
                                @endif
                            </td>
                            <td>
                                {{ $delivery->user?->name ?? 'Sistem Otomatis' }}
                            </td>
                            <td style="font-family: monospace; font-size: 13px;">
                                {{ $delivery->target_phone }}
                            </td>
                            <td>
                                <span
                                    class="badge {{ $delivery->status === 'berhasil' ? 'badge-success' : 'badge-danger' }}">
                                    {{ $delivery->status }}
                                </span>
                            </td>
                            <td
                                style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 13px; color: var(--muted);">
                                @if ($delivery->status === 'berhasil')
                                    <span style="color: var(--primary-text);">Respons API: OK (Code
                                        {{ $delivery->response_status ?? '200' }})</span>
                                @else
                                    <span style="color: var(--danger-text);"
                                        title="{{ $delivery->error_message ?: 'Gagal (Response ' . $delivery->response_status . ')' }}">
                                        {{ $delivery->error_message ?: 'Response Code ' . ($delivery->response_status ?? '400') }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--muted); padding: 40px 20px;">
                                Tidak ada log riwayat pengiriman WhatsApp laporan harian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($deliveries->hasPages())
            <div style="padding: 20px 24px; border-top: 1px solid var(--border); display: flex; justify-content: center;">
                {{ $deliveries->links() }}
            </div>
        @endif
    </div>
@endsection

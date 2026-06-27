@extends('layouts.app')

@section('title', 'Data Cabang - Smart Reporting')

@section('content')
<div class="page-header">
    <div class="page-header-text">
        <h1>Data Cabang</h1>
        <p>Kelola data cabang yang terhubung ke sistem pelaporan.</p>
    </div>
    <div>
        <a href="{{ route('branches.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Tambah Cabang</span>
        </a>
    </div>
</div>

<div class="table-container">
    <div class="table-container-header">
        <h2>Daftar Cabang Aktif</h2>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Nama Cabang</th>
                    <th>Alamat Cabang</th>
                    <th style="width: 200px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($branches as $branch)
                    <tr>
                        <td style="font-weight: 600; color: var(--muted);">#{{ $branch->id }}</td>
                        <td style="font-weight: 600;">{{ $branch->nama_cabang }}</td>
                        <td>{{ $branch->alamat }}</td>
                        <td>
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="{{ route('branches.edit', $branch->id) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 13px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 14px; height: 14px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span>Edit</span>
                                </a>

                                <form id="del-branch-{{ $branch->id }}" action="{{ route('branches.destroy', $branch->id) }}" method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <button type="button" class="btn btn-danger" style="padding: 6px 12px; font-size: 13px;"
                                    onclick="window.triggerGlobalConfirm('Hapus Cabang', 'Apakah Anda yakin ingin menghapus cabang <strong>{{ $branch->nama_cabang }}</strong> beserta seluruh data terkait? Tindakan ini tidak dapat dibatalkan.', 'del-branch-{{ $branch->id }}', 'danger')">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 14px; height: 14px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--muted); padding: 40px 20px;">
                            Tidak ada data cabang yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

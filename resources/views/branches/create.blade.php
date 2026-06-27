@extends('layouts.app')

@section('title', 'Tambah Cabang - Smart Reporting')

@section('content')
<div class="page-header">
    <div class="page-header-text">
        <h1>Tambah Cabang Baru</h1>
        <p>Hubungkan cabang baru Anda ke dalam sistem monitoring pelaporan.</p>
    </div>
    <div>
        <a href="{{ route('branches.index') }}" class="btn btn-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali</span>
        </a>
    </div>
</div>

<div class="card" style="max-width: 800px;">
    @if ($errors->any())
        <div class="alert alert-danger" style="flex-direction: column; align-items: flex-start; gap: 8px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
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

    <form method="POST" action="{{ route('branches.store') }}">
        @csrf

        <div class="form-group">
            <label for="nama_cabang">Nama Cabang</label>
            <input
                type="text"
                id="nama_cabang"
                name="nama_cabang"
                class="form-control"
                placeholder="Contoh: Cabang Bandung"
                value="{{ old('nama_cabang') }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="alamat">Alamat Lengkap</label>
            <textarea
                id="alamat"
                name="alamat"
                class="form-control"
                placeholder="Tuliskan alamat lengkap operasional cabang..."
                rows="4"
                required
            >{{ old('alamat') }}</textarea>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 32px; justify-content: flex-end;">
            <a href="{{ route('branches.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                </svg>
                <span>Simpan Cabang</span>
            </button>
        </div>
    </form>
</div>
@endsection

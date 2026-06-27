@extends('layouts.app')

@section('title', 'Data Admin Cabang - Smart Reporting')

@section('content')
<div class="page-header">
    <div class="page-header-text">
        <h1>Admin Cabang</h1>
        <p>Kelola akun administrator untuk setiap cabang operasional.</p>
    </div>
    <div>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
            <span>Tambah Admin</span>
        </a>
    </div>
</div>

<div class="table-container">
    <div class="table-container-header">
        <h2>Daftar Administrator Cabang</h2>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>No. HP / WhatsApp</th>
                    <th>Asosiasi Cabang</th>
                    <th>Peran</th>
                    <th style="width: 200px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td style="font-weight: 600; color: var(--muted);">{{ $loop->iteration }}</td>
                        <td style="font-weight: 600;">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone_number ?: '-' }}</td>
                        <td>
                            @if($user->branch)
                                <span class="badge badge-info">{{ $user->branch->nama_cabang }}</span>
                            @else
                                <span style="color: var(--muted-light)">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $user->role === 'owner' ? 'badge-success' : 'badge-warning' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 13px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 14px; height: 14px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span>Edit</span>
                                </a>

                                <form id="del-user-{{ $user->id }}" action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <button type="button" class="btn btn-danger" style="padding: 6px 12px; font-size: 13px;"
                                    onclick="window.triggerGlobalConfirm('Hapus Admin', 'Apakah Anda yakin ingin menghapus akun admin <strong>{{ $user->name }}</strong>? Tindakan ini tidak dapat dibatalkan.', 'del-user-{{ $user->id }}', 'danger')">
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
                        <td colspan="7" style="text-align: center; color: var(--muted); padding: 40px 20px;">
                            Tidak ada data administrator cabang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

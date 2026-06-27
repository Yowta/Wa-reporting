@extends('layouts.app')

@section('title', 'Produk - Smart Reporting')

@section('content')
    <div class="page-header">
        <div class="page-header-text">
            <h1>Daftar Produk</h1>
            <p>Kelola daftar produk kosmetik dan cari berdasarkan nama, merek, atau kode barang.</p>
        </div>
    </div>

    <div class="table-container">
        <div class="table-container-header"
            style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px; align-items: center;">
            <div>
                <h2>Produk Kosmetik</h2>
                <p style="color: var(--muted); margin-top: 8px;">Total produk: {{ $products->total() }}</p>
            </div>

            <form id="product-search-form" method="GET" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <input id="product-search-input" type="text" name="search" value="{{ $search }}" placeholder="Cari nama, merek, atau kode..."
                    class="filter-input" style="min-width: 220px;">
                <select name="sort" class="filter-input" style="width: 180px;">
                    <option value="asc" {{ $sort === 'asc' ? 'selected' : '' }}>Nama A - Z</option>
                    <option value="desc" {{ $sort === 'desc' ? 'selected' : '' }}>Nama Z - A</option>
                </select>
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Kode Barang</th>
                        <th>Nama</th>
                        <th>Merek</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td style="font-weight: 600; color: var(--muted);">
                                {{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}</td>
                            <td>{{ $product->kode_barang }}</td>
                            <td>{{ $product->nama }}</td>
                            <td>{{ $product->merek }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--muted); padding: 40px 20px;">
                                Tidak ada produk yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div style="padding: 20px 24px; border-top: 1px solid var(--border); display: flex; justify-content: center;">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('product-search-input');
        const searchForm = document.getElementById('product-search-form');

        if (!searchInput || !searchForm) {
            return;
        }

        let timeout = null;

        searchInput.addEventListener('input', function () {
            clearTimeout(timeout);
            timeout = setTimeout(function () {
                if (searchInput.value.trim() === '') {
                    const url = new URL(window.location.href);
                    url.searchParams.delete('search');
                    window.location.href = url.toString();
                    return;
                }
                searchForm.submit();
            }, 300);
        });
    });
</script>
@endpush

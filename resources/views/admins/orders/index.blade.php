
@extends('admins.layouts.app')

@section('title', 'Kelola Transaksi')

@section('content')

<div class="content-card transaksi-page">

    <div class="card-heading">
        <h3>Kelola Transaksi</h3>
        <p>Kelola dan pantau seluruh pesanan pelanggan Peken Mojo.</p>
    </div>

    @if(session('success'))
        <div class="transaksi-alert success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="transaksi-alert error">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="transaksi-stats">

        <div class="transaksi-stat">
            <div class="stat-icon">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div>
                <span>Total Transaksi</span>
                <h3>{{ $totalTransaksi }}</h3>
            </div>
        </div>

        <div class="transaksi-stat">
            <div class="stat-icon pending">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div>
                <span>Menunggu Pembayaran</span>
                <h3>{{ $menungguPembayaran }}</h3>
            </div>
        </div>

        <div class="transaksi-stat">
            <div class="stat-icon process">
                <i class="fa-solid fa-box"></i>
            </div>
            <div>
                <span>Sedang Diproses</span>
                <h3>{{ $diproses }}</h3>
            </div>
        </div>

        <div class="transaksi-stat">
            <div class="stat-icon done">
                <i class="fa-solid fa-check-circle"></i>
            </div>
            <div>
                <span>Transaksi Selesai</span>
                <h3>{{ $selesai }}</h3>
            </div>
        </div>

        <div class="transaksi-stat">
            <div class="stat-icon done">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <div>
                <span>Total Pendapatan</span>
                <h3>
                    Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                </h3>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="transaksi-filter">

        <form action="{{ route('admin.orders.index') }}" method="GET">

            <div class="filter-search">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nomor pesanan, nama pembeli, atau nomor HP..."
                >
            </div>

            <select name="status">
                <option value="">Semua Status</option>

                <option value="menunggu_pembayaran"
                    @selected(request('status') === 'menunggu_pembayaran')>
                    Menunggu Pembayaran
                </option>

                <option value="diproses"
                    @selected(request('status') === 'diproses')>
                    Diproses
                </option>

                <option value="dikirim"
                    @selected(request('status') === 'dikirim')>
                    Dikirim
                </option>

                <option value="selesai"
                    @selected(request('status') === 'selesai')>
                    Selesai
                </option>

                <option value="dibatalkan"
                    @selected(request('status') === 'dibatalkan')>
                    Dibatalkan
                </option>
            </select>

            <button type="submit" class="filter-button">
                <i class="fa-solid fa-filter"></i>
                Filter
            </button>

            <a href="{{ route('admin.orders.index') }}" class="reset-button">
                Reset
            </a>

        </form>

    </div>

    {{-- TABEL --}}
    <div class="transaksi-table-wrapper">

        <table class="table transaksi-table">

            <thead>
                <tr>
                    <th>ID Pesanan</th>
                    <th>Pembeli</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Pembayaran</th>
                    <th>Pengiriman</th>
                    <th>Status Pesanan</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($orders as $order)

                    @php
                        $statusLabel = [
                            'menunggu_pembayaran' => 'Menunggu Pembayaran',
                            'diproses' => 'Diproses',
                            'dikirim' => 'Dikirim',
                            'selesai' => 'Selesai',
                            'dibatalkan' => 'Dibatalkan',
                        ];

                        $produkPertama = $order->details->first();
                    @endphp

                    <tr>

                        <td>
                            <strong class="order-id">
                                #{{ $order->id }}
                            </strong>
                        </td>

                        <td>
                            <div class="buyer-info">
                                <strong>{{ $order->nama_penerima }}</strong>
                                <small>{{ $order->no_hp }}</small>
                            </div>
                        </td>

                        <td>
                            <div class="order-product">
                                <strong>
                                    {{ $produkPertama->nama_produk ?? 'Produk tidak tersedia' }}
                                </strong>

                                @if($order->details->count() > 1)
                                    <small>
                                        + {{ $order->details->count() - 1 }} produk lainnya
                                    </small>
                                @elseif($produkPertama?->variasi_produk)
                                    <small>
                                        {{ $produkPertama->variasi_produk }}
                                    </small>
                                @endif
                            </div>
                        </td>

                        <td>
                            {{ $order->details->sum('jumlah') }} item
                        </td>

                        <td>
                            <strong class="order-price">
                                Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                            </strong>
                        </td>

                        {{-- STATUS PEMBAYARAN --}}
                        <td>
                            <div>
                                <strong>
                                    {{ strtoupper($order->metode_pembayaran) }}
                                </strong>

                                <br>

                                @if($order->status_pembayaran === 'dibayar')
                                    <span class="status-badge status-success">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Sudah Dibayar
                                    </span>
                                @else
                                    <span class="status-badge status-warning">
                                        <i class="fa-solid fa-clock"></i>
                                        Belum Dibayar
                                    </span>
                                @endif
                            </div>
                        </td>

                        <td>
                            {{ ucwords(str_replace('_', ' ', $order->metode_pengiriman)) }}
                        </td>

                        {{-- STATUS PESANAN --}}
                        <td>
                            <span class="status-badge status-{{ $order->status }}">
                                {{ $statusLabel[$order->status] ?? $order->status }}
                            </span>
                        </td>

                        <td>
                            {{ $order->created_at?->format('d/m/Y') }}
                        </td>

                        {{-- AKSI DETAIL TRANSAKSI --}}
                        <td>
                            <a
                                href="{{ route('admin.orders.show', $order->id) }}"
                                class="detail-button"
                            >
                                <i class="fa-solid fa-eye"></i>
                                Detail
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="10">
                            <div class="transaksi-empty">
                                <i class="fa-solid fa-receipt"></i>
                                <h4>Belum Ada Transaksi</h4>
                                <p>Data pesanan pelanggan akan muncul di sini.</p>
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="transaksi-pagination">
        {{ $orders->links() }}
    </div>

</div>

@endsection


@extends('admins.layouts.app')

@section('title', 'Detail Transaksi')

@section('content')

@php
    $statusPesanan = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    $statusPembayaran = [
        'belum_bayar' => 'Belum Dibayar',
        'menunggu_validasi' => 'Menunggu Verifikasi',
        'dibayar' => 'Sudah Dibayar (Simulasi)',
        'ditolak' => 'Ditolak',
        'tidak_berlaku' => 'Tidak Berlaku',
    ];

    $status = $order->status;
    $pembayaran = $order->status_pembayaran ?? 'belum_bayar';
@endphp

<div class="content-card transaksi-page">

    <div class="card-heading">
        <div>
            <h3>Detail Transaksi</h3>
            <p>Informasi lengkap pesanan pelanggan Peken Mojo.</p>
        </div>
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

    @if($errors->any())
        <div class="transaksi-alert error">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.orders.index') }}" class="reset-button">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Daftar Transaksi
        </a>
    </div>

    {{-- INFORMASI UTAMA --}}
    <div class="transaksi-stats">

        <div class="transaksi-stat">
            <div class="stat-icon">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div>
                <span>ID Pesanan</span>
                <h3>#{{ $order->id }}</h3>
            </div>
        </div>

        <div class="transaksi-stat">
            <div class="stat-icon pending">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div>
                <span>Status Pembayaran</span>
                <h3>{{ $statusPembayaran[$pembayaran] ?? $pembayaran }}</h3>
            </div>
        </div>

        <div class="transaksi-stat">
            <div class="stat-icon process">
                <i class="fa-solid fa-box"></i>
            </div>
            <div>
                <span>Status Pesanan</span>
                <h3>{{ $statusPesanan[$status] ?? $status }}</h3>
            </div>
        </div>

        <div class="transaksi-stat">
            <div class="stat-icon done">
                <i class="fa-solid fa-calendar"></i>
            </div>
            <div>
                <span>Tanggal Pesanan</span>
                <h3>{{ $order->created_at?->format('d/m/Y') }}</h3>
            </div>
        </div>

    </div>

    {{-- INFORMASI PEMBELI --}}
    <div class="card-heading" style="margin-top: 30px;">
        <h3>Informasi Pembeli</h3>
        <p>Data pelanggan yang melakukan pemesanan.</p>
    </div>

    <div class="transaksi-table-wrapper">
        <table class="table transaksi-table">
            <tbody>
                <tr>
                    <th style="width: 220px;">Nama Penerima</th>
                    <td>{{ $order->nama_penerima }}</td>
                </tr>
                <tr>
                    <th>Nomor HP</th>
                    <td>{{ $order->no_hp }}</td>
                </tr>
                <tr>
                    <th>Email Akun</th>
                    <td>{{ $order->user?->email ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal Pemesanan</th>
                    <td>{{ $order->created_at?->format('d F Y, H:i') }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- DAFTAR PRODUK --}}
    <div class="card-heading" style="margin-top: 30px;">
        <h3>Produk yang Dipesan</h3>
        <p>Daftar produk dan variasi dalam transaksi ini.</p>
    </div>

    <div class="transaksi-table-wrapper">
        <table class="table transaksi-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Produk</th>
                    <th>Variasi</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($order->details as $detail)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>
                                {{ $detail->nama_produk
                                    ?? $detail->produk?->nama_produk
                                    ?? 'Produk tidak tersedia' }}
                            </strong>
                        </td>

                        <td>
                            {{ $detail->variasi_produk
                                ?? $detail->varian?->nama_varian
                                ?? '-' }}
                        </td>

                        <td>
                            Rp{{ number_format($detail->harga ?? 0, 0, ',', '.') }}
                        </td>

                        <td>{{ $detail->jumlah }} item</td>

                        <td>
                            <strong class="order-price">
                                Rp{{ number_format($detail->subtotal ?? 0, 0, ',', '.') }}
                            </strong>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="transaksi-empty">
                                <i class="fa-solid fa-box-open"></i>
                                <h4>Produk Tidak Ditemukan</h4>
                                <p>Detail produk pada pesanan ini tidak tersedia.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- RINCIAN PEMBAYARAN --}}
    <div class="card-heading" style="margin-top: 30px;">
        <h3>Rincian Pembayaran</h3>
        <p>Informasi metode dan total pembayaran.</p>
    </div>

    <div class="transaksi-table-wrapper">
        <table class="table transaksi-table">
            <tbody>
                <tr>
                    <th style="width: 220px;">Metode Pembayaran</th>
                    <td>{{ strtoupper($order->metode_pembayaran ?? '-') }}</td>
                </tr>

                <tr>
                    <th>Status Pembayaran</th>
                    <td>
                        <span class="status-badge status-{{ $pembayaran }}">
                            {{ $statusPembayaran[$pembayaran] ?? $pembayaran }}
                        </span>
                    </td>
                </tr>

                <tr>
                    <th>Metode Pengiriman</th>
                    <td>
                        {{ ucwords(str_replace('_', ' ', $order->metode_pengiriman ?? '-')) }}
                    </td>
                </tr>

                <tr>
                    <th>Subtotal Produk</th>
                    <td>
                        Rp{{ number_format($subtotalProduk, 0, ',', '.') }}
                    </td>
                </tr>

                <tr>
                    <th>Total Pembayaran</th>
                    <td>
                        <strong class="order-price">
                            Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                        </strong>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- BUKTI PEMBAYARAN --}}
    <div class="card-heading" style="margin-top: 30px;">
        <h3>Bukti Pembayaran</h3>
        <p>Bukti pembayaran yang diunggah pelanggan, jika tersedia.</p>
    </div>

    @if($order->bukti_pembayaran)
        <div style="padding: 20px; border: 1px solid #e8dfd2; border-radius: 12px;">
            <img
                src="{{ asset('storage/' . $order->bukti_pembayaran) }}"
                alt="Bukti pembayaran pesanan {{ $order->id }}"
                style="display: block; max-width: 100%; width: 420px; max-height: 500px; object-fit: contain; border-radius: 10px;"
            >
        </div>
    @else
        <div class="transaksi-alert">
            <i class="fa-solid fa-circle-info"></i>
            Belum ada bukti pembayaran yang diunggah.
        </div>
    @endif

    {{-- SIMULASI PEMBAYARAN --}}
    <div class="transaksi-alert" style="margin-top: 25px;">
        <i class="fa-solid fa-circle-info"></i>
        Sistem pembayaran Peken Mojo saat ini menggunakan simulasi.
        Status pembayaran dikonfirmasi melalui sistem user, bukan oleh admin.
    </div>

    {{-- KELOLA STATUS PESANAN --}}
    <div class="card-heading" style="margin-top: 30px;">
        <h3>Kelola Status Pesanan</h3>
        <p>Perbarui perkembangan pesanan pelanggan.</p>
    </div>

    @if($status === 'menunggu_pembayaran')

        <div class="transaksi-alert">
            <i class="fa-solid fa-clock"></i>
            Pesanan masih menunggu pembayaran atau konfirmasi pembayaran dari pelanggan.
        </div>

    @elseif($status === 'diproses')

        <div style="padding: 20px; border: 1px solid #e8dfd2; border-radius: 12px;">

            <p style="margin-bottom: 15px;">
                Status saat ini:
                <strong>Diproses</strong>
            </p>

            <form
                action="{{ route('admin.orders.updateStatus', $order->id) }}"
                method="POST"
                onsubmit="return confirm('Apakah kamu yakin ingin mengubah status pesanan menjadi Dikirim?')"
            >
                @csrf
                @method('PATCH')

                <input type="hidden" name="status" value="dikirim">

                <button type="submit" class="filter-button">
                    <i class="fa-solid fa-truck"></i>
                    Ubah Menjadi Dikirim
                </button>
            </form>

        </div>

    @elseif($status === 'dikirim')

        <div style="padding: 20px; border: 1px solid #e8dfd2; border-radius: 12px;">

            <p style="margin-bottom: 15px;">
                Status saat ini:
                <strong>Dikirim</strong>
            </p>

            <form
                action="{{ route('admin.orders.updateStatus', $order->id) }}"
                method="POST"
                onsubmit="return confirm('Apakah kamu yakin ingin menyelesaikan pesanan ini?')"
            >
                @csrf
                @method('PATCH')

                <input type="hidden" name="status" value="selesai">

                <button type="submit" class="filter-button">
                    <i class="fa-solid fa-check-circle"></i>
                    Ubah Menjadi Selesai
                </button>
            </form>

        </div>

    @elseif($status === 'selesai')

        <div class="transaksi-alert success">
            <i class="fa-solid fa-circle-check"></i>
            Pesanan sudah selesai. Tidak ada perubahan status lanjutan.
        </div>

    @elseif($status === 'dibatalkan')

        <div class="transaksi-alert error">
            <i class="fa-solid fa-ban"></i>
            Pesanan telah dibatalkan dan tidak dapat diperbarui.
        </div>

    @else

        <div class="transaksi-alert">
            <i class="fa-solid fa-circle-info"></i>
            Status pesanan belum dapat diperbarui.
        </div>

    @endif

</div>

@endsection

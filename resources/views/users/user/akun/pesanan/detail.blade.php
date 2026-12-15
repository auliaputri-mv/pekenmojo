
@extends('users.layouts.user')

@section('title', 'Detail Transaksi')

@section('content')
<div class="order-detail-page">

    <div class="order-detail-heading">
        <a href="{{ route('pesanan.index') }}" class="back-order">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Pesanan Saya
        </a>

        <span class="section-label">DETAIL PEMBELIAN</span>
        <h1>Detail Transaksi</h1>
        <p>Informasi lengkap pesanan dan pembayaran Anda.</p>
    </div>

    {{-- TOMBOL MENUJU PEMBAYARAN --}}
    @if(strtolower(trim($order->metode_pembayaran ?? '')) === 'qris')
        <div class="detail-payment-action">
            <a href="{{ route('order.success', $order->id) }}#pembayaran-qris"
               class="detail-payment-button">

                @if($order->status_pembayaran === 'ditolak')
                    <i class="fa-solid fa-rotate-right"></i>
                    Bayar Ulang

                @elseif($order->status_pembayaran === 'menunggu_validasi')
                    <i class="fa-solid fa-clock"></i>
                    Lihat Status Pembayaran

                @elseif($order->status_pembayaran === 'dibayar')
                    <i class="fa-solid fa-circle-check"></i>
                    Lihat Pembayaran

                @else
                    <i class="fa-solid fa-qrcode"></i>
                    Bayar Sekarang
                @endif

            </a>
        </div>
    @endif

    {{-- INFORMASI PRODUK --}}
    <div class="detail-card">
        <h2>Produk yang Dipesan</h2>

        @forelse ($order->details as $detail)
            <div class="detail-product">

                @php
                    $foto = $detail->produk?->fotos?->first();
                @endphp

                @if ($foto)
                    <img
                        src="{{ asset('storage/' . $foto->foto) }}"
                        alt="{{ $detail->nama_produk }}"
                    >
                @else
                    <div class="detail-no-image">
                        <i class="fa-regular fa-image"></i>
                    </div>
                @endif

                <div class="detail-product-info">
                    <h3>{{ $detail->nama_produk }}</h3>

                    <p>
                        Toko:
                        {{ $detail->produk?->umkm?->nama_umkm ?? 'Toko tidak tersedia' }}
                    </p>

                    <p>Variasi: {{ $detail->variasi_produk ?? '-' }}</p>
                    <p>Jumlah: {{ $detail->jumlah }} produk</p>

                    <p>
                        Harga satuan:
                        Rp{{ number_format($detail->harga, 0, ',', '.') }}
                    </p>

                    <strong>
                        Subtotal:
                        Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
        @empty
            <p>Detail produk transaksi belum tersedia.</p>
        @endforelse
    </div>

    {{-- INFORMASI PENERIMA --}}
    <div class="detail-card">
        <h2>Informasi Penerima</h2>

        <div class="detail-information">
            <div>
                <span>Nama Penerima</span>
                <strong>{{ $order->nama_penerima }}</strong>
            </div>

            <div>
                <span>Nomor HP</span>
                <strong>{{ $order->no_hp }}</strong>
            </div>

            <div>
                <span>Alamat Pengiriman</span>
                <strong>{{ $order->alamat }}</strong>
            </div>

            <div>
                <span>Catatan</span>
                <strong>{{ $order->catatan ?: '-' }}</strong>
            </div>
        </div>
    </div>

    {{-- INFORMASI PENGIRIMAN --}}
    <div class="detail-card">
        <h2>Informasi Pengiriman</h2>

        <div class="detail-information">
            <div>
                <span>Metode Pengiriman</span>
                <strong>
                    {{ ucfirst(str_replace('_', ' ', $order->metode_pengiriman)) }}
                </strong>
            </div>
        </div>
    </div>

    {{-- RINCIAN PEMBAYARAN --}}
    <div class="detail-card">
        <h2>Rincian Pembayaran</h2>

        @php
            $subtotalProduk = $order->details->sum('subtotal');
        @endphp

        <div class="payment-detail-row">
            <span>Subtotal Produk</span>
            <strong>
                Rp{{ number_format($subtotalProduk, 0, ',', '.') }}
            </strong>
        </div>

        <div class="payment-detail-row">
            <span>Total Item</span>
            <strong>
                {{ $order->details->sum('jumlah') }} produk
            </strong>
        </div>

        <div class="payment-detail-row">
            <span>Ongkos Kirim</span>
            <strong>
                Rp{{ number_format($order->ongkir, 0, ',', '.') }}
            </strong>
        </div>

        <div class="payment-detail-row">
            <span>Biaya Layanan</span>
            <strong>
                Rp{{ number_format($order->biaya_layanan, 0, ',', '.') }}
            </strong>
        </div>

        <div class="payment-detail-row">
            <span>Metode Pembayaran</span>
            <strong>
                {{ strtoupper($order->metode_pembayaran) }}
            </strong>
        </div>

        <div class="payment-detail-row">
            <span>Status Pembayaran</span>
            <strong>
                @switch($order->status_pembayaran)
                    @case('belum_bayar')
                        Belum Dibayar
                        @break
                    @case('menunggu_validasi')
                        Menunggu Verifikasi
                        @break
                    @case('dibayar')
                        Berhasil Diverifikasi
                        @break
                    @case('ditolak')
                        Ditolak
                        @break
                    @case('tidak_berlaku')
                        Tidak Berlaku
                        @break
                    @default
                        Belum Tersedia
                @endswitch
            </strong>
        </div>

        <div class="payment-total">
            <span>Total Pembayaran</span>
            <strong>
                Rp{{ number_format($order->total_harga, 0, ',', '.') }}
            </strong>
        </div>
    </div>

    {{-- TOMBOL ULASAN --}}
    @if ($order->status === 'selesai')
        <div class="detail-review-action">
            <h3>Bagaimana pengalaman belanja Anda?</h3>
            <p>Berikan rating dan ulasan untuk produk yang sudah diterima.</p>
        </div>
    @endif

</div>
@endsection

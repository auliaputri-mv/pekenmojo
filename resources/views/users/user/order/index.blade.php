
@extends('users.user.produk.layout')

@section('title', 'Pesanan Berhasil')

@section('content')

@php
    $details = $order->details ?? collect();

    $detailsByStore = $details->groupBy(function ($detail) {
        return $detail->produk?->umkm?->id ?? 'tanpa-toko';
    });
@endphp

<div class="order-success-page">

    <div class="success-card">

        <div class="success-icon">
            <i class="fa-solid fa-check"></i>
        </div>

        <span class="success-label">PESANAN BERHASIL</span>

        <h1>Pesanan Berhasil Dibuat!</h1>

        <p class="success-description">
            Terima kasih telah berbelanja di Peken Mojo.
            Pesanan kamu berhasil dibuat dan sedang menunggu
            proses pembayaran atau proses selanjutnya.
        </p>

        <div class="success-order-number">
            <span>Nomor Pesanan</span>
            <strong>#{{ $order->id }}</strong>
        </div>

        <div class="success-divider"></div>

        {{-- RINGKASAN PESANAN --}}
        <div class="success-summary">

            <h3>Ringkasan Pesanan</h3>

            @forelse($details as $detail)

                <div class="success-product">

                    <div>
                        <strong>{{ $detail->nama_produk }}</strong>

                        <span>
                            {{ $detail->variasi_produk ?? 'Varian standar' }}
                            × {{ $detail->jumlah }}
                        </span>
                    </div>

                    <strong>
                        Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                    </strong>

                </div>

            @empty

                <div class="success-product">
                    <div>
                        <strong>
                            {{ $order->produk->nama_produk ?? 'Produk' }}
                        </strong>

                        <span>
                            {{ $order->variasi_produk ?? '-' }}
                            × {{ $order->jumlah }}
                        </span>
                    </div>

                    <strong>
                        Rp{{ number_format(($order->harga ?? 0) * ($order->jumlah ?? 0), 0, ',', '.') }}
                    </strong>
                </div>

            @endforelse

            <div class="success-row">
                <span>Ongkir</span>
                <strong>
                    Rp{{ number_format($order->ongkir ?? 0, 0, ',', '.') }}
                </strong>
            </div>

            <div class="success-row">
                <span>Biaya layanan</span>
                <strong>
                    Rp{{ number_format($order->biaya_layanan ?? 0, 0, ',', '.') }}
                </strong>
            </div>

            <div class="success-total">
                <span>Total Pembayaran</span>
                <strong>
                    Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                </strong>
            </div>

        </div>

        {{-- INFORMASI PESANAN --}}
        <div class="success-payment">

            <div>
                <span>Metode Pengiriman</span>
                <strong>
                    {{ ucwords(str_replace('_', ' ', $order->metode_pengiriman)) }}
                </strong>
            </div>

            <div>
                <span>Metode Pembayaran</span>
                <strong>
                    {{ strtoupper($order->metode_pembayaran) }}
                </strong>
            </div>

            <div>
                <span>Status Pesanan</span>
                <strong>
                    {{ ucwords(str_replace('_', ' ', $order->status)) }}
                </strong>
            </div>

            <div>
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
                            Berhasil Dibayar
                            @break

                        @case('gagal')
                            Pembayaran Gagal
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

        </div>

        
{{-- INFORMASI PEMBAYARAN --}}
<div class="success-payment-form" id="pembayaran-qris">

    <h3>Informasi Pembayaran</h3>

    {{-- PEMBAYARAN QRIS SIMULASI --}}
    @if($order->metode_pembayaran === 'qris')

        @php
            $qrDemo = [
                '111111100101011111111',
                '100000100111010000001',
                '101110100101010111001',
                '101110100010010111001',
                '101110101101010111001',
                '100000100011010000001',
                '111111101010111111111',
                '000000001101000000000',
                '110101110010111010101',
                '011010011101001101010',
                '101101101011100101101',
                '001011010100111010010',
                '111000101110010110101',
                '000000001011101001010',
                '111111101101011100101',
                '100000101010110011010',
                '101110101111001101101',
                '101110100010110010010',
                '101110101101011101101',
                '100000100110100010010',
                '111111101011011101111',
            ];
        @endphp

        <div class="payment-method-content">

            <div class="text-center mb-4">
                <h4>
                    <i class="fa-solid fa-qrcode"></i>
                    Pembayaran QRIS (Simulasi)
                </h4>
            </div>

            {{-- QR DEMO --}}
            <div class="text-center my-4">

                <div style="
                    display:inline-block;
                    background:#fff;
                    padding:15px;
                    border:1px solid #e5d9ca;
                    border-radius:14px;
                ">

                    <svg
                        viewBox="0 0 210 210"
                        width="230"
                        height="230"
                        xmlns="http://www.w3.org/2000/svg"
                        role="img"
                        aria-label="QR dekoratif simulasi, bukan kode pembayaran"
                    >
                        <rect width="210" height="210" fill="white"/>

                        @foreach($qrDemo as $r => $row)
                            @for($c = 0; $c < strlen($row); $c++)
                                @if($row[$c] === '1')
                                    <rect
                                        x="{{ $c * 10 }}"
                                        y="{{ $r * 10 }}"
                                        width="10"
                                        height="10"
                                        fill="#303626"
                                    />
                                @endif
                            @endfor
                        @endforeach
                    </svg>
                </div>

                <p class="text-danger fw-bold small mt-2">
                    BUKAN UNTUK PEMBAYARAN ASLI
                </p>
                @if($order->status_pembayaran !== 'dibayar')
    <form action="{{ route('order.konfirmasiPembayaran', $order->id) }}" method="POST">
        @csrf

        <button type="submit" class="btn-konfirmasi-pembayaran">
            Saya Sudah Membayar
        </button>
    </form>
@else
    <div class="payment-success">
        Pembayaran simulasi berhasil dikonfirmasi!
    </div>
@endif

            </div>

            {{-- DETAIL PEMBAYARAN --}}
            <div class="payment-bank-info">

                <span>Nama Merchant</span>
                <strong>Peken Mojo</strong>

                <span>Nomor Pesanan</span>
                <strong>#{{ $order->id }}</strong>

                <span>Total Pembayaran</span>
                <strong>
                    Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                </strong>

            </div>

            <div class="success-divider"></div>

            {{-- STATUS PEMBAYARAN --}}
            @if($order->status_pembayaran === 'dibayar')

                <div class="payment-status-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <strong>Pembayaran Berhasil!</strong>
                    <p>
                        Pembayaran telah dikonfirmasi oleh admin.
                    </p>
                </div>

            @elseif($order->status_pembayaran === 'gagal')

                <div class="payment-status-rejected">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <strong>Pembayaran Gagal</strong>
                    <p>
                        Simulasi pembayaran tidak berhasil.
                    </p>
                </div>

            @else

                <div class="payment-status-pending">
                    <i class="fa-solid fa-clock"></i>
                    <strong>Menunggu Pembayaran</strong>
                </div>

            @endif

        </div>

    {{-- PEMBAYARAN COD --}}
    @elseif($order->metode_pembayaran === 'cod')

        <div class="payment-method-content">

            <h4>Bayar Tunai Saat Pengambilan</h4>

            <p>
                Kamu memilih pembayaran tunai saat mengambil
                pesanan secara langsung di toko.
            </p>

            @foreach($detailsByStore as $storeDetails)

                @php
                    $toko = $storeDetails->first()->produk?->umkm;
                @endphp

                <div class="payment-bank-info">

                    <span>Nama Toko</span>

                    <strong>
                        {{ $toko->nama_umkm ?? 'Toko tidak tersedia' }}
                    </strong>

                    @if($toko && $toko->lokasi)
                        <span>Alamat Toko</span>
                        <strong>{{ $toko->lokasi }}</strong>
                    @endif

                </div>

            @endforeach

            <div class="payment-total">
                <span>Total pembayaran saat pengambilan</span>

                <strong>
                    Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                </strong>
            </div>

        </div>

    @else

        <p class="text-muted">
            Metode pembayaran belum dikenali.
            Silakan hubungi admin.
        </p>

    @endif

</div>

        {{-- TOMBOL --}}
        <div class="success-actions">

            <a href="{{ route('pesanan.index') }}" class="success-btn primary">
                Lihat Pesanan Saya
                <i class="fa-solid fa-arrow-right"></i>
            </a>

            <a href="{{ route('home') }}" class="success-btn secondary">
                Kembali ke Beranda
            </a>

        </div>

    </div>

</div>

@endsection

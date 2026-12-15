@extends('users.layouts.user')

@section('title', 'Pesanan Saya')

@section('content')

<div class="account-page">

    <div class="orders-page">

        <div class="orders-heading">
            <span class="section-label">AKTIVITAS BELANJA</span>
            <h1>Pesanan Saya</h1>
            <p>Pantau dan lihat seluruh pesananmu di Peken Mojo.</p>
        </div>

        {{-- FILTER STATUS --}}
        <div class="order-filter">

            @php
                $filters = [
                    'semua' => 'Semua',
                    'menunggu_pembayaran' => 'Menunggu Pembayaran',
                    'diproses' => 'Diproses',
                    'dikirim' => 'Dikirim',
                    'selesai' => 'Selesai',
                ];
            @endphp

            @foreach ($filters as $key => $label)
                <a
                    href="{{ route('pesanan.index', ['status' => $key]) }}"
                    class="order-filter-link {{ $status === $key ? 'active' : '' }}"
                >
                    {{ $label }}
                </a>
            @endforeach

        </div>

        {{-- DAFTAR PESANAN --}}
        <div class="order-list">

            @forelse ($orders as $order)

                <div class="order-card">

                    <div class="order-card-header">

                        <div>
                            <span class="order-number">
                                Pesanan #{{ $order->id }}
                            </span>

                            <small>
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </small>
                        </div>

                        @php
                            $statusLabels = [
                                'menunggu_pembayaran' => 'Menunggu Pembayaran',
                                'diproses' => 'Sedang Diproses',
                                'dikirim' => 'Sedang Dikirim',
                                'selesai' => 'Selesai',
                                'dibatalkan' => 'Dibatalkan',
                            ];
                        @endphp

                        <span class="order-status status-{{ $order->status }}">
                            {{ $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>

                    </div>

                    <div class="order-product">

                        <div class="order-product-image">
                            @if ($order->produk && $order->produk->fotos->isNotEmpty())
                                <img
                                    src="{{ asset('storage/' . $order->produk->fotos->first()->foto) }}"
                                    alt="{{ $order->produk->nama_produk }}"
                                >
                            @else
                                <div class="order-image-placeholder">
                                    <i class="fa-solid fa-image"></i>
                                </div>
                            @endif
                        </div>

                        <div class="order-product-info">

                            @if($order->details && $order->details->isNotEmpty())
    @foreach($order->details as $detail)
        <div class="order-product">
            <strong>{{ $detail->nama_produk }}</strong>

            <p>
                Varian: {{ $detail->variasi_produk ?? 'Varian standar' }}
            </p>

            <p>Jumlah: {{ $detail->jumlah }}</p>

            <strong>
                Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
            </strong>
        </div>
    @endforeach
@else
    <p>Detail produk tidak tersedia.</p>
@endif

                            <p>
                                Varian:
                                {{ $order->variasi_produk ?? '-' }}
                            </p>

                            <p>
                                Jumlah: {{ $order->jumlah }} produk
                            </p>

                            <strong>
                                Rp{{ number_format($order->harga, 0, ',', '.') }}
                            </strong>

                        </div>

                    </div>

                    <div class="order-card-footer">

                        <div class="order-total">
                            <span>Total Pembayaran</span>
                            <strong>
                                Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                            </strong>
                        </div>

                       <a href="{{ route('pesanan.detail', $order->id) }}">
    Lihat Detail Transaksi
    <i class="fa-solid fa-arrow-right"></i>
</a>

                    </div>

                </div>

            @empty

                <div class="order-empty">
                    <i class="fa-solid fa-box-open"></i>
                    <h3>Belum Ada Pesanan</h3>
                    <p>
                        Pesananmu akan muncul di halaman ini setelah kamu
                        melakukan checkout.
                    </p>

                    <a href="{{ route('produk.index') }}">
                        Mulai Belanja
                    </a>
                </div>

            @endforelse

        </div>

        <div class="order-pagination">
            {{ $orders->links() }}
        </div>

    </div>

</div>

@endsection
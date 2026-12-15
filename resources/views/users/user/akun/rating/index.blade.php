
@extends('users.layouts.user')

@section('title', 'Rating & Ulasan')

@push('styles')
    @vite('resources/css/rating.css')
@endpush

@section('content')
<div class="rating-page">

    <div class="rating-header">
        <a href="{{ route('akun.index') }}" class="rating-back">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Akun
        </a>

        <span class="rating-label">AKTIVITAS SAYA</span>
        <h1>Rating & Ulasan</h1>
        <p>Lihat dan kelola ulasan produk yang pernah kamu berikan.</p>
    </div>

    {{-- Statistik --}}
    <div class="rating-stats">
        <div class="rating-stat-card">
            <span>Total Ulasan</span>
            <h2>{{ $totalUlasan ?? 0 }}</h2>
        </div>

        <div class="rating-stat-card">
            <span>Rata-rata Rating</span>
            <h2>
                {{ number_format($rataRating ?? 0, 1) }}
                <i class="fa-solid fa-star"></i>
            </h2>
        </div>
    </div>

    {{-- Form ulasan untuk pesanan selesai --}}
    @if(isset($belumDiulas) && $belumDiulas->isNotEmpty())
        <section class="rating-section">
            <h2>Menunggu Ulasan</h2>
            <p>Berikan penilaian untuk pesanan yang sudah selesai.</p>

            @foreach($belumDiulas as $order)
                <div class="rating-pending-card">
                    <div class="rating-order-info">
                        <strong>Pesanan #{{ $order->id }}</strong>
                        <span>{{ $order->created_at->format('d M Y') }}</span>
                    </div>

                    <form action="{{ route('akun.rating.store', $order->id) }}" method="POST">
                        @csrf

                        <label>Pilih Produk</label>
                        <select name="produk_id" required>
                            <option value="">Pilih produk</option>
                            @foreach($order->details as $detail)
                                @if($detail->produk)
                                    <option value="{{ $detail->produk_id }}">
                                        {{ $detail->nama_produk }}
                                    </option>
                                @endif
                            @endforeach
                        </select>

                        <label>Rating</label>
                        <select name="rating" required>
                            <option value="">Pilih rating</option>
                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}">
                                    {{ $i }} Bintang
                                </option>
                            @endfor
                        </select>

                        <label>Ulasan</label>
                        <textarea name="komentar" rows="3"
                            placeholder="Ceritakan pengalamanmu dengan produk ini..."></textarea>

                        <button type="submit" class="rating-submit">
                            Kirim Ulasan
                        </button>
                    </form>
                </div>
            @endforeach
        </section>
    @endif

    {{-- Riwayat ulasan --}}
    <section class="rating-section">
        <h2>Ulasan Saya</h2>

        @forelse($ulasans as $ulasan)
            <div class="rating-review-card">

                <div class="rating-product">
                    @if($ulasan->produk && $ulasan->produk->fotos->isNotEmpty())
                        <img
                            src="{{ asset('storage/' . $ulasan->produk->fotos->first()->foto) }}"
                            alt="{{ $ulasan->produk->nama_produk }}">
                    @else
                        <div class="rating-no-image">
                            <i class="fa-solid fa-image"></i>
                        </div>
                    @endif

                    <div>
                        <h3>
                            {{ $ulasan->produk->nama_produk ?? 'Produk tidak tersedia' }}
                        </h3>
                        <span>Pesanan #{{ $ulasan->order_id }}</span>
                    </div>
                </div>

                <div class="rating-stars">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fa-solid fa-star {{ $i <= $ulasan->rating ? 'active' : '' }}"></i>
                    @endfor
                </div>

                <p class="rating-comment">
                    {{ $ulasan->komentar ?: 'Tidak ada komentar.' }}
                </p>

                <span class="rating-date">
                    {{ $ulasan->created_at->format('d M Y') }}
                </span>

                <form action="{{ route('akun.rating.destroy', $ulasan->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="rating-delete">
                        <i class="fa-solid fa-trash"></i>
                        Hapus Ulasan
                    </button>
                </form>
            </div>
        @empty
            <div class="rating-empty">
                <i class="fa-regular fa-comment-dots"></i>
                <h3>Belum Ada Ulasan</h3>
                <p>Ulasan produk yang kamu berikan akan muncul di sini.</p>
            </div>
        @endforelse

        @if(method_exists($ulasans, 'links'))
            <div class="rating-pagination">
                {{ $ulasans->links() }}
            </div>
        @endif
    </section>

</div>
@endsection


@php
    $product = $produk ?? null;
    $cartMode = isset($items) && $items->isNotEmpty();

    // Data akun pengguna yang sedang login
    $user = auth()->user();

    $shippingOptions = $shippingOptions ?? [
        ['code' => 'jne-reg', 'name' => 'JNE Reguler', 'eta' => 'Tiba 2–3 hari', 'cost' => 12000, 'tag' => 'Termurah', 'pickup' => false],
        ['code' => 'instant', 'name' => 'Kurir Instan', 'eta' => 'Tiba hari ini', 'cost' => 28000, 'tag' => 'Tercepat', 'pickup' => false],
        ['code' => 'pickup', 'name' => 'Ambil di Peken', 'eta' => 'Ambil langsung di lokasi Toko', 'cost' => 0, 'tag' => null, 'pickup' => true],
    ];

    $paymentMethods = $paymentMethods ?? [
        ['code' => 'qris', 'name' => 'QRIS', 'desc' => 'GoPay, OVO, Dana', 'cod' => false],
        
        ['code' => 'cod', 'name' => 'Bayar di tempat', 'desc' => 'Hanya Ambil di Peken', 'cod' => true],
    ];

    $serviceFee = $serviceFee ?? 1000;
    $discount = $discount ?? 0;

    $selectedVariants = $selectedVariants ?? collect();

    // Memulihkan pilihan jika validasi checkout gagal
    if ($product && old('varian_id')) {
        $selectedVariants = collect(old('varian_id'))
            ->map(function ($id, $index) use ($product) {
                $varian = $product->varian->firstWhere('id', (int) $id);
                $jumlah = (int) (old('jumlah')[$index] ?? 1);

                if (!$varian || $jumlah < 1) {
                    return null;
                }

                return [
                    'varian' => $varian,
                    'jumlah' => $jumlah,
                    'subtotal' => $varian->harga * $jumlah,
                ];
            })
            ->filter()
            ->values();
    }

    $productPrice = $selectedVariants->sum('subtotal');

    $oldQty = max(1, (int) old('quantity', 1));
    $oldShip = old('shipping_code', $shippingOptions[0]['code']);
    $oldPay = old('payment_code', $paymentMethods[0]['code']);

    $fmt = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    $cartSubtotal = $cartMode
        ? $items->sum(fn ($item) => $item->varian->harga * $item->jumlah)
        : 0;

    $cartTotalQty = $cartMode
        ? $items->sum('jumlah')
        : 0;

    $initialSubtotal = $cartMode
        ? $cartSubtotal
        : $productPrice;

    $initialTotal = $initialSubtotal + $serviceFee - $discount;
@endphp


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Selesaikan pesanan · Peken Mojo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Instrument+Sans:wght@400;500;600&family=DM+Mono:wght@400;500&display=swap">

    @vite([
        'resources/css/order.css',
        'resources/js/order.js'
    ])
</head>

<body>
<div class="page">

    {{-- HEADER --}}
    <header class="topbar">

        @if ($cartMode)
            <a class="topbar__link" href="{{ route('keranjang.index') }}">
                ← Kembali ke keranjang
            </a>
        @else
            <a class="topbar__link" href="{{ route('produk.detail', $product->slug) }}">
                ← Kembali ke produk
            </a>
        @endif

        <a class="brand" href="{{ url('/') }}">
            <img src="{{ asset('images/TEKS LOGO.png') }}" alt="Peken Mojo">
        </a>

        <a class="topbar__link" href="{{ url('/bantuan') }}">
            Bantuan
        </a>

    </header>


    {{-- FORM CHECKOUT --}}
    <form
        id="order-form"
        class="layout"
        method="POST"
        action="{{ $cartMode
            ? route('keranjang.checkout.store')
            : route('order.store', $product->slug) }}"
        data-product-name="{{ $cartMode ? 'Beberapa produk' : $product->nama_produk }}"
        data-product-price="{{ $initialSubtotal }}"
        data-service-fee="{{ $serviceFee }}"
        data-discount="{{ $discount }}"
    >

        @csrf

        {{-- ID ITEM KERANJANG --}}
        @if ($cartMode)

            @foreach ($items as $item)
                <input type="hidden" name="items[]" value="{{ $item->id }}">
            @endforeach

        @else

            <input type="hidden" name="product_id" value="{{ $product->id }}">

        @endif


        {{-- KOLOM KIRI --}}
        <div class="desk">

            <div class="intro">
                <p class="eyebrow">Pesanan baru</p>
                <h1 class="title">Selesaikan<br>pesananmu.</h1>
            </div>


            {{-- ERROR --}}
            @if ($errors->any())
                <div class="alert" role="alert" tabindex="-1" id="form-alert">
                    Ada isian yang perlu dicek ulang. Kami sudah menandainya di bawah.
                </div>
            @endif


            {{-- 01 PILIHAN PRODUK --}}
            <section class="step" aria-labelledby="h-pilihan">

                <div class="step__no" aria-hidden="true">01</div>

                <div class="step__body">

                    <h2 id="h-pilihan" class="step__title">
                        Pilihanmu
                    </h2>

                    @if ($cartMode)

                        {{-- CHECKOUT KERANJANG --}}
                        @foreach ($items as $item)

                            <div class="product-choice">

                                <b>{{ $item->produk->nama_produk }}</b>

                                <p class="mono">
                                    {{ $item->varian->nama_varian }}
                                </p>

                                <p class="mono">
                                    {{ $fmt($item->varian->harga) }}
                                    × {{ $item->jumlah }}
                                </p>

                                <p class="mono">
                                    Subtotal:
                                    {{ $fmt($item->varian->harga * $item->jumlah) }}
                                </p>

                            </div>

                        @endforeach

                        <input type="hidden" id="product-price" value="{{ $cartSubtotal }}">
                        <input type="hidden" id="quantity" value="1">

                    
@else

    {{-- CHECKOUT LANGSUNG MULTI VARIAN --}}
    <div class="product-choice">

        <b>{{ $product->nama_produk }}</b>

        @forelse ($selectedVariants as $selected)

            <div class="selected-variant-item">

                <p class="mono">
                    {{ $selected['varian']->nama_varian }}
                </p>

                <p class="mono">
                    {{ $fmt($selected['varian']->harga) }}
                    × {{ $selected['jumlah'] }}
                </p>

                <p class="mono">
                    Subtotal:
                    {{ $fmt($selected['subtotal']) }}
                </p>

            </div>

            {{-- Data yang dikirim ketika membuat pesanan --}}
            <input
                type="hidden"
                name="varian_id[]"
                value="{{ $selected['varian']->id }}"
            >

            <input
                type="hidden"
                name="jumlah[]"
                value="{{ $selected['jumlah'] }}"
            >

        @empty

            <p>Belum ada varian yang dipilih.</p>

        @endforelse

    </div>

    <input
        type="hidden"
        id="product-price"
        value="{{ $productPrice }}"
    >

    <input
        type="hidden"
        id="quantity"
        value="1"
    >

@endif


                </div>

            </section>


            
{{-- 02 DATA PENERIMA --}}
<section class="step" aria-labelledby="h-penerima">

    <div class="step__no" aria-hidden="true">02</div>

    <div class="step__body">

        <h2 id="h-penerima" class="step__title">
            Untuk siapa?
        </h2>

        <div class="grid-2">

            {{-- NAMA PENERIMA --}}
            <div class="field">

                <label for="recipient_name">
                    Nama penerima <span class="req">•</span>
                </label>

                <input
                    id="recipient_name"
                    name="recipient_name"
                    type="text"
                    autocomplete="name"
                    value="{{ old('recipient_name', $user->name ?? '') }}"
                    required
                    data-label="Nama penerima"
                >

                @error('recipient_name')
                    <p class="field__error">{{ $message }}</p>
                @enderror

            </div>

            {{-- NOMOR WHATSAPP --}}
            <div class="field">

                <label for="phone">
                    WhatsApp <span class="req">•</span>
                </label>

                <input
                    id="phone"
                    name="phone_display"
                    type="tel"
                    autocomplete="tel"
                    value="{{ old('phone_display', $user->no_hp ?? '') }}"
                    placeholder="Masukkan nomor telepon"
                    required
                    data-label="Nomor WhatsApp"
                >

                <input
                    type="hidden"
                    name="phone"
                    id="phone-e164"
                    value="{{ old('phone', $user->no_hp ?? '') }}"
                >

                @error('phone')
                    <p class="field__error">{{ $message }}</p>
                @enderror

            </div>

        </div>

        {{-- ALAMAT --}}
        <div class="field">

            <label for="address">
                Alamat lengkap <span class="req">•</span>
            </label>

            <textarea
                id="address"
                name="address"
                rows="3"
                autocomplete="street-address"
                required
                data-label="Alamat lengkap"
            >{{ old('address', $user->alamat ?? '') }}</textarea>

            @error('address')
                <p class="field__error">{{ $message }}</p>
            @enderror

        </div>

        {{-- CATATAN --}}
        <div class="field">

            <label for="note">
                Catatan untuk penjual
                <span class="muted">(opsional)</span>
            </label>

            <input
                id="note"
                name="note"
                type="text"
                maxlength="200"
                value="{{ old('note') }}"
            >

        </div>

        {{-- HADIAH --}}
        <label class="check">

            <input
                type="checkbox"
                name="is_gift"
                value="1"
                @checked(old('is_gift'))
            >

            <span>
                Kirim sebagai hadiah (harga disembunyikan di paket)
            </span>

        </label>

    </div>

</section>


            {{-- 03 PENGIRIMAN --}}
<section class="step" aria-labelledby="h-kirim">

    <div class="step__no" aria-hidden="true">03</div>

    <div class="step__body">

        <h2 id="h-kirim" class="step__title">
            Dikirim bagaimana?
        </h2>

        <fieldset class="cards">
            <legend class="sr-only">Pilih pengiriman</legend>

            @foreach ($shippingOptions as $s)

                <label class="card-opt">

                    <input
                        type="radio"
                        name="shipping_code"
                        value="{{ $s['code'] }}"
                        data-name="{{ $s['name'] }}"
                        data-cost="{{ $s['cost'] }}"
                        data-pickup="{{ $s['pickup'] ? '1' : '0' }}"
                        @checked($oldShip === $s['code'])
                    >

                    <span class="card-opt__face">

                        <span>
                            <b>{{ $s['name'] }}</b>

                            @if ($s['tag'])
                                <span class="tag mono">
                                    {{ strtoupper($s['tag']) }}
                                </span>
                            @endif

                            <span class="card-opt__sub">
                                {{ $s['eta'] }}
                            </span>
                        </span>

                        <span class="mono">
                            {{ $s['cost'] > 0 ? $fmt($s['cost']) : 'Gratis' }}
                        </span>

                    </span>

                </label>

            @endforeach
        </fieldset>

        @error('shipping_code')
            <p class="field__error">{{ $message }}</p>
        @enderror

    </div>

</section>


            {{-- METODE PEMBAYARAN --}}
<div class="checkout-section">
    <h3>Metode Pembayaran</h3>

    <div class="payment-options">
        @foreach ($paymentMethods as $p)
            <label class="card-opt {{ $p['cod'] && $oldShip !== 'pickup' ? 'is-disabled' : '' }}">

                <input
                    type="radio"
                    name="payment_code"
                    value="{{ $p['code'] }}"
                    data-cod="{{ $p['cod'] ? '1' : '0' }}"
                    @checked($oldPay === $p['code'])
                    {{ $p['cod'] && $oldShip !== 'pickup' ? 'disabled' : '' }}
                >

                <span class="card-opt__face">
                    <strong>{{ $p['name'] }}</strong>
                    <small>{{ $p['desc'] ?? '' }}</small>
                </span>

            </label>
        @endforeach
    </div>
</div>
</div>


        {{-- KOLOM KANAN: NOTA --}}
        <aside class="nota-wrap" aria-label="Ringkasan pesanan">

            <div class="nota">

                <div class="stamp mono" aria-hidden="true">
                    PRODUK<br>
                    LOKAL<br>
                    · MOJO ·
                </div>

                <p class="nota__head mono">
                    NOTA PESANAN
                </p>


                {{-- INFORMASI PRODUK --}}
<div class="nota__product">

    @if ($cartMode)

        <div>
            @foreach ($items as $item)

                @php
                    $foto = $item->produk->fotos->first();
                @endphp

                <div class="product-choice">

                    <img
                        class="nota__img"
                        src="{{ $foto
                            ? asset('storage/' . $foto->foto)
                            : asset('images/produk/default.jpg') }}"
                        alt="{{ $item->produk->nama_produk }}"
                    >

                    <div>
                        <p class="nota__name">
                            {{ $item->produk->nama_produk }}
                        </p>

                        <p class="nota__maker">
                            {{ $item->produk->umkm->nama_umkm ?? 'Toko' }}
                        </p>
                    </div>

                </div>

            @endforeach
        </div>

    @else

        @php
            $foto = $product->fotos->first();
        @endphp

        <img
            class="nota__img"
            src="{{ $foto
                ? asset('storage/' . $foto->foto)
                : asset('images/produk/default.jpg') }}"
            alt="{{ $product->nama_produk }}"
        >

        <div>
            <p class="nota__name">
                {{ $product->nama_produk }}
            </p>

            <p class="nota__maker">
                {{ $product->umkm->nama_umkm ?? 'Toko' }}
            </p>
        </div>

    @endif

</div>


{{-- DETAIL VARIAN --}}
@if (!$cartMode && $selectedVariants->isNotEmpty())

    <hr class="perf">

    <div class="nota__variant-section">

        @foreach ($selectedVariants as $selected)

            <div class="nota__variant-item">

                <p class="nota__variant-name">
                    Varian: {{ $selected['varian']->nama_varian }}
                </p>

                <p class="nota__variant-price">
                    {{ $fmt($selected['varian']->harga) }}
                    × {{ $selected['jumlah'] }}
                </p>

            </div>

        @endforeach

    </div>

    <hr class="perf">

@else

    <hr class="perf">

@endif


                <hr class="perf">


                {{-- RINCIAN HARGA --}}
                <dl class="rows mono">

                    <div class="row" data-row="item">

                        <dt id="nota-item-label">

                           @if ($cartMode)
                                {{ $items->count() }} produk ({{ $cartTotalQty }} barang)
                            @else
                                {{ $selectedVariants->count() }} varian
                                ({{ $selectedVariants->sum('jumlah') }} barang)
                            @endif

                        </dt>

                        <dd id="nota-item-total">
                            {{ $fmt($initialSubtotal) }}
                        </dd>

                    </div>


                    <div class="row" data-row="ship">

                        <dt id="nota-ship-label">
                            Ongkir
                        </dt>

                        <dd id="nota-ship-cost">
                            Rp 0
                        </dd>

                    </div>


                    <div class="row" data-row="fee">

                        <dt>Biaya layanan</dt>

                        <dd id="nota-fee">
                            {{ $fmt($serviceFee) }}
                        </dd>

                    </div>


                    <div
                        class="row row--discount"
                        id="row-discount"
                        data-row="discount"
                        hidden
                    >

                        <dt>Diskon</dt>

                        <dd id="nota-discount">
                            – {{ $fmt(0) }}
                        </dd>

                    </div>

                </dl>


                <hr class="perf">


                {{-- TOTAL --}}
                <div class="total">

                    <span class="total__label mono">
                        TOTAL
                    </span>

                    <output class="total__value" id="nota-total" for="quantity">
                        {{ $fmt($initialTotal) }}
                    </output>

                </div>


                {{-- TOMBOL PESAN --}}
                <button
                    type="submit"
                    class="btn-primary js-submit"
@if (!$cartMode && $selectedVariants->isEmpty()) disabled @endif                >

                    <span class="js-submit-label">
                        Buat Pesanan ·
                        <span class="js-submit-total">
                            {{ $fmt($initialTotal) }}
                        </span>
                    </span>

                </button>


                <p class="legal">

                    Dengan membuat pesanan, kamu menyetujui

                    <a href="{{ url('/syarat') }}">
                        syarat Peken Mojo
                    </a>.

                    Uang aman sampai barang tiba.

                </p>

            </div>

        </aside>


        {{-- MOBILE BAR --}}
        <div class="mbar">

            <div>

                <span class="mbar__label mono">
                    TOTAL
                </span>

                <strong class="mbar__total" id="mbar-total">
                    {{ $fmt($initialTotal) }}
                </strong>

            </div>

            <button
                type="submit"
                class="btn-primary js-submit"
@if (!$cartMode && $selectedVariants->isEmpty()) disabled @endif            >
                Buat Pesanan
            </button>

        </div>

    </form>

</div>
</body>
</html>

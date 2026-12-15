
@extends('users.user.produk.layout')

@section('title', 'Keranjang Saya')

@section('content')

<div class="cart-page">

    <div class="cart-heading">
        <span class="section-label">PEKEN MOJO</span>
        <h1>Keranjang Saya</h1>
        <p>Periksa produk pilihanmu sebelum melanjutkan pembelian.</p>
    </div>

    @if(session('success'))
        <div class="cart-alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="cart-alert error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="cart-alert error">
            {{ $errors->first() }}
        </div>
    @endif

    @if($keranjang->items->isNotEmpty())

        <div class="cart-layout">

            {{-- DAFTAR PRODUK --}}
            <div class="cart-products">

                <div class="cart-select-all">
                    <label>
                        <input type="checkbox" id="selectAll">
                        Pilih Semua Produk
                    </label>

                    <span>{{ $keranjang->items->count() }} Produk</span>
                </div>

                @foreach($keranjang->items as $item)

                    @php
                        $foto = $item->produk->fotos->first();
                        $harga = $item->varian->harga;
                        $stok = $item->varian->stok;
                        $subtotalItem = $harga * $item->jumlah;
                    @endphp

                    <div class="cart-item">

                        <div class="cart-checkbox">
                            <input
                                type="checkbox"
                                class="item-checkbox"
                                value="{{ $item->id }}"
                                data-price="{{ $harga }}"
                                data-quantity="{{ $item->jumlah }}"
                                @if($stok < 1) disabled @endif
                            >
                        </div>

                        <div class="cart-product-image">
                            @if($foto)
                                <img
                                    src="{{ asset('storage/' . $foto->foto) }}"
                                    alt="{{ $item->produk->nama_produk }}"
                                >
                            @else
                                <div class="cart-no-image">
                                    <i class="fa-regular fa-image"></i>
                                </div>
                            @endif
                        </div>

                        <div class="cart-product-info">

                            <h3>{{ $item->produk->nama_produk }}</h3>

                            <p class="cart-store">
                                {{ $item->produk->umkm->nama_umkm ?? 'Toko Peken Mojo' }}
                            </p>

                            <p class="cart-variant">
                                Varian: {{ $item->varian->nama_varian }}
                            </p>

                            <p class="cart-stock">
                                Stok tersedia: {{ $stok }}
                            </p>

                            <div class="cart-product-bottom">

                                <strong class="cart-price">
                                    Rp{{ number_format($harga, 0, ',', '.') }}
                                </strong>

                                <div class="cart-actions">

                                    <form
                                        action="{{ route('keranjang.update', $item->id) }}"
                                        method="POST"
                                        class="cart-quantity-form"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="button"
                                            class="quantity-btn"
                                            onclick="changeQuantity(this, -1)"
                                        >−</button>

                                        <input
                                            type="number"
                                            name="jumlah"
                                            value="{{ $item->jumlah }}"
                                            min="1"
                                            max="{{ $stok }}"
                                            required
                                            onchange="this.form.submit()"
                                        >

                                        <button
                                            type="button"
                                            class="quantity-btn"
                                            onclick="changeQuantity(this, 1)"
                                        >+</button>
                                    </form>

                                    <form
                                        action="{{ route('keranjang.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus produk ini dari keranjang?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="cart-delete">
                                            <i class="fa-regular fa-trash-can"></i>
                                            Hapus
                                        </button>
                                    </form>

                                </div>

                            </div>

                            <div class="cart-item-subtotal">
                                Subtotal:
                                <strong>
                                    Rp{{ number_format($subtotalItem, 0, ',', '.') }}
                                </strong>
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            {{-- RINGKASAN BELANJA --}}
            <aside class="cart-summary">

                <h2>Ringkasan Belanja</h2>

                <div class="summary-row">
                    <span>Produk dipilih</span>
                    <strong id="selectedCount">0 Produk</strong>
                </div>

                <div class="summary-row">
                    <span>Total produk</span>
                    <strong id="quantityCount">0</strong>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-total">
                    <span>Subtotal</span>
                    <strong id="selectedSubtotal">Rp0</strong>
                </div>
                <form action="{{ route('keranjang.checkout') }}" method="GET" id="cartCheckoutForm">

    {{-- Checkbox setiap produk --}}
    @foreach ($keranjang->items as $item)
        <input
            type="checkbox"
            name="items[]"
            value="{{ $item->id }}"
            class="cart-checkbox"
        >
    @endforeach

    <button
        type="submit"
        class="cart-checkout-btn"
        id="checkoutButton"
        disabled
    >
        Lanjut ke Checkout
        <i class="fa-solid fa-arrow-right"></i>
    </button>

</form>

                <p class="cart-summary-note">
                    Pilih produk yang ingin kamu beli terlebih dahulu.
                </p>

            </aside>

        </div>

    @else

        <div class="cart-empty">

            <div class="cart-empty-icon">
                <i class="fa-solid fa-basket-shopping"></i>
            </div>

            <h2>Keranjang Masih Kosong</h2>

            <p>
                Yuk, temukan produk lokal Mojokerto favoritmu!
            </p>

            <a href="{{ route('produk.index') }}">
                Mulai Belanja
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    @endif

</div>

{{-- JAVASCRIPT KERANJANG --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkboxes = document.querySelectorAll('.item-checkbox');
    const selectAll = document.getElementById('selectAll');

    const selectedCount = document.getElementById('selectedCount');
    const quantityCount = document.getElementById('quantityCount');
    const selectedSubtotal = document.getElementById('selectedSubtotal');
    const checkoutButton = document.getElementById('checkoutButton');

    if (!selectAll) return;

    function formatRupiah(number) {
        return 'Rp' + new Intl.NumberFormat('id-ID').format(number);
    }

    function updateSummary() {

        let totalHarga = 0;
        let totalJumlah = 0;
        let jumlahDipilih = 0;

        checkboxes.forEach(function (checkbox) {

            if (checkbox.checked) {

                const price = Number(checkbox.dataset.price);
                const quantity = Number(checkbox.dataset.quantity);

                totalHarga += price * quantity;
                totalJumlah += quantity;
                jumlahDipilih++;
            }
        });

        selectedCount.textContent = jumlahDipilih + ' Produk';
        quantityCount.textContent = totalJumlah;
        selectedSubtotal.textContent = formatRupiah(totalHarga);

        const enabledCheckboxes = [...checkboxes].filter(
            checkbox => !checkbox.disabled
        );

        selectAll.checked =
            enabledCheckboxes.length > 0 &&
            enabledCheckboxes.every(checkbox => checkbox.checked);

        selectAll.indeterminate =
            enabledCheckboxes.some(checkbox => checkbox.checked) &&
            !selectAll.checked;

        checkoutButton.disabled = jumlahDipilih === 0;
    }

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateSummary);
    });

    selectAll.addEventListener('change', function () {

        checkboxes.forEach(function (checkbox) {

            if (!checkbox.disabled) {
                checkbox.checked = selectAll.checked;
            }

        });

        updateSummary();
    });

    updateSummary();
});

function changeQuantity(button, change) {

    const form = button.closest('form');
    const input = form.querySelector('input[name="jumlah"]');

    const min = Number(input.min);
    const max = Number(input.max);

    let value = Number(input.value) + change;

    if (value >= min && value <= max) {
        input.value = value;
        form.submit();
    }
}
</script>

@endsection

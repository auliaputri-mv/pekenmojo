
import '../css/produkuser.css';


/* =================================
   FILTER KATALOG KULINER
================================= */

document.addEventListener('DOMContentLoaded', () => {

    const filterButtons = document.querySelectorAll('.filter-btn');
    const products = document.querySelectorAll('.kuliner-card');
    const sortSelect = document.getElementById('sort-produk');
    const productGrid = document.getElementById('kuliner-grid');
    const productCount = document.getElementById('jumlah-produk');
    const emptyMessage = document.getElementById('kuliner-empty');

    if (!productGrid || !filterButtons.length) return;

    let activeFilter = 'all';

    function updateProducts() {

        let visibleProducts = [];

        products.forEach(product => {

            const category = product.dataset.category;

            const isVisible =
                activeFilter === 'all' ||
                category === activeFilter;

            product.style.display = isVisible ? 'flex' : 'none';

            if (isVisible) {
                visibleProducts.push(product);
            }

        });

        if (productCount) {
            productCount.textContent =
                `${visibleProducts.length} produk pilihan`;
        }

        if (emptyMessage) {
            emptyMessage.hidden = visibleProducts.length !== 0;
        }

    }


    filterButtons.forEach(button => {

        button.addEventListener('click', () => {

            filterButtons.forEach(btn =>
                btn.classList.remove('active')
            );

            button.classList.add('active');

            activeFilter = button.dataset.filter;

            updateProducts();

        });

    });


    // SORTING
    if (sortSelect) {

        sortSelect.addEventListener('change', () => {

            const sortedProducts = [...products];

            if (sortSelect.value === 'nama-asc') {

                sortedProducts.sort((a, b) =>
                    (a.dataset.name || '').localeCompare(
                        b.dataset.name || '',
                        'id'
                    )
                );

            } else if (sortSelect.value === 'nama-desc') {

                sortedProducts.sort((a, b) =>
                    (b.dataset.name || '').localeCompare(
                        a.dataset.name || '',
                        'id'
                    )
                );

            }

            sortedProducts.forEach(product => {

                const promo = productGrid.querySelector('.kuliner-promo');

                if (promo) {
                    productGrid.insertBefore(product, promo);
                } else {
                    productGrid.appendChild(product);
                }

            });

            updateProducts();

        });

    }

    updateProducts();

});


/* =================================
   DETAIL PRODUK - GALERI FOTO
================================= */

window.changeProductImage = function (thumbnail) {

    const mainImage = document.getElementById('mainProductImage');

    if (!mainImage || !thumbnail) return;

    mainImage.src = thumbnail.src;

    document.querySelectorAll('.product-thumbnails img')
        .forEach(image => image.classList.remove('active'));

    thumbnail.classList.add('active');

};


/* =================================
   DETAIL PRODUK - MULTI VARIAN
   KERANJANG DAN CHECKOUT
================================= */

document.addEventListener('DOMContentLoaded', function () {

    const checkboxes = document.querySelectorAll('.variant-checkbox');

    const priceDisplay = document.getElementById('productPrice');
    const cartTotal = document.getElementById('cartTotal');

    // FORM KERANJANG
    const cartInputs = document.getElementById('cartVariantInputs');
    const cartForm = document.getElementById('addCartForm');
    const addCartButton = document.getElementById('btnAddCart');

    // FORM CHECKOUT
    const checkoutInputs = document.getElementById('checkoutVariantInputs');
    const checkoutForm = document.getElementById('directCheckoutForm');
    const checkoutButton = document.getElementById('btnCheckout');


    // Pastikan berada di halaman detail produk
    if (!checkboxes.length || !priceDisplay) {
        return;
    }


    function formatRupiah(number) {

        return 'Rp' + new Intl.NumberFormat('id-ID').format(number);

    }


    /* =================================
       AMBIL SEMUA VARIAN TERPILIH
    ================================= */

    function getSelectedVariants() {

        const selectedVariants = [];

        checkboxes.forEach(checkbox => {

            if (!checkbox.checked) return;

            const option = checkbox.closest('.variant-option');

            if (!option) return;

            const qtyInput = option.querySelector('.variant-qty');

            if (!qtyInput) return;

            const harga = Number(checkbox.dataset.harga);
            const stok = Number(checkbox.dataset.stok);

            if (stok < 1) return;

            let jumlah = parseInt(qtyInput.value, 10);

            if (!Number.isInteger(jumlah) || jumlah < 1) {
                jumlah = 1;
            }

            if (jumlah > stok) {
                jumlah = stok;
            }

            qtyInput.value = jumlah;

            selectedVariants.push({
                id: checkbox.value,
                harga: harga,
                stok: stok,
                jumlah: jumlah,
                subtotal: harga * jumlah
            });

        });

        return selectedVariants;

    }


    /* =================================
       BUAT HIDDEN INPUT
       varian_id[] DAN jumlah[]
    ================================= */

    function generateVariantInputs(container, variants) {

        if (!container) return;

        container.innerHTML = '';

        variants.forEach(variant => {

            // ID VARIAN
            const varianInput = document.createElement('input');

            varianInput.type = 'hidden';
            varianInput.name = 'varian_id[]';
            varianInput.value = variant.id;

            container.appendChild(varianInput);


            // JUMLAH VARIAN
            const jumlahInput = document.createElement('input');

            jumlahInput.type = 'hidden';
            jumlahInput.name = 'jumlah[]';
            jumlahInput.value = variant.jumlah;

            container.appendChild(jumlahInput);

        });

    }


    /* =================================
       UPDATE TOTAL DAN SEMUA FORM
    ================================= */

    function updateTotal() {

        const selectedVariants = getSelectedVariants();

        let total = 0;

        selectedVariants.forEach(variant => {
            total += variant.subtotal;
        });


        // Isi hidden input keranjang
        generateVariantInputs(cartInputs, selectedVariants);


        // Isi hidden input checkout
        generateVariantInputs(checkoutInputs, selectedVariants);


        // Tampilkan total harga
        priceDisplay.textContent = formatRupiah(total);

        if (cartTotal) {
            cartTotal.textContent = formatRupiah(total);
        }


        // Aktifkan tombol jika minimal satu varian dipilih
        const hasSelectedVariant = selectedVariants.length > 0;

        if (addCartButton) {
            addCartButton.disabled = !hasSelectedVariant;
        }

        if (checkoutButton) {
            checkoutButton.disabled = !hasSelectedVariant;
        }

        return selectedVariants;

    }


    /* =================================
       EVENT CHECKBOX DAN INPUT JUMLAH
    ================================= */

    checkboxes.forEach(checkbox => {

        const option = checkbox.closest('.variant-option');

        if (!option) return;

        const qtyInput = option.querySelector('.variant-qty');

        if (!qtyInput) return;


        // Kondisi awal
        qtyInput.disabled = !checkbox.checked;


        // Saat checkbox berubah
        checkbox.addEventListener('change', function () {

            qtyInput.disabled = !checkbox.checked;

            if (checkbox.checked && Number(qtyInput.value) < 1) {
                qtyInput.value = 1;
            }

            updateTotal();

        });


        // Saat jumlah berubah
        qtyInput.addEventListener('input', function () {

            if (Number(qtyInput.value) > Number(qtyInput.max)) {
                qtyInput.value = qtyInput.max;
            }

            updateTotal();

        });


        qtyInput.addEventListener('change', function () {

            if (
                qtyInput.value === '' ||
                Number(qtyInput.value) < 1
            ) {
                qtyInput.value = 1;
            }

            if (Number(qtyInput.value) > Number(qtyInput.max)) {
                qtyInput.value = qtyInput.max;
            }

            updateTotal();

        });

    });


    /* =================================
       VALIDASI FORM KERANJANG
    ================================= */

    if (cartForm) {

        cartForm.addEventListener('submit', function (event) {

            const selectedVariants = updateTotal();

            if (selectedVariants.length === 0) {

                event.preventDefault();

                alert('Silakan pilih minimal satu varian produk.');

                return;

            }

        });

    }


    /* =================================
       VALIDASI FORM ORDER SEKARANG
    ================================= */

    if (checkoutForm) {

        checkoutForm.addEventListener('submit', function (event) {

            const selectedVariants = updateTotal();

            if (selectedVariants.length === 0) {

                event.preventDefault();

                alert('Silakan pilih minimal satu varian produk.');

                return;

            }

        });

    }


    // Hitung kondisi awal
    updateTotal();

});


/* =================================
   BAGIKAN PRODUK
================================= */

window.shareProduct = async function () {

    const productName =
        document.querySelector('.product-information h1')
            ?.textContent.trim() || 'Produk Peken Mojo';

    const product = {

        title: `${productName} - Peken Mojo`,

        text: `Lihat ${productName} dari UMKM Mojokerto!`,

        url: window.location.href

    };

    if (navigator.share) {

        try {

            await navigator.share(product);

        } catch (error) {

            // Pengguna membatalkan fitur bagikan

        }

    } else {

        try {

            await navigator.clipboard.writeText(product.url);

            alert('Link produk berhasil disalin!');

        } catch (error) {

            alert('Link tidak dapat disalin.');

        }

    }

};

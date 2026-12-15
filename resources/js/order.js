
import intlTelInput from 'intl-tel-input';
import 'intl-tel-input/styles';
import '../css/order.css';

/* =========================================
   PEKEN MOJO - CHECKOUT
========================================= */

(function () {
    'use strict';

    var form = document.getElementById('order-form');

    if (!form) return;

    /* ---------- Helper ---------- */

    var $ = function (selector, root) {
        return (root || document).querySelector(selector);
    };

    var $$ = function (selector, root) {
        return Array.prototype.slice.call(
            (root || document).querySelectorAll(selector)
        );
    };

    function rupiah(value) {
        return 'Rp ' + Math.round(value).toLocaleString('id-ID');
    }

    var reduceMotion = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    var serviceFee = parseInt(form.dataset.serviceFee, 10) || 0;
    var discount = parseInt(form.dataset.discount, 10) || 0;

    /* ---------- Nomor WhatsApp ---------- */

    var phoneInput = $('#phone', form);
    var phoneHidden = $('#phone-e164', form);
    var iti = null;
    var phoneReady = false;
    var validatingPhone = false;
    var submitting = false;

    if (phoneInput && phoneHidden) {
        iti = intlTelInput(phoneInput, {
            initialCountry: 'id',
            separateDialCode: true,
            nationalMode: true,
            loadUtils: () => import('intl-tel-input/utils')
        });

        phoneInput.addEventListener('input', function () {
            phoneReady = false;
            phoneHidden.value = '';
        });

        phoneInput.addEventListener('countrychange', function () {
            phoneReady = false;
            phoneHidden.value = '';
        });
    }

    /* ---------- Elemen checkout ---------- */

    var el = {
        qty: $('#quantity', form),

        itemLabel: $('#nota-item-label', form),
        itemTotal: $('#nota-item-total', form),

        shipLabel: $('#nota-ship-label', form),
        shipCost: $('#nota-ship-cost', form),

        fee: $('#nota-fee', form),

        discRow: $('#row-discount', form),
        disc: $('#nota-discount', form),

        total: $('#nota-total', form),
        mbarTotal: $('#mbar-total', form),

        submitTotals: $$('.js-submit-total', form),
        submitBtns: $$('.js-submit', form),

        plus: $('[data-qty="1"]', form),
        minus: $('[data-qty="-1"]', form),

        stockHint: $('#stock-hint', form),
        qtyMsg: $('#qty-message', form)
    };

    var shownTotal = 0;
    var last = {};

    /* ---------- Ringkasan varian ---------- */

    function getSelectedVariantSummary() {
        var variantIds = $$('input[name="varian_id[]"]', form);
        var quantities = $$('input[name="jumlah[]"]', form);

        if (variantIds.length === 0) {
            return null;
        }

        var totalQty = 0;

        quantities.forEach(function (input) {
            totalQty += Math.max(0, parseInt(input.value, 10) || 0);
        });

        return {
            count: variantIds.length,
            quantity: totalQty
        };
    }

    /* ---------- Pengiriman ---------- */

    function selectedShipping() {
        var radio = $('input[name="shipping_code"]:checked', form);

        if (!radio) return null;

        return {
            name: radio.dataset.name || 'Pengiriman',
            cost: parseInt(radio.dataset.cost, 10) || 0,
            pickup: radio.dataset.pickup === '1'
        };
    }

    /* ---------- Total ---------- */

    function setTotalText(value) {
        var formatted = rupiah(value);

        if (el.total) {
            el.total.textContent = formatted;
        }

        if (el.mbarTotal) {
            el.mbarTotal.textContent = formatted;
        }

        el.submitTotals.forEach(function (element) {
            element.textContent = formatted;
        });
    }

    function rollTotal(target) {
        var startValue = shownTotal;

        shownTotal = target;

        if (reduceMotion || startValue === target) {
            setTotalText(target);
            return;
        }

        var startTime = null;
        var duration = 350;

        function animate(timestamp) {
            if (startTime === null) {
                startTime = timestamp;
            }

            var progress = Math.min(
                (timestamp - startTime) / duration,
                1
            );

            var eased = 1 - Math.pow(1 - progress, 3);

            setTotalText(
                startValue + (target - startValue) * eased
            );

            if (progress < 1) {
                window.requestAnimationFrame(animate);
            }
        }

        window.requestAnimationFrame(animate);
    }

    /* ---------- Animasi baris nota ---------- */

    function flash(rowName) {
        var row = $('[data-row="' + rowName + '"]', form);

        if (!row || reduceMotion) return;

        row.classList.add('is-flash');

        window.setTimeout(function () {
            row.classList.remove('is-flash');
        }, 700);
    }

    /* ---------- Hitung dan render nota ---------- */

    function recalc() {
        var shipping = selectedShipping();

        // Subtotal dihitung oleh Laravel dan dikirim melalui Blade.
        var itemTotal = Math.max(
            0,
            Number(form.dataset.productPrice) || 0
        );

        var variantSummary = getSelectedVariantSummary();
        var itemLabelText = null;

        if (variantSummary) {
            itemLabelText =
                variantSummary.count +
                ' varian (' +
                variantSummary.quantity +
                ' barang)';
        } else {
            var cartItems = $$('input[name="items[]"]', form);

            if (cartItems.length > 0) {
                itemLabelText = cartItems.length + ' produk';
            }
        }

        var shippingCost = shipping ? shipping.cost : 0;

        var discountAmount = Math.min(
            discount,
            itemTotal + shippingCost + serviceFee
        );

        var total =
            itemTotal +
            shippingCost +
            serviceFee -
            discountAmount;

        var state = {
            itemLabel: itemLabelText,
            itemTotal: rupiah(itemTotal),

            shipLabel: shipping
                ? 'Ongkir ' + shipping.name
                : 'Ongkir',

            shipCost: shippingCost > 0
                ? rupiah(shippingCost)
                : 'Gratis',

            fee: rupiah(serviceFee),
            discount: discountAmount,
            disc: '– ' + rupiah(discountAmount)
        };

        if (el.itemLabel && state.itemLabel !== null) {
            el.itemLabel.textContent = state.itemLabel;
        }

        if (el.itemTotal) {
            el.itemTotal.textContent = state.itemTotal;
        }

        if (el.shipLabel) {
            el.shipLabel.textContent = state.shipLabel;
        }

        if (el.shipCost) {
            el.shipCost.textContent = state.shipCost;
        }

        if (el.fee) {
            el.fee.textContent = state.fee;
        }

        if (el.discRow) {
            el.discRow.hidden = state.discount <= 0;
        }

        if (el.disc) {
            el.disc.textContent = state.disc;
        }

        if (last.itemTotal !== undefined) {
            if (
                last.itemTotal !== state.itemTotal ||
                last.itemLabel !== state.itemLabel
            ) {
                flash('item');
            }

            if (
                last.shipCost !== state.shipCost ||
                last.shipLabel !== state.shipLabel
            ) {
                flash('ship');
            }
        }

        last = state;

        rollTotal(total);
    }

    /* ---------- Metode pembayaran ---------- */

    function syncPayment() {
        var shipping = selectedShipping();

        var allowCod =
            shipping !== null &&
            shipping.pickup === true;

        var codInput = $(
            'input[name="payment_code"][data-cod="1"]',
            form
        );

        if (!codInput) return;

        var codCard = codInput.closest('.card-opt');

        codInput.disabled = !allowCod;

        if (codCard) {
            codCard.classList.toggle(
                'is-disabled',
                !allowCod
            );
        }

        if (!allowCod && codInput.checked) {
            var alternative = $(
                'input[name="payment_code"]:not(:disabled):not([data-cod="1"])',
                form
            );

            if (alternative) {
                alternative.checked = true;

                alternative.dispatchEvent(
                    new Event('change', { bubbles: true })
                );
            }
        }
    }

    /* ---------- Validasi field ---------- */

    function setError(input, message) {
        if (!input) return;

        var field = input.closest('.field');

        if (!field) return;

        var existing = field.querySelector(
            '.field__error[data-js]'
        );

        if (existing) {
            existing.remove();
        }

        field.classList.toggle('is-invalid', !!message);

        input.setAttribute(
            'aria-invalid',
            message ? 'true' : 'false'
        );

        if (message) {
            var paragraph = document.createElement('p');

            paragraph.className = 'field__error';
            paragraph.setAttribute('data-js', '');
            paragraph.id = input.id + '-error';
            paragraph.textContent = message;

            input.setAttribute(
                'aria-describedby',
                paragraph.id
            );

            field.appendChild(paragraph);
        } else {
            input.removeAttribute('aria-describedby');
        }
    }

    function validateField(input) {
        var value = input.value.trim();
        var label = input.dataset.label || 'Kolom ini';
        var error = '';

        if (input.required && !value) {
            error = label + ' wajib diisi.';
        } else if (
            input.name === 'address' &&
            value &&
            value.length < 15
        ) {
            error =
                'Alamat terlalu singkat. Tambahkan nama jalan, RT/RW, dan kecamatan.';
        }

        setError(input, error);

        return !error;
    }

    function validateAllFields() {
        var firstInvalid = null;

        $$('.field input[required], .field textarea[required]', form)
            .forEach(function (input) {
                if (
                    !validateField(input) &&
                    !firstInvalid
                ) {
                    firstInvalid = input;
                }
            });

        if (!firstInvalid) return true;

        firstInvalid.scrollIntoView({
            behavior: reduceMotion ? 'auto' : 'smooth',
            block: 'center'
        });

        firstInvalid.focus({
            preventScroll: true
        });

        return false;
    }

    /* ---------- Simpan otomatis ---------- */

    var draftKey = form.dataset.draftKey;

    var draftFields = [
        'recipient_name',
        'phone_display',
        'address',
        'note'
    ];

    function saveDraft() {
        if (!draftKey) return;

        try {
            var data = {};

            draftFields.forEach(function (name) {
                if (form.elements[name]) {
                    data[name] = form.elements[name].value;
                }
            });

            localStorage.setItem(
                draftKey,
                JSON.stringify(data)
            );
        } catch (error) {
            // Penyimpanan lokal tidak wajib.
        }
    }

    function restoreDraft() {
        if (!draftKey) return;

        try {
            var data = JSON.parse(
                localStorage.getItem(draftKey) || 'null'
            );

            if (!data) return;

            draftFields.forEach(function (name) {
                var field = form.elements[name];

                if (field && !field.value && data[name]) {
                    field.value = data[name];
                }
            });
        } catch (error) {
            // Abaikan jika data draf tidak dapat dibaca.
        }
    }

    /* ---------- Event tombol jumlah ---------- */

    form.addEventListener('click', function (event) {
        var button = event.target.closest('[data-qty]');

        if (!button || !form.contains(button)) return;
        if (!el.qty) return;

        event.preventDefault();
        event.stopPropagation();

        var current = parseInt(el.qty.value, 10) || 1;
        var change = Number(button.dataset.qty);

        if (change !== 1 && change !== -1) return;

        el.qty.value = Math.max(1, current + change);

        recalc();
    });

    /* ---------- Event input jumlah ---------- */

    if (el.qty) {
        el.qty.addEventListener('input', function () {
            var value = el.qty.value.replace(/\D/g, '');

            if (value !== el.qty.value) {
                el.qty.value = value;
            }

            if (value !== '') {
                recalc();
            }
        });

        el.qty.addEventListener('change', recalc);
        el.qty.addEventListener('blur', recalc);
    }

    /* ---------- Event varian ---------- */

    $$('input[name="varian_id[]"]', form).forEach(function (input) {
        input.addEventListener('change', recalc);
    });

    $$('input[name="jumlah[]"]', form).forEach(function (input) {
        input.addEventListener('input', recalc);
        input.addEventListener('change', recalc);
    });

    /* ---------- Event pengiriman ---------- */

    $$('input[name="shipping_code"]', form).forEach(function (radio) {
        radio.addEventListener('change', function () {
            syncPayment();
            recalc();
        });
    });

    /* ---------- Event validasi dan draf ---------- */

    $$('.field input, .field textarea', form).forEach(function (input) {
        input.addEventListener('blur', function () {
            if (input.required || input.value) {
                validateField(input);
            }
        });

        input.addEventListener('input', function () {
            var field = input.closest('.field');

            if (
                field &&
                field.classList.contains('is-invalid')
            ) {
                validateField(input);
            }

            saveDraft();
        });
    });

    /* ---------- Submit form ---------- */

    form.addEventListener('submit', function (event) {
        if (submitting || validatingPhone) {
            event.preventDefault();
            return;
        }

        // Validasi nomor WhatsApp.
        if (iti && !phoneReady) {
            event.preventDefault();
            validatingPhone = true;

            iti.promise.then(function () {
                if (!iti.isValidNumber()) {
                    setError(
                        phoneInput,
                        'Nomor telepon tidak valid.'
                    );

                    phoneInput.focus();
                    validatingPhone = false;
                    return;
                }

                setError(phoneInput, '');

                phoneHidden.value = iti.getNumber();
                phoneReady = true;
                validatingPhone = false;

                form.requestSubmit();

            }).catch(function (error) {
                console.error(
                    'Gagal memuat validasi nomor:',
                    error
                );

                setError(
                    phoneInput,
                    'Gagal memvalidasi nomor. Silakan coba lagi.'
                );

                validatingPhone = false;
            });

            return;
        }

        if (phoneHidden && !phoneHidden.value) {
            event.preventDefault();
            phoneReady = false;
            return;
        }

        // Validasi seluruh kolom wajib.
        if (!validateAllFields()) {
            event.preventDefault();
            return;
        }

        // Cegah pengiriman berulang.
        submitting = true;

        el.submitBtns.forEach(function (button) {
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');

            var label = button.querySelector('.js-submit-label');

            if (label) {
                label.textContent = 'Memproses pesanan…';
            } else {
                button.textContent = 'Memproses…';
            }
        });

        try {
            if (draftKey) {
                localStorage.removeItem(draftKey);
            }
        } catch (error) {
            // Abaikan kegagalan penghapusan draf.
        }
    });

    /* ---------- Pulihkan tombol ketika kembali ---------- */

    window.addEventListener('pageshow', function () {
        submitting = false;
        validatingPhone = false;

        el.submitBtns.forEach(function (button) {
            button.disabled = false;
            button.removeAttribute('aria-busy');

            var label = button.querySelector('.js-submit-label');

            if (label) {
                label.textContent = 'Buat Pesanan';
            } else {
                button.textContent = 'Buat Pesanan';
            }
        });

        el.submitTotals = $$('.js-submit-total', form);
    });

    /* ---------- Fokus error server ---------- */

    var serverAlert = $('#form-alert');

    if (serverAlert) {
        serverAlert.focus();
    }

    /* ---------- Init ---------- */

    restoreDraft();
    syncPayment();
    recalc();

})();

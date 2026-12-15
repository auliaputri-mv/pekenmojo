<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\Produk;
use App\Models\ProdukVarian;
use App\Models\Order;
use App\Models\Keranjang;
use App\Models\KeranjangItem;

class OrderController extends Controller
{
    // ==========================================
    // CHECKOUT LANGSUNG DARI DETAIL PRODUK
    // ==========================================

    public function create($slug)
    {
        $produk = Produk::with([
            'umkm',
            'fotos',
            'varian' => function ($query) {
                $query->where('status', true)
                    ->where('stok', '>', 0);
            }
        ])
            ->where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        if ($produk->varian->isEmpty()) {
            return redirect()
                ->route('produk.detail', $produk->slug)
                ->with('error', 'Produk sedang tidak tersedia.');
        }

        $variantIds = request()->input('varian_id', []);
        $quantities = request()->input('jumlah', []);

        $variantIds = is_array($variantIds) ? $variantIds : [$variantIds];
        $quantities = is_array($quantities) ? $quantities : [$quantities];

        if (
            empty($variantIds) ||
            count($variantIds) !== count($quantities)
        ) {
            return redirect()
                ->route('produk.detail', $produk->slug)
                ->with('error', 'Silakan pilih minimal satu varian produk.');
        }

        $selectedVariants = collect();

        foreach ($variantIds as $index => $variantId) {
            $varian = $produk->varian->firstWhere('id', (int) $variantId);

            $jumlah = filter_var(
                $quantities[$index],
                FILTER_VALIDATE_INT
            );

            if (
                !$varian ||
                !$jumlah ||
                $jumlah < 1 ||
                $jumlah > $varian->stok
            ) {
                return redirect()
                    ->route('produk.detail', $produk->slug)
                    ->with('error', 'Pilihan varian atau jumlah tidak valid.');
            }

            if ($selectedVariants->contains('varian_id', $varian->id)) {
                return redirect()
                    ->route('produk.detail', $produk->slug)
                    ->with('error', 'Varian yang sama tidak boleh dipilih berulang.');
            }

            $selectedVariants->push([
                'varian' => $varian,
                'varian_id' => $varian->id,
                'jumlah' => $jumlah,
                'subtotal' => $varian->harga * $jumlah,
            ]);
        }

        $subtotal = $selectedVariants->sum('subtotal');

        return view('users.user.order.create', [
            'produk' => $produk,
            'selectedVariants' => $selectedVariants,
            'selectedVariantId' => null,
            'items' => collect(),
            'subtotal' => $subtotal,
        ]);
    }

    // ==========================================
    // MENYIMPAN CHECKOUT LANGSUNG
    // ==========================================

    public function store(Request $request, $slug)
    {
        $produk = Produk::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        $validated = $request->validate([
            'recipient_name' => 'required|string|max:100',

            'phone' => [
                'required',
                'string',
                'regex:/^\+[1-9]\d{7,14}$/',
            ],

            'address' => 'required|string|min:15|max:1000',
            'note' => 'nullable|string|max:200',

            'varian_id' => 'required|array|min:1',
            'varian_id.*' => 'required|integer|distinct',

            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',

            'shipping_code' => 'required|in:jne-reg,instant,pickup',

            // PEMBAYARAN HANYA QRIS
            'payment_code' => 'required|in:qris',
        ]);

        if (count($validated['varian_id']) !== count($validated['jumlah'])) {
            return back()
                ->withErrors([
                    'varian_id' => 'Data varian dan jumlah tidak sesuai.'
                ])
                ->withInput();
        }

        $ongkir = match ($validated['shipping_code']) {
            'jne-reg' => 12000,
            'instant' => 28000,
            'pickup' => 0,
        };

        $biayaLayanan = 1000;

        $metodePengiriman = match ($validated['shipping_code']) {
            'jne-reg' => 'jne_reguler',
            'instant' => 'kurir_instan',
            'pickup' => 'ambil_di_peken',
        };

        try {
            $order = DB::transaction(function () use (
                $produk,
                $validated,
                $ongkir,
                $biayaLayanan,
                $metodePengiriman
            ) {
                $subtotal = 0;
                $totalJumlah = 0;
                $namaVariasi = [];
                $detailPesanan = [];

                foreach ($validated['varian_id'] as $index => $variantId) {
                    $jumlah = (int) $validated['jumlah'][$index];

                    $varian = ProdukVarian::where('id', $variantId)
                        ->where('produk_id', $produk->id)
                        ->where('status', true)
                        ->lockForUpdate()
                        ->first();

                    if (!$varian || $varian->stok < $jumlah) {
                        throw new \RuntimeException(
                            'Stok salah satu varian tidak mencukupi. Silakan periksa kembali pesanan.'
                        );
                    }

                    $harga = $varian->harga;
                    $subtotalItem = $harga * $jumlah;

                    $subtotal += $subtotalItem;
                    $totalJumlah += $jumlah;
                    $namaVariasi[] = $varian->nama_varian;

                    $detailPesanan[] = [
                        'produk_id' => $produk->id,
                        'produk_varian_id' => $varian->id,
                        'nama_produk' => $produk->nama_produk,
                        'variasi_produk' => $varian->nama_varian,
                        'harga' => $harga,
                        'jumlah' => $jumlah,
                        'subtotal' => $subtotalItem,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $varian->decrement('stok', $jumlah);
                }

                $totalHarga = $subtotal + $ongkir + $biayaLayanan;

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'produk_id' => $produk->id,

                    'nama_penerima' => $validated['recipient_name'],
                    'no_hp' => $validated['phone'],
                    'alamat' => $validated['address'],
                    'catatan' => $validated['note'] ?? null,

                    'variasi_produk' => implode(', ', $namaVariasi),
                    'jumlah' => $totalJumlah,
                    'harga' => $subtotal,

                    'ongkir' => $ongkir,
                    'biaya_layanan' => $biayaLayanan,
                    'total_harga' => $totalHarga,

                    'metode_pengiriman' => $metodePengiriman,
                    'metode_pembayaran' => 'qris',

                    'status' => 'menunggu_pembayaran',
                    'status_pembayaran' => 'belum_bayar',
                ]);

                foreach ($detailPesanan as $detail) {
                    $detail['order_id'] = $order->id;
                    DB::table('order_details')->insert($detail);
                }

                return $order;
            });

        } catch (\RuntimeException $e) {
            return back()
                ->with('error', $e->getMessage())
                ->withInput();
        }

        return $this->selesaikanCheckout($order);
    }

    // ==========================================
    // CHECKOUT DARI KERANJANG
    // ==========================================

    public function checkoutCart(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*' => 'required|integer|distinct',
        ]);

        $keranjang = Keranjang::where('user_id', auth()->id())
            ->firstOrFail();

        $items = KeranjangItem::with([
            'produk.umkm',
            'produk.fotos',
            'varian',
        ])
            ->where('keranjang_id', $keranjang->id)
            ->whereIn('id', $validated['items'])
            ->get();

        if ($items->count() !== count($validated['items'])) {
            return redirect()
                ->route('keranjang.index')
                ->with('error', 'Pilihan produk tidak valid.');
        }

        foreach ($items as $item) {
            if (
                !$item->produk ||
                !$item->produk->status ||
                !$item->varian ||
                !$item->varian->status ||
                $item->jumlah > $item->varian->stok
            ) {
                return redirect()
                    ->route('keranjang.index')
                    ->with('error', 'Ada produk yang tidak tersedia atau stoknya kurang.');
            }
        }

        $subtotal = $items->sum(function ($item) {
            return $item->varian->harga * $item->jumlah;
        });

        return view('users.user.order.create', [
            'produk' => null,
            'selectedVariantId' => null,
            'selectedVariants' => collect(),
            'items' => $items,
            'subtotal' => $subtotal,
        ]);
    }

    // ==========================================
    // MENYIMPAN CHECKOUT DARI KERANJANG
    // ==========================================

    public function storeCart(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*' => 'required|integer|distinct',

            'recipient_name' => 'required|string|max:100',

            'phone' => [
                'required',
                'string',
                'regex:/^\+[1-9]\d{7,14}$/',
            ],

            'address' => 'required|string|min:15|max:1000',
            'note' => 'nullable|string|max:200',

            'shipping_code' => 'required|in:jne-reg,instant,pickup',

            // PEMBAYARAN HANYA QRIS
            'payment_code' => 'required|in:qris',
        ]);

        $keranjang = Keranjang::where('user_id', auth()->id())
            ->firstOrFail();

        try {
            $order = DB::transaction(function () use (
                $validated,
                $keranjang
            ) {
                $items = KeranjangItem::where('keranjang_id', $keranjang->id)
                    ->whereIn('id', $validated['items'])
                    ->lockForUpdate()
                    ->get();

                if ($items->count() !== count($validated['items'])) {
                    throw new \RuntimeException('Pilihan produk tidak valid.');
                }

                $subtotal = 0;
                $detailPesanan = [];

                foreach ($items as $item) {
                    $produk = Produk::where('id', $item->produk_id)
                        ->where('status', true)
                        ->first();

                    $varian = ProdukVarian::where('id', $item->produk_varian_id)
                        ->where('produk_id', $item->produk_id)
                        ->where('status', true)
                        ->lockForUpdate()
                        ->first();

                    if (
                        !$produk ||
                        !$varian ||
                        $varian->stok < $item->jumlah
                    ) {
                        throw new \RuntimeException(
                            'Stok atau ketersediaan produk berubah. Silakan periksa keranjang.'
                        );
                    }

                    $harga = $varian->harga;
                    $jumlah = $item->jumlah;
                    $totalItem = $harga * $jumlah;

                    $subtotal += $totalItem;

                    $detailPesanan[] = [
                        'produk_id' => $produk->id,
                        'produk_varian_id' => $varian->id,
                        'nama_produk' => $produk->nama_produk,
                        'variasi_produk' => $varian->nama_varian,
                        'harga' => $harga,
                        'jumlah' => $jumlah,
                        'subtotal' => $totalItem,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $varian->decrement('stok', $jumlah);
                }

                $ongkir = match ($validated['shipping_code']) {
                    'jne-reg' => 12000,
                    'instant' => 28000,
                    'pickup' => 0,
                };

                $biayaLayanan = 1000;
                $totalHarga = $subtotal + $ongkir + $biayaLayanan;

                $metodePengiriman = match ($validated['shipping_code']) {
                    'jne-reg' => 'jne_reguler',
                    'instant' => 'kurir_instan',
                    'pickup' => 'ambil_di_peken',
                };

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'produk_id' => $detailPesanan[0]['produk_id'],

                    'nama_penerima' => $validated['recipient_name'],
                    'no_hp' => $validated['phone'],
                    'alamat' => $validated['address'],
                    'catatan' => $validated['note'] ?? null,

                    'variasi_produk' => 'Beberapa produk',
                    'jumlah' => $items->sum('jumlah'),
                    'harga' => $subtotal,

                    'ongkir' => $ongkir,
                    'biaya_layanan' => $biayaLayanan,
                    'total_harga' => $totalHarga,

                    'metode_pengiriman' => $metodePengiriman,
                    'metode_pembayaran' => 'qris',

                    'status' => 'menunggu_pembayaran',
                    'status_pembayaran' => 'belum_bayar',
                ]);

                foreach ($detailPesanan as $detail) {
                    $detail['order_id'] = $order->id;
                    DB::table('order_details')->insert($detail);
                }

                foreach ($items as $item) {
                    $item->delete();
                }

                return $order;
            });

        } catch (\RuntimeException $e) {
            return redirect()
                ->route('keranjang.index')
                ->with('error', $e->getMessage());
        }

        return $this->selesaikanCheckout($order);
    }

    // ==========================================
    // MENYELESAIKAN CHECKOUT
    // ==========================================

    private function selesaikanCheckout(Order $order)
    {
        Log::info('CHECKOUT QRIS SELESAI', [
            'order_id' => $order->id,
            'total_harga' => $order->total_harga,
        ]);

        return redirect()
            ->route('order.payment', $order->id)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran QRIS.');
    }

    // ==========================================
    // HALAMAN PESANAN BERHASIL
    // ==========================================

    public function index($id)
    {
        $order = Order::with([
            'details.produk.umkm',
            'details.produk.fotos',
            'details.varian',
        ])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('users.user.order.index', compact('order'));
    }

    // ==========================================
    // PESANAN SAYA
    // ==========================================

    public function myOrders(Request $request)
    {
        $status = $request->query('status', 'semua');

        $daftarStatus = [
            'menunggu_pembayaran',
            'diproses',
            'dikirim',
            'selesai',
            'dibatalkan',
        ];

        $orders = Order::with([
            'details.produk.fotos',
            'details.produk.umkm',
        ])
            ->where('user_id', auth()->id())
            ->when(
                in_array($status, $daftarStatus),
                function ($query) use ($status) {
                    $query->where('status', $status);
                }
            )
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('users.user.akun.pesanan.index', compact(
            'orders',
            'status'
        ));
    }

    // ==========================================
    // DETAIL PESANAN
    // ==========================================

    public function detailPesanan($id)
    {
        $order = Order::with([
            'details.produk.umkm',
            'details.produk.fotos',
            'details.varian',
        ])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view(
            'users.user.akun.pesanan.detail',
            compact('order')
        );
    }

    // ==========================================
    // HALAMAN PEMBAYARAN
    // ==========================================

    public function payment($id)
    {
        $order = Order::with([
            'details.produk.umkm',
            'details.produk.fotos',
            'details.varian',
        ])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        if ($order->metode_pembayaran !== 'qris') {
            abort(404);
        }

        return view('users.user.order.payment', compact('order'));
    }

    // ==========================================
    // UPLOAD BUKTI PEMBAYARAN QRIS
    // ==========================================

    public function uploadBukti(Request $request, $id)
    {
        $validated = $request->validate([
            'bukti_pembayaran' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ], [
            'bukti_pembayaran.required' => 'Silakan pilih bukti pembayaran.',
            'bukti_pembayaran.image' => 'File harus berupa gambar.',
            'bukti_pembayaran.mimes' => 'Format harus JPG, JPEG, PNG, atau WEBP.',
            'bukti_pembayaran.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $order = Order::where('user_id', auth()->id())
            ->findOrFail($id);

        if ($order->metode_pembayaran !== 'qris') {
            return back()->with('error', 'Metode pembayaran tidak valid.');
        }

        if (
            $order->status !== 'menunggu_pembayaran' ||
            !in_array($order->status_pembayaran, ['belum_bayar', 'ditolak'])
        ) {
            return back()->with(
                'error',
                'Pesanan tidak dapat menerima bukti pembayaran baru.'
            );
        }

        $pathBaru = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        try {
            $pathLama = DB::transaction(function () use ($order, $pathBaru) {
                $lockedOrder = Order::whereKey($order->id)
                    ->where('user_id', auth()->id())
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $lockedOrder->metode_pembayaran !== 'qris' ||
                    $lockedOrder->status !== 'menunggu_pembayaran' ||
                    !in_array($lockedOrder->status_pembayaran, ['belum_bayar', 'ditolak'])
                ) {
                    throw new \RuntimeException(
                        'Status pesanan berubah. Bukti pembayaran tidak dapat dikirim.'
                    );
                }

                $pathLama = $lockedOrder->bukti_pembayaran;

                $lockedOrder->update([
                    'bukti_pembayaran' => $pathBaru,
                    'status_pembayaran' => 'menunggu_validasi',
                ]);

                return $pathLama;
            });

            if ($pathLama && Storage::disk('public')->exists($pathLama)) {
                Storage::disk('public')->delete($pathLama);
            }

        } catch (\RuntimeException $e) {
            Storage::disk('public')->delete($pathBaru);

            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($pathBaru);
            throw $e;
        }

        return redirect()
            ->route('order.payment', $order->id)
            ->with(
                'success',
                'Bukti pembayaran berhasil dikirim. Silakan tunggu pemeriksaan admin.'
            );
    }

    public function konfirmasiPembayaran($id)
{
    $order = Order::where('user_id', auth()->id())
        ->findOrFail($id);

    if ($order->status_pembayaran === 'dibayar') {
        return back()->with('success', 'Pembayaran sudah dikonfirmasi.');
    }

    if ($order->status_pembayaran !== 'belum_bayar') {
        return back()->with('error', 'Status pembayaran tidak dapat dikonfirmasi.');
    }

    if ($order->status !== 'menunggu_pembayaran') {
        return back()->with('error', 'Status pesanan tidak sesuai.');
    }

    $order->update([
        'status_pembayaran' => 'dibayar',
        'status' => 'diproses',
    ]);

    return redirect()
        ->route('pesanan.index')
        ->with('success', 'Pembayaran simulasi berhasil dikonfirmasi!');
}
}
<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProdukVarian;
use App\Models\Keranjang;
use App\Models\KeranjangItem;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller
{
    // ==========================================
    // MENAMPILKAN KERANJANG
    // ==========================================

    public function index()
    {
        $keranjang = Keranjang::with([
            'items.produk.umkm',
            'items.varian',
            'items.produk.fotos'
        ])->firstOrCreate([
            'user_id' => auth()->id()
        ]);

        $subtotal = $keranjang->items->sum(function ($item) {
            return $item->varian
                ? $item->varian->harga * $item->jumlah
                : 0;
        });

        return view(
            'users.user.keranjang.index',
            compact('keranjang', 'subtotal')
        );
    }

    // ==========================================
    // MENAMBAHKAN PRODUK KE KERANJANG
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'varian_id' => ['required', 'array', 'min:1'],
            'varian_id.*' => [
    'required',
    'integer',
    'distinct',
    'exists:produk_varian,id'
],

            'jumlah' => ['required', 'array'],
            'jumlah.*' => [
                'required',
                'integer',
                'min:1'
            ],
        ]);

        if (count($validated['varian_id']) !== count($validated['jumlah'])) {
            return back()->with(
                'error',
                'Data varian dan jumlah tidak sesuai.'
            );
        }

        try {
            DB::transaction(function () use ($validated) {

                $keranjang = Keranjang::firstOrCreate([
                    'user_id' => auth()->id()
                ]);

                foreach ($validated['varian_id'] as $index => $varianId) {

                    $varian = ProdukVarian::with('produk')
                        ->where('id', $varianId)
                        ->where('status', true)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (
                        !$varian->produk ||
                        !$varian->produk->status
                    ) {
                        throw new \Exception(
                            'Produk ' . ($varian->produk->nama_produk ?? '') .
                            ' tidak tersedia.'
                        );
                    }

                    $jumlah = (int) $validated['jumlah'][$index];

                    $item = KeranjangItem::where(
                        'keranjang_id',
                        $keranjang->id
                    )
                    ->where('produk_varian_id', $varian->id)
                    ->lockForUpdate()
                    ->first();

                    $jumlahBaru = ($item ? $item->jumlah : 0) + $jumlah;

                    if ($jumlahBaru > $varian->stok) {
                        throw new \Exception(
                            'Jumlah ' . $varian->nama_varian .
                            ' melebihi stok yang tersedia.'
                        );
                    }

                    KeranjangItem::updateOrCreate(
                        [
                            'keranjang_id' => $keranjang->id,
                            'produk_varian_id' => $varian->id
                        ],
                        [
                            'produk_id' => $varian->produk_id,
                            'jumlah' => $jumlahBaru
                        ]
                    );
                }
            });

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('keranjang.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // ==========================================
    // MENGUBAH JUMLAH PRODUK
    // ==========================================

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1']
        ]);

        $item = KeranjangItem::with('varian')
            ->whereHas('keranjang', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->findOrFail($id);

        if (!$item->varian || !$item->varian->status) {
            return back()->with(
                'error',
                'Varian produk sudah tidak tersedia.'
            );
        }

        if ($validated['jumlah'] > $item->varian->stok) {
            return back()->with(
                'error',
                'Jumlah melebihi stok tersedia.'
            );
        }

        $item->update([
            'jumlah' => $validated['jumlah']
        ]);

        return back()->with(
            'success',
            'Jumlah produk berhasil diperbarui.'
        );
    }

    // ==========================================
    // MENGHAPUS PRODUK DARI KERANJANG
    // ==========================================

    public function destroy($id)
    {
        $item = KeranjangItem::whereHas('keranjang', function ($query) {
            $query->where('user_id', auth()->id());
        })->findOrFail($id);

        $item->delete();

        return back()->with(
            'success',
            'Produk berhasil dihapus dari keranjang.'
        );
    }

    // ==========================================
    // CHECKOUT DARI KERANJANG
    // ==========================================

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required', 'integer', 'distinct']
        ]);

        $keranjang = Keranjang::where(
            'user_id',
            auth()->id()
        )->firstOrFail();

        $items = KeranjangItem::with([
            'produk.umkm',
            'produk.fotos',
            'varian'
        ])
        ->where('keranjang_id', $keranjang->id)
        ->whereIn('id', $validated['items'])
        ->get();

        // Validasi kepemilikan item
        if ($items->count() !== count($validated['items'])) {
            return redirect()
                ->route('keranjang.index')
                ->with('error', 'Ada produk pilihan yang tidak valid.');
        }

        // Validasi stok dan ketersediaan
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
                    ->with(
                        'error',
                        'Ada produk yang sudah tidak tersedia atau stoknya tidak mencukupi.'
                    );
            }
        }

        $subtotal = $items->sum(function ($item) {
            return $item->varian->harga * $item->jumlah;
        });

        return view(
            'users.user.order.create-cart',
            compact('items', 'subtotal')
        );
    }
}
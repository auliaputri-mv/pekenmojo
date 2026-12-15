<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Produk;
use App\Models\ProdukVarian;
use App\Models\Keranjang;
use App\Models\KeranjangItem;

class KeranjangController extends Controller
{
   public function index()
{
    $keranjang = Keranjang::with([
        'items.produk.umkm',
        'items.varian',
        'items.produk.fotos'
    ])
    ->firstOrCreate([
        'user_id' => auth()->id()
    ]);

    $subtotal = $keranjang->items->sum(function ($item) {
        return $item->varian->harga * $item->jumlah;
    });

    return view(
        'users.user.keranjang.index',
        compact('keranjang', 'subtotal')
    );
}

    // Menambahkan produk ke keranjang
    public function store(Request $request)
    {
        $
$request->validate([
    'varian_id' => ['required', 'array', 'min:1'],
    'varian_id.*' => ['required', 'integer', 'distinct', 'exists:produk_varians,id'],

    'jumlah' => ['required', 'array'],
    'jumlah.*' => ['required', 'integer', 'min:1'],
]);


        $varian = ProdukVarian::with('produk')
            ->where('id', $validated['produk_varian_id'])
            ->where('status', true)
            ->firstOrFail();

        if (!$varian->produk || !$varian->produk->status) {
            return back()->with('error', 'Produk tidak tersedia.');
        }

        $keranjang = Keranjang::firstOrCreate([
            'user_id' => auth()->id()
        ]);

        $item = KeranjangItem::where('keranjang_id', $keranjang->id)
            ->where('produk_varian_id', $varian->id)
            ->first();

        $jumlahBaru = ($item ? $item->jumlah : 0) + $validated['jumlah'];

        if ($jumlahBaru > $varian->stok) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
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

        return redirect()
            ->route('keranjang.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah produk
    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        $item = KeranjangItem::with('varian')
            ->whereHas('keranjang', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->findOrFail($id);

        if ($request->jumlah > $item->varian->stok) {
            return back()->with('error', 'Jumlah melebihi stok tersedia.');
        }

        $item->update([
            'jumlah' => $request->jumlah
        ]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    // Menghapus produk dari keranjang
    public function destroy($id)
    {
        $item = KeranjangItem::whereHas('keranjang', function ($query) {
            $query->where('user_id', auth()->id());
        })->findOrFail($id);

        $item->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
    // Menampilkan halaman checkout dari keranjang
public function checkout(Request $request)
{
    $request->validate([
        'items' => 'required|array|min:1',
        'items.*' => 'required|integer|distinct'
    ]);

    $keranjang = Keranjang::where('user_id', auth()->id())
        ->firstOrFail();

    $items = KeranjangItem::with([
        'produk.umkm',
        'produk.fotos',
        'varian'
    ])
    ->where('keranjang_id', $keranjang->id)
    ->whereIn('id', $request->items)
    ->get();

    // Pastikan semua item yang dikirim memang milik keranjang user
    if ($items->count() !== count($request->items)) {
        return redirect()
            ->route('keranjang.index')
            ->with('error', 'Ada produk pilihan yang tidak valid.');
    }

    // Periksa ketersediaan produk dan stok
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
                ->with('error', 'Ada produk yang sudah tidak tersedia atau stoknya tidak mencukupi.');
        }
    }

    $subtotal = $items->sum(function ($item) {
        return $item->varian->harga * $item->jumlah;
    });

    return view('users.user.order.create-cart', compact(
        'items',
        'subtotal'
    ));
}
}
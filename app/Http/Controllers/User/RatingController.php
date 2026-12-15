<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RatingController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Riwayat ulasan pengguna
        $ulasans = Ulasan::with(['produk.fotos', 'order'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $totalUlasan = Ulasan::where('user_id', $user->id)->count();

        $rataRating = Ulasan::where('user_id', $user->id)
            ->avg('rating') ?? 0;

        // Pesanan selesai yang masih memiliki produk belum diulas
        $belumDiulas = Order::with(['details.produk.fotos'])
            ->where('user_id', $user->id)
            ->where('status', 'selesai')
            ->latest()
            ->get()
            ->filter(function ($order) {
                return $order->details->contains(function ($detail) use ($order) {
                    if (!$detail->produk) {
                        return false;
                    }

                    return !Ulasan::where('order_id', $order->id)
                        ->where('produk_id', $detail->produk_id)
                        ->exists();
                });
            });

        return view('users.user.akun.rating.index', compact(
            'ulasans',
            'totalUlasan',
            'rataRating',
            'belumDiulas'
        ));
    }

    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ]);

        $order = Order::with('details')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'selesai')
            ->firstOrFail();

        // Pastikan produk benar-benar termasuk dalam pesanan
        $produkAda = $order->details
            ->contains('produk_id', $validated['produk_id']);

        if (!$produkAda) {
            return back()->with('error', 'Produk tidak ditemukan dalam pesanan ini.');
        }

        // Cegah ulasan ganda untuk produk yang sama dalam pesanan yang sama
        $sudahDiulas = Ulasan::where('user_id', auth()->id())
            ->where('order_id', $order->id)
            ->where('produk_id', $validated['produk_id'])
            ->exists();

        if ($sudahDiulas) {
            return back()->with('error', 'Produk ini sudah kamu beri ulasan.');
        }

        DB::transaction(function () use ($validated, $order) {
            Ulasan::create([
                'user_id' => auth()->id(),
                'produk_id' => $validated['produk_id'],
                'order_id' => $order->id,
                'rating' => $validated['rating'],
                'komentar' => $validated['komentar'] ?? null,
            ]);
        });

        return back()->with('success', 'Ulasan produk berhasil dikirim.');
    }

    public function destroy($id)
    {
        $ulasan = Ulasan::where('user_id', auth()->id())
            ->findOrFail($id);

        $ulasan->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
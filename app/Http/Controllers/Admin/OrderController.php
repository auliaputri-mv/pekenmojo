<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // ==========================================
    // DAFTAR TRANSAKSI
    // ==========================================

    public function index(Request $request)
    {
        $query = Order::with([
            'user',
            'details.produk.fotos',
            'details.varian',
        ]);

        // PENCARIAN
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('nama_penerima', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // FILTER STATUS TABEL
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // ==========================================
        // STATISTIK SELURUH AKUN
        // ==========================================

        // Total semua transaksi
        $totalTransaksi = Order::count();

        // Menunggu pembayaran
        $menungguPembayaran = Order::where(
            'status_pembayaran',
            'belum_bayar'
        )->count();

        // Sedang diproses
        $diproses = Order::where(
            'status',
            'diproses'
        )->count();

        // Transaksi selesai
        $selesai = Order::where(
            'status',
            'selesai'
        )->count();

        // ==========================================
        // TOTAL NILAI PESANAN DIPROSES
        // Seluruh akun digabung menjadi satu
        // Menggunakan total_harga dari tabel orders
        // Termasuk QRIS dan COD
        // ==========================================

        $totalPendapatan = Order::where('status', 'diproses')
            ->sum('total_harga');

        return view('admins.orders.index', compact(
            'orders',
            'totalTransaksi',
            'menungguPembayaran',
            'diproses',
            'selesai',
            'totalPendapatan'
        ));
    }


    // ==========================================
    // DETAIL TRANSAKSI
    // ==========================================

    public function show($id)
    {
        $order = Order::with([
            'user',
            'details.produk.fotos',
            'details.varian',
        ])->findOrFail($id);

        $subtotalProduk = $order->details->sum('subtotal');

        return view('admins.orders.show', compact(
            'order',
            'subtotalProduk'
        ));
    }


    // ==========================================
    // UPDATE STATUS PESANAN
    // ==========================================

   public function updateStatus(Request $request, $id)
{
    $validated = $request->validate([
        'status' => [
            'required',
            Rule::in([
                'dikirim',
                'selesai',
            ]),
        ],
    ]);

    try {
        DB::transaction(function () use ($validated, $id) {
            $order = Order::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $statusSekarang = $order->status;
            $statusBaru = $validated['status'];

            $metodePembayaran = strtolower(
                $order->metode_pembayaran
            );

            // Urutan perubahan status pesanan
            $transisiDiizinkan = [
                'diproses' => 'dikirim',
                'dikirim' => 'selesai',
            ];

            if (
                !isset($transisiDiizinkan[$statusSekarang]) ||
                $transisiDiizinkan[$statusSekarang] !== $statusBaru
            ) {
                throw new \RuntimeException(
                    'Perubahan status pesanan tidak sesuai urutan.'
                );
            }

            $dataUpdate = [
                'status' => $statusBaru,
            ];

            // QRIS: ketika pesanan sudah diproses,
            // pembayaran dianggap berhasil dalam simulasi.
            if (
                $metodePembayaran === 'qris' &&
                in_array($statusBaru, ['dikirim', 'selesai'])
            ) {
                $dataUpdate['status_pembayaran'] = 'dibayar';
            }

            // COD: pembayaran baru dianggap berhasil
            // ketika pesanan sudah selesai.
            if (
                $metodePembayaran === 'cod' &&
                $statusBaru === 'selesai'
            ) {
                $dataUpdate['status_pembayaran'] = 'dibayar';
            }

            $order->update($dataUpdate);
        });
    } catch (\RuntimeException $e) {
        return back()->with('error', $e->getMessage());
    }

    return back()->with(
        'success',
        'Status pesanan dan pembayaran berhasil diperbarui.'
    );
}
}
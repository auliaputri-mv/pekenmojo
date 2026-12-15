<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MockGatewayWebHookController extends Controller
{
    // ==========================================
    // MEMBUAT PEMBAYARAN
    // ==========================================

    public function buatPembayaranMockGateway(Order $order)
    {
        $baseUrl = rtrim(config('services.mockgateway.url'), '/');
        $slug = config('services.mockgateway.slug');
        $apiKey = config('services.mockgateway.key');

        if (!$baseUrl || !$slug || !$apiKey) {
            throw new \RuntimeException(
                'Konfigurasi MockGateway belum lengkap.'
            );
        }

        $order->loadMissing(['details', 'user']);

        $payload = [
            'total' => (int) round((float) $order->total_harga),
            'currency' => 'IDR',
            'transaction_id' => (string) $order->id,

            'customer' => [
                'name' => $order->nama_penerima,
                'email' => $order->user->email ?? '',
            ],

            'items' => $order->details->map(function ($detail) {
                return [
                    'id' => (string) $detail->produk_id,
                    'name' => $detail->nama_produk,
                    'price' => (int) round((float) $detail->subtotal),
                ];
            })->values()->all(),
        ];

        Log::info('MockGateway payload pembayaran', [
            'order_id' => $order->id,
            'total_harga' => $order->total_harga,
            'currency' => 'IDR',
            'payload' => $payload,
        ]);

        $response = Http::timeout(30)
            ->acceptJson()
            ->withToken($apiKey)
            ->post("{$baseUrl}/{$slug}/init", $payload);

        $result = $response->json();

        Log::info('MockGateway respons init', [
            'order_id' => $order->id,
            'http_status' => $response->status(),
            'response' => $result,
        ]);

        if (!$response->successful()) {
            Log::error('MockGateway init gagal', [
                'order_id' => $order->id,
                'http_status' => $response->status(),
                'response' => $result,
            ]);

            throw new \RuntimeException(
                'MockGateway gagal membuat sesi pembayaran.'
            );
        }

        $paymentId = data_get($result, 'data.payment_id')
            ?? data_get($result, 'payment_id');

        $paymentUrl = data_get($result, 'data.payment_url')
            ?? data_get($result, 'payment_url');

        if (!$paymentId || !$paymentUrl) {
            throw new \RuntimeException(
                'Payment ID atau Payment URL tidak ditemukan.'
            );
        }

        $order->update([
            'payment_id' => $paymentId,
            'payment_url' => $paymentUrl,
            'payment_gateway_status' => 'pending',
            'status_pembayaran' => 'belum_bayar',
        ]);

        return [
            'payment_id' => $paymentId,
            'payment_url' => $paymentUrl,
        ];
    }

    // ==========================================
    // WEBHOOK MOCKGATEWAY
    // ==========================================

    public function webhook(Request $request)
    {
        $payload = $request->all();

        Log::info('MockGateway webhook diterima', [
            'payload' => $request->except([
                'api_key',
                'secret',
                'token',
                'signature',
                'authorization',
                'password',
            ]),
        ]);

        $paymentId = $payload['payment_id'] ?? null;
        $transactionId = $payload['transaction_id'] ?? null;

        if (!$paymentId) {
            return response()->json([
                'success' => false,
                'message' => 'payment_id tidak ditemukan.',
            ], 400);
        }

        $order = null;

        if ($transactionId) {
            $order = Order::whereKey($transactionId)
                ->where('metode_pembayaran', 'qris')
                ->first();
        }

        if (!$order) {
            $order = Order::where('payment_id', $paymentId)
                ->where('metode_pembayaran', 'qris')
                ->first();
        }

        if (
            !$order ||
            !$order->payment_id ||
            !hash_equals(
                (string) $order->payment_id,
                (string) $paymentId
            )
        ) {
            Log::warning('Pesanan MockGateway tidak ditemukan atau ID tidak cocok', [
                'transaction_id' => $transactionId,
                'payment_id' => $paymentId,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Pesanan atau payment_id tidak cocok.',
            ], 404);
        }

        if (in_array($order->status, ['selesai', 'dibatalkan'])) {
            return response()->json([
                'success' => true,
                'message' => 'Pesanan sudah final.',
            ]);
        }

        // ==========================================
        // VERIFIKASI KE GATEWAY
        // ==========================================

        $baseUrl = rtrim(config('services.mockgateway.url'), '/');
        $slug = config('services.mockgateway.slug');
        $apiKey = config('services.mockgateway.key');

        if (!$baseUrl || !$slug || !$apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'Konfigurasi gateway belum lengkap.',
            ], 500);
        }

        $verifyResponse = Http::timeout(20)
            ->acceptJson()
            ->withToken($apiKey)
            ->get(
                "{$baseUrl}/{$slug}/verify/" . urlencode($paymentId)
            );

        $verified = $verifyResponse->json();

        Log::info('Respons verifikasi MockGateway', [
            'order_id' => $order->id,
            'http_status' => $verifyResponse->status(),
            'response' => $verified,
        ]);

        if (!$verifyResponse->successful()) {
            return response()->json([
                'success' => false,
                'message' => 'Verifikasi pembayaran gagal.',
            ], 502);
        }

        // ==========================================
        // AMBIL DATA VERIFIKASI
        // ==========================================

        $verifiedPaymentId =
            data_get($verified, 'data.payment_id')
            ?? data_get($verified, 'payment_id')
            ?? data_get($verified, 'data.payment.id');

        $verifiedStatus = strtolower((string) (
            data_get($verified, 'data.status')
            ?? data_get($verified, 'status')
            ?? data_get($verified, 'data.payment.status')
            ?? ''
        ));

        $verifiedAmount =
            data_get($verified, 'data.amount')
            ?? data_get($verified, 'amount')
            ?? data_get($verified, 'data.payment.amount');

        $verifiedCurrency = strtoupper((string) (
            data_get($verified, 'data.currency')
            ?? data_get($verified, 'currency')
            ?? data_get($verified, 'data.payment.currency')
            ?? ''
        ));

        // ==========================================
        // VALIDASI PEMBAYARAN
        // ==========================================

        if (
            !$verifiedPaymentId ||
            !hash_equals(
                (string) $order->payment_id,
                (string) $verifiedPaymentId
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'ID pembayaran tidak cocok.',
            ], 400);
        }

        if (
            $verifiedAmount === null ||
            (int) round((float) $verifiedAmount) !==
                (int) round((float) $order->total_harga) ||
            $verifiedCurrency !== 'IDR'
        ) {
            Log::warning('Nominal atau mata uang MockGateway tidak cocok', [
                'order_id' => $order->id,
                'expected_amount' => $order->total_harga,
                'received_amount' => $verifiedAmount,
                'expected_currency' => 'IDR',
                'received_currency' => $verifiedCurrency,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Nominal atau mata uang pembayaran tidak cocok.',
            ], 400);
        }

        // ==========================================
        // PEMBAYARAN BERHASIL
        // ==========================================

        if (in_array($verifiedStatus, [
            'success',
            'succeeded',
            'paid',
            'completed',
        ])) {
            DB::transaction(function () use ($order, $verifiedStatus) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $lockedOrder->status_pembayaran !== 'dibayar' &&
                    !in_array($lockedOrder->status, [
                        'selesai',
                        'dibatalkan',
                    ])
                ) {
                    $lockedOrder->update([
                        'status_pembayaran' => 'dibayar',
                        'payment_gateway_status' => $verifiedStatus,
                        'status' => 'diproses',
                    ]);
                }
            });

            Log::info('Pembayaran MockGateway berhasil diperbarui', [
                'order_id' => $order->id,
                'payment_id' => $paymentId,
                'status' => $verifiedStatus,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil diverifikasi.',
            ]);
        }

        // ==========================================
        // PEMBAYARAN GAGAL / DIBATALKAN
        // ==========================================

        if (in_array($verifiedStatus, [
            'failed',
            'canceled',
            'cancelled',
        ])) {
            DB::transaction(function () use ($order, $verifiedStatus) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedOrder->status_pembayaran !== 'dibayar') {
                    $lockedOrder->update([
                        'status_pembayaran' => 'gagal',
                        'payment_gateway_status' => $verifiedStatus,
                    ]);
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran gagal atau dibatalkan.',
            ]);
        }

        // ==========================================
        // MASIH MENUNGGU
        // ==========================================

        if ($order->status_pembayaran !== 'dibayar') {
            $order->update([
                'payment_gateway_status' => $verifiedStatus ?: 'pending',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran masih menunggu.',
        ]);
    }
}
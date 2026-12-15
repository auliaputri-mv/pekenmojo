<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;

class MockGatewayService
{
    public function createPayment(array $data)
    {
        $url = config('services.mockgateway.url');
        $slug = config('services.mockgateway.slug');
        $key = config('services.mockgateway.key');

        $response = Http::withToken($key)
            ->acceptJson()
            ->post("{$url}/{$slug}/init", [
                'total' => $data['total'],
                'currency' => 'IDR',
                'transaction_id' => $data['transaction_id'],

                'customer' => [
                    'email' => $data['customer']['email'],
                    'name' => $data['customer']['name'],
                ],

                'items' => $data['items'],

                'redirect_url' => $data['redirect_url'],
            ]);

        $response->throw();

        return $response->json();
    }
}

<?php

namespace App\Integrations\RajaOngkir;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class PaymentService
{
    private function client(): PendingRequest
    {
        return Http::baseUrl(config('rajaongkir.payment.base_url'))
            ->withHeaders([
                'x-api-key' => config('rajaongkir.payment.api_key'),
            ])
            ->acceptJson()
            ->asJson()
            ->timeout(config('rajaongkir.timeout', 30));
    }

    public function getMethods(): array
    {
        return $this->client()
            ->get('/api/v1/user/methods')
            ->throw()
            ->json();
    }

    public function createTransaction(array $payload): array
    {
        return $this->client()
            ->post('/api/v1/user/payment/create', $payload)
            ->throw()
            ->json();
    }

    public function getStatus(string $paymentId): array
    {
        return $this->client()
            ->get("/api/v1/user/payment/status/{$paymentId}")
            ->throw()
            ->json();
    }
}

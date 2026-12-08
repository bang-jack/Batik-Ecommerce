<?php

namespace App\Integrations\RajaOngkir;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class ShippingService
{
    public const ALLOWED_TYPES = ['calculate_reguler', 'calculate_cargo'];

    private function client(): PendingRequest
    {
        return Http::baseUrl(config('rajaongkir.shipping.base_url'))
            ->withHeaders([
                'x-api-key' => config('rajaongkir.shipping.api_key'),
            ])
            ->acceptJson()
            ->asJson()
            ->timeout(config('rajaongkir.timeout', 30));
    }

    public function searchDestination(string $keyword): array
    {
        return $this->client()
            ->get('/tariff/api/v1/destination/search', [
                'keyword' => $keyword,
            ])
            ->throw()
            ->json();
    }

    public function calculatePrice(array $params): array
    {
        return $this->client()
            ->get('/tariff/api/v1/calculate', [
                'shipper_destination_id' => $params['shipper_destination_id'],
                'receiver_destination_id' => $params['receiver_destination_id'],
                'origin_pin_point' => $params['origin_pin_point'],
                'destination_pin_point' => $params['destination_pin_point'],
                'weight' => $params['weight'],
                'item_value' => $params['item_value'],
                'cod' => $params['cod'] ?? 'no',
            ])
            ->throw()
            ->json();
    }

    public function createOrder(array $payload): array
    {
        return $this->client()
            ->post('/order/api/v1/orders/store', $payload)
            ->throw()
            ->json();
    }

    public function getOrderDetail(string $orderNo): array
    {
        return $this->client()
            ->get('/order/api/v1/orders/detail', [
                'order_no' => $orderNo,
            ])
            ->throw()
            ->json();
    }

    public function cancelOrder(string $orderNo): array
    {
        return $this->client()
            ->put('/order/api/v1/orders/cancel', [
                'order_no' => $orderNo,
            ])
            ->throw()
            ->json();
    }

    public function getValidatedShippingCost(
        array $params,
        string $courier,
        string $service
    ): array {
        $response = $this->calculatePrice($params);

        $data = $response['data'] ?? [];

        // Flatten all available shipping categories.
        $options = collect(self::ALLOWED_TYPES)->flatMap(fn ($type) => $data[$type] ?? []);

        $selected = $options->first(function ($option) use (
            $courier,
            $service
        ) {
            return strtoupper($option['shipping_name'] ?? '') ===
                    strtoupper($courier)
                && strtoupper($option['service_name'] ?? '') ===
                    strtoupper($service);
        });

        if (!$selected) {
            throw ValidationException::withMessages([
                'shipping' => 'Layanan pengiriman tidak tersedia. Silakan pilih layanan lain.',
            ]);
        }

        return $selected;
    }
}

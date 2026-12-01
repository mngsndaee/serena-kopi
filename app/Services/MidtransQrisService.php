<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class MidtransQrisService
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'));
    }

    public function createQrisTransaction(Order $order): array
    {
        $midtransOrderId = $order->order_number . '-' . time();

        if (! $this->isConfigured()) {
            return [
                'is_simulation' => true,
                'midtrans_order_id' => $midtransOrderId,
                'qris_payload' => '00020101021226610014ID.CO.QRIS.WWW01189360091500000000030215SERENASCOFFEE010303UMI52045814530336054' . $order->total_amount . '5802ID5915SERENAS COFFEE6008SALATIGA6304SIMU',
                'snap_token' => null,
            ];
        }

        $isProduction = (bool) config('services.midtrans.is_production', false);
        $baseUrl = $isProduction
            ? 'https://api.midtrans.com/v2/charge'
            : 'https://api.sandbox.midtrans.com/v2/charge';

        $response = Http::withBasicAuth(config('services.midtrans.server_key'), '')
            ->acceptJson()
            ->post($baseUrl, [
                'payment_type' => 'qris',
                'transaction_details' => [
                    'order_id' => $midtransOrderId,
                    'gross_amount' => (int) $order->total_amount,
                ],
                'customer_details' => [
                    'first_name' => $order->customer_name,
                    'phone' => $order->whatsapp_number,
                ],
            ]);

        $response->throw();
        $data = $response->json();

        return [
            'is_simulation' => false,
            'midtrans_order_id' => $midtransOrderId,
            'qris_payload' => $data['qr_string'] ?? ($data['actions'][0]['url'] ?? null),
            'snap_token' => $data['token'] ?? null,
        ];
    }

    public function verifySignature(array $payload): bool
    {
        $serverKey = config('services.midtrans.server_key');

        if (blank($serverKey)) {
            return app()->environment(['local', 'testing']);
        }

        $expectedSignature = hash(
            'sha512',
            ($payload['order_id'] ?? '') .
            ($payload['status_code'] ?? '') .
            ($payload['gross_amount'] ?? '') .
            $serverKey
        );

        return hash_equals($expectedSignature, (string) ($payload['signature_key'] ?? ''));
    }
}
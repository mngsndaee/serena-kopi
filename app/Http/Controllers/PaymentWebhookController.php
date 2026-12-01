<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransQrisService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __construct(private readonly MidtransQrisService $midtransService)
    {
    }

    public function handle(Request $request): JsonResponse
    {
        $payload = $request->all();

        if (! $this->midtransService->verifySignature($payload)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $midtransOrderId = (string) ($payload['order_id'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');

        $order = Order::where('midtrans_order_id', $midtransOrderId)->first();

        if (! $order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($transactionStatus === 'capture') {
            if ($fraudStatus !== 'challenge') {
                $this->markPaid($order);
            }
        } elseif ($transactionStatus === 'settlement') {
            $this->markPaid($order);
        } elseif (in_array($transactionStatus, ['expire', 'cancel', 'deny'], true) && $order->payment_status !== 'paid') {
            $order->update([
                'payment_status' => $transactionStatus === 'expire' ? 'expired' : 'failed',
                'order_status' => 'cancelled',
            ]);
        }

        return response()->json(['message' => 'OK']);
    }

    private function markPaid(Order $order): void
    {
        if ($order->payment_status !== 'paid') {
            $order->update([
                'payment_status' => 'paid',
                'order_status' => 'processing',
                'paid_at' => $order->paid_at ?? now(),
            ]);
        }
    }
}
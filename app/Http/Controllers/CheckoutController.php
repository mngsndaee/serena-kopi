<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Services\MidtransQrisService;
use App\Services\OrderPricingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartController $cartController,
        private readonly OrderPricingService $pricingService,
        private readonly MidtransQrisService $midtransService
    ) {
    }

    public function show(Request $request): View|RedirectResponse
    {
        $cart = $this->cartController->buildCartSummary($request);

        if (empty($cart['items'])) {
            return redirect()->route('menu')->with('error', 'Keranjang masih kosong.');
        }

        return view('checkout.index', $cart);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'whatsapp_number' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'order_type' => ['required', 'in:dine_in,takeaway'],
            'payment_method' => ['required', 'in:cash,qris'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $cart = $this->cartController->buildCartSummary($request);

        if (empty($cart['items'])) {
            return redirect()->route('menu')->with('error', 'Tidak ada item untuk di-checkout.');
        }

        $order = DB::transaction(function () use ($validated, $cart) {
            $serverSubtotal = 0;
            $preparedItems = [];

            foreach ($cart['items'] as $item) {
                $menu = Menu::findOrFail($item['menu']->id);
                $qty = max(1, (int) $item['quantity']);
                $unitPrice = $this->pricingService->calculateUnitPrice($menu, $item['up_size'], $item['double_shot'], $item['variant']);
                $lineTotal = $unitPrice * $qty;
                $serverSubtotal += $lineTotal;

                $preparedItems[] = [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'variant' => $item['variant'],
                    'up_size' => $item['up_size'],
                    'double_shot' => $item['double_shot'],
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            $orderNumber = 'SC-' . now()->format('YmdHis') . '-' . random_int(100, 999);

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => trim($validated['customer_name']),
                'whatsapp_number' => preg_replace('/\s+/', '', $validated['whatsapp_number']),
                'order_type' => $validated['order_type'],
                'notes' => $validated['notes'] ?? null,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'order_status' => $validated['payment_method'] === 'cash' ? 'processing' : 'pending_payment',
                'subtotal' => $serverSubtotal,
                'total_amount' => $serverSubtotal,
            ]);

            foreach ($preparedItems as $row) {
                $order->items()->create($row);
            }

            if ($order->payment_method === 'qris') {
                $qris = $this->midtransService->createQrisTransaction($order);
                $order->update([
                    'midtrans_order_id' => $qris['midtrans_order_id'],
                    'qris_payload' => $qris['qris_payload'],
                    'snap_token' => $qris['snap_token'],
                ]);
            }

            return $order->fresh('items');
        });

        $request->session()->forget('serenas_cart');

        return redirect()->route('orders.confirmation', $order->order_number);
    }

    public function confirmation(string $orderNumber): View
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('orders.confirmation', [
            'order' => $order,
            'isSimulation' => ! $this->midtransService->isConfigured(),
        ]);
    }

    public function simulateQrisPaid(Request $request, string $orderNumber): RedirectResponse
    {
        abort_unless(app()->environment(['local', 'testing']) && ! $this->midtransService->isConfigured(), 403);

        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        if ($order->payment_method === 'qris' && $order->payment_status !== 'paid') {
            $order->update([
                'payment_status' => 'paid',
                'order_status' => 'processing',
                'paid_at' => now(),
            ]);
        }

        return redirect()->route('orders.confirmation', $order->order_number)
            ->with('status', 'Simulasi pembayaran QRIS berhasil dikonfirmasi.');
    }
}
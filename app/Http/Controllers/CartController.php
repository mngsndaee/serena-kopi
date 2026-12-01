<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Services\OrderPricingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly OrderPricingService $pricingService)
    {
    }

    public function index(Request $request): View
    {
        $cart = $this->buildCartSummary($request);

        return view('cart.index', $cart);
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
            'variant' => ['required', 'in:Hot,Cold'],
            'up_size' => ['nullable', 'boolean'],
            'double_shot' => ['nullable', 'boolean'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $menu = Menu::findOrFail($validated['menu_id']);
        $upSize = $request->boolean('up_size');
        $doubleShot = $request->boolean('double_shot');
        $quantity = (int) ($validated['quantity'] ?? 1);

        $itemKey = md5($menu->id . '|' . $validated['variant'] . '|' . ($upSize ? 1 : 0) . '|' . ($doubleShot ? 1 : 0));
        $cart = $request->session()->get('serenas_cart', []);

        if (isset($cart[$itemKey])) {
            $cart[$itemKey]['quantity'] = min(50, $cart[$itemKey]['quantity'] + $quantity);
        } else {
            $cart[$itemKey] = [
                'key' => $itemKey,
                'menu_id' => $menu->id,
                'variant' => $validated['variant'],
                'up_size' => $upSize,
                'double_shot' => $doubleShot,
                'quantity' => $quantity,
            ];
        }

        $request->session()->put('serenas_cart', $cart);

        return redirect()->route('cart.index')->with('status', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, string $itemKey): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        $cart = $request->session()->get('serenas_cart', []);

        if (isset($cart[$itemKey])) {
            if ((int) $validated['quantity'] === 0) {
                unset($cart[$itemKey]);
            } else {
                $cart[$itemKey]['quantity'] = (int) $validated['quantity'];
            }
            $request->session()->put('serenas_cart', $cart);
        }

        return redirect()->route('cart.index')->with('status', 'Jumlah item diperbarui.');
    }

    public function remove(Request $request, string $itemKey): RedirectResponse
    {
        $cart = $request->session()->get('serenas_cart', []);
        unset($cart[$itemKey]);
        $request->session()->put('serenas_cart', $cart);

        return redirect()->route('cart.index')->with('status', 'Item dihapus dari keranjang.');
    }

    public function buildCartSummary(Request $request): array
    {
        $rawCart = $request->session()->get('serenas_cart', []);
        $items = [];
        $subtotal = 0;
        $totalQuantity = 0;

        foreach ($rawCart as $key => $entry) {
            $menu = Menu::find($entry['menu_id'] ?? null);
            if (! $menu) {
                continue;
            }

            $variant = ($entry['variant'] ?? 'Hot') === 'Cold' ? 'Cold' : 'Hot';
            $upSize = (bool) ($entry['up_size'] ?? false);
            $doubleShot = (bool) ($entry['double_shot'] ?? false);
            $quantity = max(1, (int) ($entry['quantity'] ?? 1));
            $unitPrice = $this->pricingService->calculateUnitPrice($menu, $upSize, $doubleShot, $variant);
            $lineTotal = $this->pricingService->calculateLineTotal($menu, $upSize, $doubleShot, $quantity, $variant);

            $items[] = [
                'key' => $key,
                'menu' => $menu,
                'variant' => $variant,
                'up_size' => $upSize,
                'double_shot' => $doubleShot,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ];

            $subtotal += $lineTotal;
            $totalQuantity += $quantity;
        }

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'total_amount' => $subtotal,
            'total_quantity' => $totalQuantity,
        ];
    }
}
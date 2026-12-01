<?php

namespace App\Services;

use App\Models\Menu;

class OrderPricingService
{
    public const UP_SIZE_PRICE = 5000;
    public const DOUBLE_SHOT_PRICE = 6000;

    public function calculateUnitPrice(Menu $menu, bool $upSize, bool $doubleShot, string $variant = 'Hot'): int
    {
        $basePrice = $variant === 'Cold'
            ? (int) ($menu->price_cold ?? $menu->price_hot ?? $menu->price ?? 0)
            : (int) ($menu->price_hot ?? $menu->price_cold ?? $menu->price ?? 0);

        $addonPrice = ($upSize ? self::UP_SIZE_PRICE : 0) + ($doubleShot ? self::DOUBLE_SHOT_PRICE : 0);

        return $basePrice + $addonPrice;
    }

    public function calculateLineTotal(Menu $menu, bool $upSize, bool $doubleShot, int $quantity, string $variant = 'Hot'): int
    {
        return $this->calculateUnitPrice($menu, $upSize, $doubleShot, $variant) * max(1, $quantity);
    }
}
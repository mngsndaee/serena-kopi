<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Menu extends Model
{
    public const ADD_ON_CATEGORY = 'Add On';

    protected $fillable = [
        'category',
        'name',
        'price_hot',
        'price_cold',
        'description',
        'is_recommended',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_hot' => 'integer',
            'price_cold' => 'integer',
            'is_recommended' => 'boolean',
        ];
    }

    /**
     * 14000 menjadi "14K", harga kosong menjadi "-".
     */
    public static function shortPrice(?int $price): string
    {
        return $price === null ? '-' : ($price / 1000).'K';
    }

    /**
     * Foto asli di public/images/products/nama-menu.jpg, null kalau belum ada.
     */
    public function photoUrl(): ?string
    {
        $photo = 'images/products/'.Str::slug($this->name).'.jpg';

        return file_exists(public_path($photo)) ? asset($photo) : null;
    }
}
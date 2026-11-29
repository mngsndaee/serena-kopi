<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $menus = [
        // Premium Coffee
        ['category' => 'Premium Coffee', 'name' => 'Americano Manual Brew', 'price' => '13K'],
        ['category' => 'Premium Coffee', 'name' => 'Butterscotch Latte', 'price' => '16K'],
        ['category' => 'Premium Coffee', 'name' => 'Blackforest Latte', 'price' => '18K'],
        ['category' => 'Premium Coffee', 'name' => 'Bwise Sugar Boba', 'price' => '14K'],
        ['category' => 'Premium Coffee', 'name' => 'Dirty Matcha', 'price' => '16K'],
        ['category' => 'Premium Coffee', 'name' => 'Aren Brsk', 'price' => '14K'],
        ['category' => 'Premium Coffee', 'name' => 'Gold Latte', 'price' => '12K'],
        ['category' => 'Premium Coffee', 'name' => 'Dark Oreo', 'price' => '12K'],
        ['category' => 'Premium Coffee', 'name' => 'Strong Mind', 'price' => '12K'],

        // Classic Coffee
        ['category' => 'Classic Coffee', 'name' => 'Moccacino', 'price' => '10K'],
        ['category' => 'Classic Coffee', 'name' => 'Saltec Choc', 'price' => '10K'],
        ['category' => 'Classic Coffee', 'name' => 'Avocado Coffee', 'price' => '10K'],
        ['category' => 'Classic Coffee', 'name' => 'Cloud Latte', 'price' => '8K'],
        ['category' => 'Classic Coffee', 'name' => 'Golden Drip', 'price' => '8K'],
        ['category' => 'Classic Coffee', 'name' => 'Milk Cream', 'price' => '8K'],
        ['category' => 'Classic Coffee', 'name' => 'Vanilla Latte', 'price' => '8K'],
        ['category' => 'Classic Coffee', 'name' => 'Sweet Bean', 'price' => '8K'],
        ['category' => 'Classic Coffee', 'name' => 'Kopi Nera', 'price' => '5K'],

        // Non Coffee
        ['category' => 'Non Coffee', 'name' => 'Matcha Moon', 'price' => '10K'],
        ['category' => 'Non Coffee', 'name' => 'Mango Milk', 'price' => '10K'],
        ['category' => 'Non Coffee', 'name' => 'Red Velvet', 'price' => '10K'],
        ['category' => 'Non Coffee', 'name' => 'Dark Choco', 'price' => '12K'],
        ['category' => 'Non Coffee', 'name' => 'Susu Putih', 'price' => '6K'],
        ['category' => 'Non Coffee', 'name' => 'Susu Coklat', 'price' => '6K'],

        // Add On
        ['category' => 'Add On', 'name' => 'Ice Slice', 'price' => '+2K'],
        ['category' => 'Add On', 'name' => 'Double Shot', 'price' => '+4K'],
        ['category' => 'Add On', 'name' => 'Coffe Foam', 'price' => '+3K'],
        ['category' => 'Add On', 'name' => 'Brown Sugar Drizzle', 'price' => '+2K'],
    ];

    foreach ($menus as $menu) {
        \App\Models\Menu::create($menu);
    }
    }
}

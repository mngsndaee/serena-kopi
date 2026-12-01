<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Urutan: nama, harga hot, harga cold, favorit, deskripsi
        $menus = [
            'Black Coffee' => [
                ['V60 Arabica', 14000, 16000, false, 'Seduhan manual V60 dari biji Arabica, rasanya bersih dengan asam yang segar.'],
                ['V60 Robusta', 12000, 14000, false, 'Seduhan manual V60 dari biji Robusta, lebih pekat dan pahit.'],
                ['French Arabica', 12000, 14000, false, 'Arabica yang diseduh dengan french press, harum dan bertekstur penuh.'],
                ['French Robusta', 10000, 12000, false, 'Robusta french press dengan rasa tebal dan pahit yang mantap.'],
                ['Tubruk Arabica', 10000, null, false, 'Kopi tubruk tradisional dari biji Arabica yang harum.'],
                ['Tubruk Robusta', 8000, null, false, 'Kopi tubruk tradisional dari biji Robusta yang kuat.'],
                ['Kopi Nero', 5000, 6000, false, 'Kopi hitam sederhana dengan rasa pahit yang tegas.'],
            ],
            'Premium Coffee' => [
                ['Butterscotch Latte', null, 18000, true, 'Latte lembut dengan manis gurih saus butterscotch.'],
                ['Blackforest Latte', null, 16000, false, 'Latte dengan perpaduan rasa cokelat dan ceri ala blackforest.'],
                ['Dirty Matcha', 14000, 16000, false, 'Matcha creamy yang disiram espresso.'],
                ['K*appuccino', 14000, 16000, true, 'Espresso, susu, dan busa susu tebal yang lembut.'],
                ['Aren Latte', null, 16000, false, 'Latte dengan manis alami gula aren.'],
                ['Creamy Coffee', 12000, 14000, true, 'Kopi susu ekstra creamy dan lembut.'],
                ['Caramel Latte', 12000, 14000, true, 'Latte dengan sirup karamel yang manis.'],
            ],
            "Serena's Signature" => [
                ['Moccacino', 10000, 12000, false, 'Perpaduan kopi, susu, dan cokelat yang manis dan lembut, cocok untuk menemani jeda harimu.'],
                ['Salted Glow', 10000, 12000, false, 'Perpaduan karamel manis dan sentuhan asin yang menciptakan rasa gurih, lembut, dan istimewa.'],
                ['Kopi Susu Tenang', 8000, 10000, false, 'Perpaduan kopi, susu, dan karamel yang manis dan lembut, menemani harimu dengan lebih santai.'],
                ['Kopi Susu Klasik', 8000, 10000, false, 'Kopi susu dengan aroma biji kopi yang khas dan rasa yang lebih tegas, untuk menemani setiap ceritamu.'],
                ['Kopi Susu Selaras', 8000, 10000, false, 'Perpaduan manis dan pahit dengan rasa tebal, creamy, dan sedikit nuansa cokelat yang menggoda.'],
                ['Kopi Susu Vanilla', 8000, 10000, false, 'Perpaduan kopi, susu, dan aroma vanilla yang lembut, manis, dan nyaman dinikmati kapan saja.'],
                ['Kopi Susu Rumah', 5000, 6000, false, 'Kopi susu sederhana dengan rasa rumahan.'],
            ],
            Menu::ADD_ON_CATEGORY => [
                ['Up Size', 2000, 2000, false, null],
                ['Double Shot', 4000, 4000, false, null],
            ],
        ];

        foreach ($menus as $category => $items) {
            foreach ($items as [$name, $priceHot, $priceCold, $isRecommended, $description]) {
                Menu::updateOrCreate(['name' => $name], [
                    'category' => $category,
                    'price_hot' => $priceHot,
                    'price_cold' => $priceCold,
                    'is_recommended' => $isRecommended,
                    'description' => $description,
                ]);
            }
        }
    }
}
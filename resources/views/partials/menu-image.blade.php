@php
    $menuName = is_object($menu) ? ($menu->name ?? 'Menu') : (is_string($menu) ? $menu : 'Menu');

    // ID foto dari Unsplash (gratis dipakai: https://unsplash.com/license)
    $unsplashPhotos = [
        'V60 Arabica' => '1774296479035-4c6075e0c340',
        'V60 Robusta' => '1771508706219-9781c79787e9',
        'French Arabica' => '1758196305629-b65aed3c0fa0',
        'French Robusta' => '1708127368781-cd5f069a90a5',
        'Tubruk Arabica' => '1521302080334-4bebac2763a6',
        'Tubruk Robusta' => '1758221055824-7f28e5372308',
        'Kopi Nero' => '1504630083234-14187a9df0f5',
        'Butterscotch Latte' => '1778430397340-2ca8a57675b3',
        'Blackforest Latte' => '1648775948447-78c34dd56090',
        'Dirty Matcha' => '1765162007486-4ea2f744e55a',
        'K*appuccino' => '1632845407875-10b4d85e6bf8',
        'Aren Latte' => '1562447457-579fc34967fb',
        'Creamy Coffee' => '1592663527359-cf6642f54cff',
        'Caramel Latte' => '1461023058943-07fcbe16d735',
        'Moccacino' => '1542990253-0d0f5be5f0ed',
        'Salted Glow' => '1771210849472-84a07b2e793a',
        'Kopi Susu Tenang' => '1517701550927-30cf4ba1dba5',
        'Kopi Susu Klasik' => '1764298490445-6add12301888',
        'Kopi Susu Selaras' => '1778645053967-7da74634d0ac',
        'Kopi Susu Vanilla' => '1572442388796-11668a67e53d',
        'Kopi Susu Rumah' => '1781663904565-cfdf6a21a9d9',
    ];

    $unsplashId = $unsplashPhotos[$menuName] ?? '1461023058943-07fcbe16d735';

    // Foto sendiri di public/images/products/ selalu diutamakan
    $customPhoto = (is_object($menu) && method_exists($menu, 'photoUrl')) ? $menu->photoUrl() : null;
    $source = $customPhoto ?? 'https://images.unsplash.com/photo-'.$unsplashId.'?auto=format&fit=crop&w=600&h=600&q=75';
@endphp

<img src="{{ $source }}" alt="{{ $menuName }}" class="w-100 {{ $class ?? '' }}" style="aspect-ratio: 1; object-fit: cover; background-color: #f6d9c4;" loading="lazy">
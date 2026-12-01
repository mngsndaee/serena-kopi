@extends('layout.master')

@section('konten')
<style>
    .btn-check:checked + .btn-serena-outline {
        background-color: var(--serena-red);
        border-color: var(--serena-red);
        color: var(--serena-cream);
    }
    .qty-stepper {
        display: inline-flex;
        align-items: center;
        border: 1.5px solid var(--serena-red);
        border-radius: 999px;
        overflow: hidden;
        background-color: #fff;
        height: 44px;
    }
    .qty-stepper button {
        width: 40px;
        height: 100%;
        border: none;
        background: transparent;
        color: var(--serena-red);
        font-size: 1.15rem;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .qty-stepper button:hover {
        background-color: var(--serena-red);
        color: var(--serena-cream);
    }
    .qty-stepper input {
        width: 46px;
        border: none;
        text-align: center;
        font-weight: 700;
        font-size: 1rem;
        color: #2b1d16;
        background: transparent;
        outline: none;
    }
    .qty-stepper input::-webkit-inner-spin-button,
    .qty-stepper input::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
</style>
<div class="container mt-4 mb-5">
    @if($menu)
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/home" style="color: var(--serena-red); text-decoration: none;">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('menu') }}" style="color: var(--serena-red); text-decoration: none;">Menu</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $menu->name }}</li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5 mt-1">
            <!-- Gambar Produk -->
            <div class="col-lg-5">
                @include('partials.menu-image', ['menu' => $menu, 'class' => 'rounded-4 shadow'])
            </div>

            <!-- Informasi Produk -->
            <div class="col-lg-7">
                <span class="badge rounded-pill mb-3" style="background-color: var(--serena-red);">{{ $menu->category }}</span>
                @if($menu->is_recommended)
                    <span class="badge rounded-pill text-bg-warning mb-3">👍 Favorit</span>
                @endif
                <h1 class="display-5 fw-bold">{{ $menu->name }}</h1>
                <p class="text-muted" style="line-height: 1.8;">{{ $menu->description }}</p>

                <h5 class="fw-bold mt-4 mb-3">Pilih Penyajian</h5>
                <div class="d-flex flex-wrap gap-2">
                    @foreach(['Hot' => $menu->price_hot, 'Cold' => $menu->price_cold] as $temperature => $price)
                        <input type="radio" class="btn-check temperature" name="temperature" id="temperature-{{ $temperature }}" value="{{ $price }}" data-name="{{ $temperature }}" @if($price === null) disabled @endif @if($temperature === ($menu->price_hot !== null ? 'Hot' : 'Cold')) checked @endif>
                        <label class="btn btn-serena-outline" for="temperature-{{ $temperature }}">{{ $temperature }} {{ \App\Models\Menu::shortPrice($price) }}</label>
                    @endforeach
                </div>

                @if($addOns->isNotEmpty())
                    <div class="card border-0 shadow-sm mt-4" style="background-color: #fff;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Tambahan (opsional)</h5>

                            @foreach($addOns as $addOn)
                                <div class="form-check d-flex align-items-center gap-2 mb-2">
                                    <input class="form-check-input add-on mt-0" type="checkbox" id="add-on-{{ $addOn->id }}" value="{{ $addOn->price_cold }}" data-name="{{ $addOn->name }}">
                                    <label class="form-check-label d-flex justify-content-between flex-grow-1" for="add-on-{{ $addOn->id }}">
                                        <span>{{ $addOn->name }}</span>
                                        <span class="text-muted">+{{ \App\Models\Menu::shortPrice($addOn->price_cold) }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="card border-0 shadow-sm mt-4" style="background-color: #fff;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <span class="fw-bold d-block">Jumlah Pesanan</span>
                                <small class="text-muted" id="unit-price-text">Harga satuan: Rp{{ number_format($menu->price_hot ?? $menu->price_cold, 0, ',', '.') }}</small>
                            </div>
                            <div class="qty-stepper">
                                <button type="button" id="qty-minus" aria-label="Kurangi jumlah">&minus;</button>
                                <input type="number" id="qty-display" value="1" min="1" max="50" readonly>
                                <button type="button" id="qty-plus" aria-label="Tambah jumlah">+</button>
                            </div>
                        </div>

                        <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                            <span class="fs-5 fw-semibold">Total Harga</span>
                            <span class="fs-3 fw-bold" style="color: var(--serena-red);" id="total-price">Rp{{ number_format($menu->price_hot ?? $menu->price_cold, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
                    <form action="{{ route('cart.add') }}" method="POST" id="add-to-cart-form" class="m-0">
                        @csrf
                        <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                        <input type="hidden" name="variant" id="cart-variant" value="{{ $menu->price_hot !== null ? 'Hot' : 'Cold' }}">
                        <input type="hidden" name="up_size" id="cart-up-size" value="0">
                        <input type="hidden" name="double_shot" id="cart-double-shot" value="0">
                        <input type="hidden" name="quantity" id="cart-quantity" value="1">
                        <button type="submit" class="btn btn-serena px-4 py-2 fw-semibold">+ Tambah ke Keranjang</button>
                    </form>

                    <a href="https://wa.me/6289676417925" id="order-button" data-name="{{ $menu->name }}" target="_blank" rel="noopener" class="btn btn-serena-outline py-2">Pesan via WhatsApp</a>
                    <a href="{{ route('menu') }}" class="btn btn-serena-outline py-2">Kembali ke Menu</a>
                </div>
            </div>
        </div>

        <!-- Produk Lainnya -->
        @if($relatedMenus->isNotEmpty())
            <h3 class="mt-5 mb-3 fw-bold border-bottom pb-2" style="color: var(--serena-red); border-color: #d1b8a0 !important;">
                Menu Lainnya
            </h3>

            <div class="row row-cols-1 row-cols-sm-3 g-4">
                @foreach($relatedMenus as $related)
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm overflow-hidden" style="background-color: #fff;">
                            @include('partials.menu-image', ['menu' => $related])
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold">
                                    <a href="{{ route('product-detail', $related) }}" class="stretched-link text-reset text-decoration-none">{{ $related->name }}</a>
                                </h5>
                                <span class="badge rounded-pill" style="background-color: var(--serena-red);">Mulai {{ \App\Models\Menu::shortPrice($related->price_hot ?? $related->price_cold) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <script>
            const orderButton = document.getElementById('order-button');
            const temperatureInputs = document.querySelectorAll('.temperature');
            const addOnInputs = document.querySelectorAll('.add-on');
            const qtyDisplay = document.getElementById('qty-display');
            const cartQuantityInput = document.getElementById('cart-quantity');
            const qtyMinus = document.getElementById('qty-minus');
            const qtyPlus = document.getElementById('qty-plus');

            function updateOrder() {
                const temperature = document.querySelector('.temperature:checked');
                let unitPrice = Number(temperature.value);
                const selected = [];
                const checkedAddOnNames = [];

                addOnInputs.forEach((input) => {
                    if (input.checked) {
                        unitPrice += Number(input.value);
                        selected.push(input.dataset.name);
                        checkedAddOnNames.push(input.dataset.name.toLowerCase());
                    }
                });

                const qty = Math.max(1, Math.min(50, Number(qtyDisplay.value) || 1));
                qtyDisplay.value = qty;
                cartQuantityInput.value = qty;

                const total = unitPrice * qty;

                document.getElementById('cart-variant').value = temperature.dataset.name;
                document.getElementById('cart-up-size').value = checkedAddOnNames.some((n) => n.includes('up size')) ? '1' : '0';
                document.getElementById('cart-double-shot').value = checkedAddOnNames.some((n) => n.includes('double shot')) ? '1' : '0';

                const unitText = 'Rp' + unitPrice.toLocaleString('id-ID');
                const totalText = 'Rp' + total.toLocaleString('id-ID');
                document.getElementById('unit-price-text').textContent = 'Harga satuan: ' + unitText;
                document.getElementById('total-price').textContent = totalText;

                let message = 'Halo Serena, saya mau pesan ' + qty + 'x ' + orderButton.dataset.name + ' (' + temperature.dataset.name + ')';
                if (selected.length > 0) {
                    message += ' + ' + selected.join(', ');
                }
                message += '. Total: ' + totalText;

                orderButton.href = 'https://wa.me/6289676417925?text=' + encodeURIComponent(message);
            }

            qtyMinus.addEventListener('click', () => {
                const current = Number(qtyDisplay.value) || 1;
                if (current > 1) {
                    qtyDisplay.value = current - 1;
                    updateOrder();
                }
            });

            qtyPlus.addEventListener('click', () => {
                const current = Number(qtyDisplay.value) || 1;
                if (current < 50) {
                    qtyDisplay.value = current + 1;
                    updateOrder();
                }
            });

            [...temperatureInputs, ...addOnInputs].forEach((input) => input.addEventListener('change', updateOrder));
            updateOrder();
        </script>
    @else
        <!-- Tampil kalau tabel menu masih kosong -->
        <div class="text-center py-5">
            <h2 class="fw-bold">Belum Ada Menu</h2>
            <p class="text-muted">Data menu masih kosong. Jalankan <code>php artisan db:seed</code> terlebih dahulu.</p>
            <a href="/home" class="btn btn-serena">Kembali ke Home</a>
        </div>
    @endif
</div>
@endsection
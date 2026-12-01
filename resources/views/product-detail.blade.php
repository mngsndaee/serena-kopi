@extends('layout.master')

@section('konten')
<style>
    .btn-check:checked + .btn-serena-outline {
        background-color: var(--serena-red);
        border-color: var(--serena-red);
        color: var(--serena-cream);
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

                <div class="d-flex justify-content-between align-items-center my-4">
                    <span class="fs-5">Total</span>
                    <span class="fs-3 fw-bold" id="total-price">Rp{{ number_format($menu->price_hot ?? $menu->price_cold, 0, ',', '.') }}</span>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <a href="https://wa.me/6289676417925" id="order-button" data-name="{{ $menu->name }}" target="_blank" rel="noopener" class="btn btn-serena">Pesan via WhatsApp</a>
                    <a href="{{ route('menu') }}" class="btn btn-serena-outline">Kembali ke Menu</a>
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

            // Hitung ulang total dan isi pesan WhatsApp
            function updateOrder() {
                const temperature = document.querySelector('.temperature:checked');
                let total = Number(temperature.value);
                const selected = [];

                addOnInputs.forEach((input) => {
                    if (input.checked) {
                        total += Number(input.value);
                        selected.push(input.dataset.name);
                    }
                });

                const totalText = 'Rp' + total.toLocaleString('id-ID');
                document.getElementById('total-price').textContent = totalText;

                let message = 'Halo Serena, saya mau pesan ' + orderButton.dataset.name + ' (' + temperature.dataset.name + ')';
                if (selected.length > 0) {
                    message += ' + ' + selected.join(', ');
                }
                message += '. Total: ' + totalText;

                orderButton.href = 'https://wa.me/6289676417925?text=' + encodeURIComponent(message);
            }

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
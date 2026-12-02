@extends('layout.master')

@section('konten')
<section class="min-vh-100 py-5 px-3 px-sm-4">
    <div class="container" style="max-width: 960px;">
        <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom pb-4 mb-4" style="border-color: #d1b8a0 !important;">
            <div>
                <small class="text-uppercase fw-semibold" style="letter-spacing: 0.2em; color: var(--serena-red);">Serena's Coffee</small>
                <h1 class="fw-bold mt-1 mb-0">Keranjang Pesanan</h1>
            </div>
            <a href="{{ route('menu') }}" class="btn btn-serena-outline mt-2 mt-sm-0">
                &larr; Kembali ke Menu
            </a>
        </div>

        @if (session('status'))
            <div class="alert alert-success border-0 shadow-sm mb-4">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-warning border-0 shadow-sm mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if (empty($items))
            <div class="card border-0 shadow-sm text-center p-5" style="background-color: #fff; border-radius: 18px;">
                <p class="text-muted mb-4">Keranjang Anda masih kosong.</p>
                <div>
                    <a href="{{ route('menu') }}" class="btn btn-serena">Jelajahi Menu</a>
                </div>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="d-flex flex-column gap-3">
                        @foreach ($items as $item)
                            <div class="card border-0 shadow-sm p-4" style="background-color: #fff; border-radius: 16px;">
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                    <div>
                                        <h2 class="h5 fw-bold mb-1">{{ $item['menu']->name }}</h2>
                                        <p class="small text-muted mb-2">
                                            Varian: <strong style="color: var(--serena-red);">{{ $item['variant'] }}</strong>
                                            @if ($item['up_size']) &bull; Up Size (+Rp{{ number_format(\App\Services\OrderPricingService::UP_SIZE_PRICE, 0, ',', '.') }}) @endif
                                            @if ($item['double_shot']) &bull; Double Shot (+Rp{{ number_format(\App\Services\OrderPricingService::DOUBLE_SHOT_PRICE, 0, ',', '.') }}) @endif
                                        </p>
                                        <p class="small mb-0">
                                            Satuan: Rp{{ number_format($item['unit_price'], 0, ',', '.') }}
                                            &bull; Subtotal: <strong style="color: var(--serena-red);">Rp{{ number_format($item['line_total'], 0, ',', '.') }}</strong>
                                        </p>
                                    </div>

                                    <div class="d-flex align-items-center gap-2">
                                        <form action="{{ route('cart.update', $item['key']) }}" method="POST" class="d-flex align-items-center gap-2 m-0">
                                            @csrf
                                            @method('PATCH')
                                            <input
                                                type="number"
                                                name="quantity"
                                                min="1"
                                                max="50"
                                                value="{{ $item['quantity'] }}"
                                                class="form-control form-control-sm text-center"
                                                style="width: 70px;"
                                            >
                                            <button type="submit" class="btn btn-sm btn-serena-outline px-3 py-1">
                                                Ubah
                                            </button>
                                        </form>

                                        <form action="{{ route('cart.remove', $item['key']) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm p-4" style="background-color: #fff; border-radius: 16px;">
                        <h2 class="h5 fw-bold border-bottom pb-3 mb-3">Ringkasan Keranjang</h2>
                        <div class="d-flex justify-content-between small text-muted mb-2">
                            <span>Total Item</span>
                            <span>{{ $total_quantity }}</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold border-top pt-3 mb-4">
                            <span>Total Harga</span>
                            <span style="color: var(--serena-red);">Rp{{ number_format($total_amount, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('checkout.show') }}" class="btn btn-serena w-100 text-center">
                            Lanjut ke Checkout
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
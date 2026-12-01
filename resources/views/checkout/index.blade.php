@extends('layout.master')

@section('konten')
<section class="min-vh-100 py-5 px-3 px-sm-4">
    <div class="container" style="max-width: 960px;">
        <div class="border-bottom pb-4 mb-4" style="border-color: #d1b8a0 !important;">
            <small class="text-uppercase fw-semibold" style="letter-spacing: 0.2em; color: var(--serena-red);">Serena's Coffee</small>
            <h1 class="fw-bold mt-1 mb-0">Checkout &amp; Pembayaran</h1>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm mb-4">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST" class="row g-4">
            @csrf

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4" style="background-color: #fff; border-radius: 16px;">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Pelanggan</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="081234567890" required class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Tipe Pesanan</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="border rounded-3 p-3 d-flex align-items-center gap-2 w-100" style="cursor: pointer;">
                                    <input type="radio" name="order_type" value="dine_in" {{ old('order_type', 'dine_in') === 'dine_in' ? 'checked' : '' }}>
                                    <span>Dine In</span>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="border rounded-3 p-3 d-flex align-items-center gap-2 w-100" style="cursor: pointer;">
                                    <input type="radio" name="order_type" value="takeaway" {{ old('order_type') === 'takeaway' ? 'checked' : '' }}>
                                    <span>Takeaway</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Metode Pembayaran</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="border rounded-3 p-3 d-flex align-items-center gap-2 w-100" style="cursor: pointer;">
                                    <input type="radio" name="payment_method" value="qris" {{ old('payment_method', 'qris') === 'qris' ? 'checked' : '' }}>
                                    <span>QRIS (Midtrans)</span>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="border rounded-3 p-3 d-flex align-items-center gap-2 w-100" style="cursor: pointer;">
                                    <input type="radio" name="payment_method" value="cash" {{ old('payment_method') === 'cash' ? 'checked' : '' }}>
                                    <span>Cash</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="form-label fw-semibold">Catatan Pesanan (Opsional)</label>
                        <textarea name="notes" rows="3" placeholder="Contoh: less ice, gula terpisah" class="form-control">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4" style="background-color: #fff; border-radius: 16px;">
                    <h2 class="h5 fw-bold border-bottom pb-3 mb-3">Ringkasan Pembayaran</h2>
                    <div class="d-flex flex-column gap-2 small mb-3">
                        @foreach ($items as $item)
                            <div class="d-flex justify-content-between gap-2">
                                <div>
                                    <div class="fw-semibold">{{ $item['menu']->name }} &times; {{ $item['quantity'] }}</div>
                                    <div class="text-muted">
                                        {{ $item['variant'] }}
                                        @if ($item['up_size']) , Up Size @endif
                                        @if ($item['double_shot']) , Double Shot @endif
                                    </div>
                                </div>
                                <span>Rp{{ number_format($item['line_total'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-top pt-3 mb-4 d-flex justify-content-between fw-bold">
                        <span>Total Bayar</span>
                        <span style="color: var(--serena-red);">Rp{{ number_format($total_amount, 0, ',', '.') }}</span>
                    </div>

                    <button type="submit" class="btn btn-serena w-100">
                        Buat Pesanan
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
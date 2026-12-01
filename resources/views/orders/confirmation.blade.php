@extends('layout.master')

@section('konten')
<section class="min-vh-100 py-5 px-3 px-sm-4">
    <div class="container" style="max-width: 760px;">
        <div class="card border-0 shadow-sm p-4 p-md-5" style="background-color: #fff; border-radius: 18px;">
            <div class="border-bottom pb-4 mb-4">
                <small class="text-uppercase fw-semibold" style="letter-spacing: 0.2em; color: var(--serena-red);">Konfirmasi Pesanan</small>
                <h1 class="h3 fw-bold mt-1 mb-1">Nomor Pesanan: <span style="color: var(--serena-red);">{{ $order->order_number }}</span></h1>
                <p class="small text-muted mb-0">
                    Status Pesanan: <strong>{{ strtoupper($order->order_status) }}</strong>
                    &bull; Status Pembayaran: <strong id="payment-status-badge" style="color: var(--serena-red);">{{ strtoupper($order->payment_status) }}</strong>
                </p>
            </div>

            <div id="payment-success-notif" class="alert alert-success border-0 mb-4 {{ $order->payment_status === 'paid' || session('status') ? '' : 'd-none' }}">
                Pembayaran telah berhasil.
            </div>

            <div class="row g-3 small bg-light rounded-3 p-3 mb-4">
                <div class="col-sm-6"><span class="text-muted">Nama:</span> <strong>{{ $order->customer_name }}</strong></div>
                <div class="col-sm-6"><span class="text-muted">WhatsApp:</span> <strong>{{ $order->whatsapp_number }}</strong></div>
                <div class="col-sm-6"><span class="text-muted">Tipe:</span> <strong>{{ $order->order_type === 'dine_in' ? 'Dine In' : 'Takeaway' }}</strong></div>
                <div class="col-sm-6"><span class="text-muted">Pembayaran:</span> <strong class="text-uppercase">{{ $order->payment_method }}</strong></div>
                @if ($order->notes)
                    <div class="col-12"><span class="text-muted">Catatan:</span> {{ $order->notes }}</div>
                @endif
            </div>

            @if ($order->payment_method === 'qris')
                <div class="border rounded-3 p-4 mb-4 text-center" style="border-color: var(--serena-red) !important; background-color: #fff8f5;">
                    <div class="mb-3 text-start">
                        <h2 class="h6 fw-bold mb-0" style="color: var(--serena-red);">Scan QRIS Serena's Coffee</h2>
                    </div>

                    <div class="d-inline-block bg-white p-3 rounded-3 border shadow-sm mb-3">
                        <svg id="qris-canvas" width="180" height="180" viewBox="0 0 180 180" xmlns="http://www.w3.org/2000/svg"></svg>
                        <div class="small fw-bold mt-1">QRIS &bull; {{ $order->order_number }}</div>
                        <div class="small text-muted">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</div>
                    </div>

                    @if ($order->payment_status !== 'paid')
                        <div class="mt-2">
                            <form action="{{ route('orders.simulate_qris_paid', $order->order_number) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-serena px-4 py-2">
                                    Konfirmasi Pembayaran Berhasil
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @endif

            <div class="border-top border-bottom py-3 mb-4">
                @foreach ($order->items as $item)
                    <div class="d-flex justify-content-between align-items-center py-2 small">
                        <div>
                            <div class="fw-semibold">{{ $item->menu_name }} &times; {{ $item->quantity }}</div>
                            <div class="text-muted">
                                {{ $item->variant }}
                                @if ($item->up_size) &bull; Up Size @endif
                                @if ($item->double_shot) &bull; Double Shot @endif
                            </div>
                        </div>
                        <span class="fw-semibold">Rp{{ number_format($item->line_total, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-between align-items-center fs-5 fw-bold mb-4">
                <span>Total Transaksi</span>
                <span style="color: var(--serena-red);">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>

            <a href="{{ route('menu') }}" class="btn btn-serena-outline">Kembali ke Menu</a>
        </div>
    </div>
</section>

<script>
    (function () {
        const svg = document.getElementById('qris-canvas');
        if (svg) {
            const seedText = @json(($order->qris_payload ?? '') . $order->order_number . $order->total_amount);
            let hash = 2166136261;
            for (let i = 0; i < seedText.length; i++) {
                hash ^= seedText.charCodeAt(i);
                hash = Math.imul(hash, 16777619);
            }

            const cells = 21;
            const size = 7;
            const offset = 16;
            let rects = '<rect width="180" height="180" fill="#ffffff"/>';

            const isFinder = (r, c) =>
                (r < 7 && c < 7) ||
                (r < 7 && c >= cells - 7) ||
                (r >= cells - 7 && c < 7);

            const drawFinder = (startR, startC) => {
                for (let r = 0; r < 7; r++) {
                    for (let c = 0; c < 7; c++) {
                        const isBorder = r === 0 || r === 6 || c === 0 || c === 6;
                        const isCenter = r >= 2 && r <= 4 && c >= 2 && c <= 4;
                        if (isBorder || isCenter) {
                            rects += `<rect x="${offset + (startC + c) * size}" y="${offset + (startR + r) * size}" width="${size}" height="${size}" fill="#111111"/>`;
                        }
                    }
                }
            };

            drawFinder(0, 0);
            drawFinder(0, cells - 7);
            drawFinder(cells - 7, 0);

            for (let r = 0; r < cells; r++) {
                for (let c = 0; c < cells; c++) {
                    if (isFinder(r, c)) continue;
                    hash = (Math.imul(hash, 1664525) + 1013904223) >>> 0;
                    if ((hash & 1) === 1) {
                        rects += `<rect x="${offset + c * size}" y="${offset + r * size}" width="${size}" height="${size}" fill="#111111"/>`;
                    }
                }
            }

            svg.innerHTML = rects;
        }
    })();
</script>
@endsection
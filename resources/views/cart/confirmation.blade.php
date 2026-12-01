@extends('layout.master')

@section('content')
<section class="min-h-screen bg-[#0d0b0a] text-[#f5efe6] py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto rounded-2xl border border-stone-800 bg-[#14110f] p-8 space-y-6">
        <div class="border-b border-stone-800 pb-5">
            <p class="text-xs uppercase tracking-[0.25em] text-amber-400/80">Konfirmasi Pesanan</p>
            <h1 class="text-2xl font-semibold mt-1">Nomor Pesanan: <span class="text-amber-400">{{ $order->order_number }}</span></h1>
            <p class="text-sm text-stone-400 mt-1">
                Status Pesanan: <span class="font-medium text-stone-200">{{ strtoupper($order->order_status) }}</span>
                &bull; Status Pembayaran: <span class="font-medium text-amber-300">{{ strtoupper($order->payment_status) }}</span>
            </p>
        </div>

        @if (session('status'))
            <div class="rounded-lg border border-emerald-500/30 bg-emerald-950/40 px-4 py-3 text-sm text-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm bg-[#0d0b0a] rounded-xl p-4 border border-stone-800/80">
            <div><span class="text-stone-400">Nama:</span> <span class="font-medium">{{ $order->customer_name }}</span></div>
            <div><span class="text-stone-400">WhatsApp:</span> <span class="font-medium">{{ $order->whatsapp_number }}</span></div>
            <div><span class="text-stone-400">Tipe:</span> <span class="font-medium">{{ $order->order_type === 'dine_in' ? 'Dine In' : 'Takeaway' }}</span></div>
            <div><span class="text-stone-400">Pembayaran:</span> <span class="font-medium uppercase">{{ $order->payment_method }}</span></div>
            @if ($order->notes)
                <div class="sm:col-span-2"><span class="text-stone-400">Catatan:</span> {{ $order->notes }}</div>
            @endif
        </div>

        @if ($order->payment_method === 'qris' && $order->payment_status !== 'paid')
            <div class="rounded-xl border border-amber-500/30 bg-amber-500/5 p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-amber-300">Pembayaran QRIS</h2>
                    @if ($isSimulation)
                        <span class="text-xs rounded bg-amber-500/20 px-2.5 py-1 text-amber-200">Mode Simulasi Development</span>
                    @endif
                </div>
                <p class="text-xs text-stone-400 break-all">Payload / Ref: {{ $order->qris_payload }}</p>
                @if ($isSimulation)
                    <form action="{{ route('orders.simulate_qris_paid', $order->order_number) }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-lg bg-amber-500 px-4 py-2 text-xs font-semibold text-stone-950 hover:bg-amber-400 transition">
                            Simulasikan Pembayaran QRIS Berhasil
                        </button>
                    </form>
                @endif
            </div>
        @endif

        <div class="divide-y divide-stone-800 border-t border-b border-stone-800">
            @foreach ($order->items as $item)
                <div class="py-3 flex justify-between items-center text-sm">
                    <div>
                        <p class="font-medium">{{ $item->menu_name }} &times; {{ $item->quantity }}</p>
                        <p class="text-xs text-stone-400">
                            {{ $item->variant }}
                            @if ($item->up_size) &bull; Up Size @endif
                            @if ($item->double_shot) &bull; Double Shot @endif
                        </p>
                    </div>
                    <span>Rp{{ number_format($item->line_total, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>

        <div class="flex justify-between items-center text-lg font-semibold">
            <span>Total Transaksi</span>
            <span class="text-amber-400">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>

        <div class="pt-2">
            <a href="{{ route('menu') }}" class="inline-block rounded-lg border border-stone-700 px-5 py-2.5 text-sm text-stone-200 hover:border-amber-400 hover:text-amber-400 transition">
                Kembali ke Menu
            </a>
        </div>
    </div>
</section>
@endsection
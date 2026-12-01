@extends('layout.master')

@section('konten')
<style>
    .serena-menu-card {
        transition: transform 0.22s ease, box-shadow 0.22s ease;
        border-radius: 14px;
    }
    .serena-menu-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.14) !important;
    }
</style>

@php
    $subtitles = [
        'Black Coffee' => 'Jika kamu suka yang pahiitt',
        'Premium Coffee' => 'Jika kamu pecinta kopi sejati',
        "Serena's Signature" => 'Jika kamu pecinta Serena Kopi dan suka kopi lembut',
    ];
@endphp
<div class="container mt-4 mb-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/home" style="color: var(--serena-red); text-decoration: none;">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Menu</li>
        </ol>
    </nav>

    <div class="text-center my-4">
        <h2 class="display-5 fw-bold">Our Menu</h2>
        <p class="text-muted">Pilih racikan kopi favoritmu.</p>
    </div>

    @foreach($menus as $category => $items)
        @if($category !== \App\Models\Menu::ADD_ON_CATEGORY)
            <section id="{{ \Illuminate\Support\Str::slug($category) }}" style="scroll-margin-top: 110px;">
                <div class="mt-5 mb-3 border-bottom pb-2" style="border-color: #d1b8a0 !important;">
                    <h3 class="fw-bold mb-1" style="color: var(--serena-red);">{{ $category }}</h3>
                    <small class="text-muted">{{ $subtitles[$category] ?? '' }}</small>
                </div>

                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
                    @foreach($items as $item)
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm overflow-hidden serena-menu-card" style="background-color: #fff;">
                                @include('partials.menu-image', ['menu' => $item])
                                <div class="card-body">
                                    @if($item->is_recommended)
                                        <span class="badge text-bg-warning mb-2">👍 Favorit</span>
                                    @endif
                                    <h5 class="card-title fs-6 fw-semibold">
                                        <a href="{{ route('product-detail', $item) }}" class="stretched-link text-reset text-decoration-none">{{ $item->name }}</a>
                                    </h5>
                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="badge rounded-pill" style="background-color: var(--serena-red);">Hot {{ \App\Models\Menu::shortPrice($item->price_hot) }}</span>
                                        <span class="badge rounded-pill" style="background-color: var(--serena-red);">Cold {{ \App\Models\Menu::shortPrice($item->price_cold) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @else
            <div class="card border-0 shadow-sm text-center mt-5" style="background-color: #fff;">
                <div class="card-body">
                    <h5 class="fw-bold" style="color: var(--serena-red);">Add On+</h5>
                    @foreach($items as $item)
                        <span class="mx-2">{{ $item->name }} <strong>+{{ \App\Models\Menu::shortPrice($item->price_cold) }}</strong></span>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
</div>
@endsection
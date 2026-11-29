@extends('layout.master')

@section('konten')
<div class="container mt-4 mb-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/" style="color: var(--serena-red); text-decoration: none;">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Menu</li>
        </ol>
    </nav>

    <div class="text-center my-4">
        <h2 class="display-5 fw-bold" style="font-family: 'Playfair Display', serif;">Our Menu</h2>
        <p class="text-muted">Pilih racikan kopi dan minuman favoritmu.</p>
    </div>

    @foreach($menus as $category => $items)
        <h3 class="mt-5 mb-3 fw-bold border-bottom pb-2" style="color: var(--serena-red); border-color: #d1b8a0 !important;">
            {{ $category }}
        </h3>
        
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($items as $item)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm" style="background-color: #fff;">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 fw-semibold">{{ $item->name }}</h5>
                            <span class="badge rounded-pill" style="background-color: var(--serena-red); font-size: 1rem;">{{ $item->price }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach
</div>
@endsection
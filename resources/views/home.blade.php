@extends('layout.master')

@section('konten')
    <!-- 1. CAROUSEL (Hero Section) -->
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://images.unsplash.com/photo-1497935586351-b67a49e012bf?q=80&w=1920&auto=format&fit=crop" class="d-block w-100" style="height: 70vh; object-fit: cover; filter: brightness(0.6);" alt="Coffee 1">
                <div class="carousel-caption d-none d-md-block text-start">
                    <h1 class="display-4 fw-bold">Awali Harimu dengan Semangat</h1>
                    <p class="fs-5">Secangkir kopi berkualitas dari biji pilihan.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=1920&auto=format&fit=crop" class="d-block w-100" style="height: 70vh; object-fit: cover; filter: brightness(0.6);" alt="Coffee 2">
                <div class="carousel-caption d-none d-md-block text-start">
                    <h1 class="display-4 fw-bold">Ngopi dulu sebelum nugas!</h1>
                    <p class="fs-5">Jadi teman baikmu saat nugas berat!</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=1920&auto=format&fit=crop" class="d-block w-100" style="height: 70vh; object-fit: cover; filter: brightness(0.6);" alt="Coffee 3">
                <div class="carousel-caption d-none d-md-block text-start">
                    <h1 class="display-4 fw-bold">Racikan Rasa yang Tak Terlupakan</h1>
                    <p class="fs-5">Diseduh dengan hati oleh barista profesional kami.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- 2. Welcome Section -->
    <div class="container my-5 py-4">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?q=80&w=800&auto=format&fit=crop" class="img-fluid rounded-4 shadow-lg" alt="Barista Serena">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h6 class="fw-bold mb-2" style="color: var(--serena-red); letter-spacing: 2px;">SELAMAT DATANG</h6>
                <h2 class="display-5 fw-bold mb-3">Halo, Warga Serena!</h2>
                <p class="lead text-muted mb-4">Kami senang kamu mampir ke Serena. Di sini, kami percaya bahwa secangkir kopi bukan sekadar minuman, melainkan alasan untuk berhenti sejenak, bercerita, dan menikmati momen.</p>
                <a href="/menu" class="btn btn-serena">Lihat Menu Kami</a>
            </div>
        </div>
    </div>

    <!-- 3. BRAND STORY  -->
    <div class="py-5" style="background-color: #fff;">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h6 class="fw-bold mb-2" style="color: var(--serena-red); letter-spacing: 2px;">CERITA KAMI</h6>
                <h2 class="display-5 fw-bold">Brand Story Serena</h2>
                <div class="mx-auto mt-3" style="width: 80px; height: 3px; background-color: var(--serena-red);"></div>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <p class="fs-5 text-muted mb-4" style="line-height: 1.8;">
                        Serena Kopi lahir dari keyakinan sederhana bahwa menikmati kopi tidak harus identik dengan rasa pahit pekat dan kadar kafein tinggi, terutama bagi mahasiswa dan orang muda yang ingin menikmati kopi tanpa rasa cemas. Nama <strong>Serena</strong> dipilih untuk merepresentasikan suasana tenang, ringan, dan menenangkan yang ingin dihadirkan dalam setiap cangkir kopi yang ramah di lambung namun tetap nikmat dan berkualitas. 
                    </p>
                    <p class="fs-5 text-muted mb-4" style="line-height: 1.8;">
                        Berawal dari usaha kecil yang dikelola secara mandiri, Serena Kopi tumbuh dengan semangat menghadirkan kopi terjangkau yang tetap berkualitas, karena kopi bukan sekadar minuman melainkan bagian dari gaya hidup—teman belajar, bekerja, dan bersantai. Kini Serena Kopi melangkah lebih jauh dengan menghadirkan website sebagai rumah digitalnya, agar pelanggan dapat mengenal produk dan menikmati Serena Kopi kapan saja dan di mana saja.</p>
                    <p class="fst-italic fw-bold fs-5" style="color: var(--serena-red);">
                        "Siapa bilang kopi gak bisa lembut?"
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
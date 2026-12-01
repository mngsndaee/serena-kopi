@extends('layout.master')

@section('konten')
<div class="container mt-4 mb-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/home" style="color: var(--serena-red); text-decoration: none;">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">About</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="text-center my-4">
        <h2 class="display-5 fw-bold" style="font-family: 'Playfair Display', serif;">Tentang Serena</h2>
        <div class="mx-auto mt-3 mb-4" style="width: 80px; height: 3px; background-color: var(--serena-red);"></div>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-lg-8 text-center">
            <h4 class="fw-bold mb-3" style="color: var(--serena-red);">Sejarah Kami</h4>
            <p class="fs-5 text-muted mb-4" style="line-height: 1.8;">
                <strong>Serena Kopi</strong> didirikan pada 20 Mei 2025 di Jalan Kemiri Barat No. 43 oleh Alan Harmentus Tamalagi, berawal dari sisa tabungan pemilik dan tambahan modal orang tua. Awalnya kedai ini hanya buka hingga sore dengan 5 menu, namun seiring permintaan pelanggan, menu non-kopi dan jam operasional malam ditambahkan. Kini Serena Kopi terus berkembang dan menargetkan mahasiswa serta konsumen yang menyukai kopi ringan.
            </p>

            <h4 class="fw-bold mb-3 mt-5" style="color: var(--serena-red);">Branding & Filosofi</h4>
            <p class="fs-5 text-muted mb-4" style="line-height: 1.8;">
                Dengan tagline <strong>Kopi Ringan, Hati Tenang</strong>, Serena Kopi memposisikan diri sebagai kedai kopi yang menghadirkan kopi ringan berkafein rendah dengan harga bersahabat bagi mahasiswa dan konsumen muda. Nama "Serena" merepresentasikan suasana tenang, ringan, dan menenangkan, dengan filosofi bahwa menikmati kopi tidak harus identik dengan rasa pahit pekat dan kadar kafein tinggi            </p>
        </div>
    </div>

    <div class="row justify-content-center g-4">
        <!-- Jam Buka -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm h-100" style="background-color: #fff;">
                <div class="card-body text-center p-4">
                    <h5 class="fw-bold mb-3" style="color: var(--serena-red);">Jam Operasional</h5>
                    <p class="mb-1"><strong>Senin - Jumat</strong></p>
                    <p class="text-muted">10.00 - 23.59 WIB</p>
                    <hr>
                    <p class="mb-1"><strong>Sabtu - Minggu</strong></p>
                    <p class="text-muted">18.00 - 23.59 WIB</p>
                </div>
            </div>
        </div>

        <!-- Alamat -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm h-100" style="background-color: #fff;">
                <div class="card-body text-center p-4">
                    <h5 class="fw-bold mb-3" style="color: var(--serena-red);">Lokasi Kami</h5>
                    <p class="text-muted mt-3">
                        Jalan Kemiri Barat No.43, <br>
                        Salatiga, Kec. Sidorejo, <br>
                        Kota Salatiga, Jawa Tengah 50711
                    </p>
                    <a href="https://maps.google.com/?q=Jalan+Kemiri+Barat+No.43+Salatiga" target="_blank" class="btn btn-serena-outline mt-3 btn-sm">Buka di Google Maps</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
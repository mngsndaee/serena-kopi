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
            <!-- Sejarah Usaha -->
            <h4 class="fw-bold mb-3" style="color: var(--serena-red);">Sejarah Kami</h4>
            <p class="fs-5 text-muted mb-4" style="line-height: 1.8;">
                Berdiri pada tahun <strong>2025</strong>, Serena lahir dari sebuah kecintaan mendalam terhadap kopi Nusantara. Berawal dari keinginan untuk menyajikan secangkir kopi berkualitas dengan suasana yang hangat, kami memulai perjalanan ini. Hingga kini, Serena terus berkomitmen untuk menyeduh setiap cangkir dengan penuh ketelitian, menghubungkan para petani kopi lokal dengan para penikmat kopi di kota ini.
            </p>

            <!-- Branding Usaha -->
            <h4 class="fw-bold mb-3 mt-5" style="color: var(--serena-red);">Branding & Filosofi</h4>
            <p class="fs-5 text-muted mb-4" style="line-height: 1.8;">
                Nama <strong>Serena</strong> dipilih untuk merepresentasikan ketenangan dan kedamaian. Kami percaya bahwa menikmati kopi bukan hanya tentang rasa, tetapi juga tentang jeda dari hiruk-pikuk kesibukan. Nuansa merah bata dan krem yang kami gunakan mencerminkan kehangatan, keakraban, dan energi yang membangkitkan semangat.
            </p>
        </div>
    </div>

    <div class="row justify-content-center g-4">
        <!-- Jam Buka -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm h-100" style="background-color: #fff;">
                <div class="card-body text-center p-4">
                    <h5 class="fw-bold mb-3" style="color: var(--serena-red);">Jam Operasional</h5>
                    <p class="mb-1"><strong>Senin - Jumat</strong></p>
                    <p class="text-muted">08.00 - 22.00 WIB</p>
                    <hr>
                    <p class="mb-1"><strong>Sabtu - Minggu</strong></p>
                    <p class="text-muted">09.00 - 23.00 WIB</p>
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
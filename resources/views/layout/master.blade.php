<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serena Coffee</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --serena-red: #E42217;
            --serena-cream: #FFEBCD;
        }

        body {
            background-color: var(--serena-cream);
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        h1, h2, h3, .navbar-brand {
            font-family: 'Playfair Display', serif;
        }

        /* Navbar Custom */
        .navbar-serena {
            background-color: var(--serena-red);
            border-bottom: 3px solid #c91a12;
        }

        .navbar-serena .navbar-brand,
        .navbar-serena .nav-link {
            color: var(--serena-cream) !important;
            font-weight: 500;
            transition: 0.3s;
        }

        .navbar-serena .nav-link:hover {
            color: #fff !important;
            transform: translateY(-2px);
        }

        /* Tombol Custom */
        .btn-serena {
            background-color: var(--serena-red);
            color: var(--serena-cream);
            border: 2px solid var(--serena-red);
            border-radius: 50px;
            padding: 10px 30px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-serena:hover {
            background-color: transparent;
            color: var(--serena-red);
        }

        .btn-serena-outline {
            background-color: transparent;
            color: var(--serena-red);
            border: 2px solid var(--serena-red);
            border-radius: 50px;
            padding: 10px 30px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-serena-outline:hover {
            background-color: var(--serena-red);
            color: var(--serena-cream);
        }

        .btn-serena-nav {
            background-color: var(--serena-cream);
            color: var(--serena-red);
            border: 2px solid var(--serena-cream);
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-serena-nav:hover {
            background-color: transparent;
            color: var(--serena-cream);
        }

        @media (min-width: 992px) {
            .navbar-nav .dropdown:hover .dropdown-menu {
                display: block;
                margin-top: 0;
            }
        }

        .navbar-serena .dropdown-menu {
            background-color: var(--serena-red) !important;
            border: 1px solid #c91a12 !important;
            border-radius: 0 !important;
            margin-top: 0 !important;
            top: 100% !important;
            left: 0;
            padding: 0;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .navbar-serena .nav-item.dropdown {
            position: relative;
        }

        .navbar-serena .dropdown-item {
            color: var(--serena-cream) !important;
            padding: 12px 20px;
            border-bottom: 1px solid rgba(255, 235, 205, 0.2);
            font-weight: 500;
        }

        .navbar-serena .dropdown-item:last-child {
            border-bottom: none;
        }

        .navbar-serena .dropdown-item:hover,
        .navbar-serena .dropdown-item:focus {
            background-color: #fff !important;
            color: var(--serena-red) !important;
        }
    </style>
</head>
<body>
    @php
        $cartCount = collect(session('serenas_cart', []))->sum(fn ($item) => (int) ($item['quantity'] ?? 1));
    @endphp

    <!-- NAVBAR START -->
    <nav class="navbar navbar-expand-lg navbar-serena sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fs-2 fw-bold me-0" href="/home">Serena</a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="filter: invert(100%);"></span>
            </button>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="navbarNav" aria-labelledby="navbarNavLabel" style="background-color: var(--serena-cream);">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title fw-bold" id="navbarNavLabel" style="color: var(--serena-red);">Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>

                <div class="offcanvas-body d-flex flex-column flex-lg-row align-items-center justify-content-between w-100">
                    <ul class="navbar-nav ms-lg-5 gap-2 gap-lg-4 mb-3 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active fw-semibold" aria-current="page" href="/home">Home</a>
                        </li>

                        <li class="nav-item dropdown d-flex align-items-center gap-1">
                            <a class="nav-link fw-semibold pe-0" href="/menu">Menu</a>
                            <a class="nav-link fw-semibold dropdown-toggle px-1" href="#" id="menuDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Buka kategori menu"></a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="menuDropdown">
                                <li><a class="dropdown-item fw-medium py-2" href="/menu#black-coffee">Black Coffee</a></li>
                                <li><a class="dropdown-item fw-medium py-2" href="/menu#premium-coffee">Premium Coffee</a></li>
                                <li><a class="dropdown-item fw-medium py-2" href="/menu#serenas-signature">Serena's Signature</a></li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link fw-semibold" href="/about">About</a>
                        </li>
                    </ul>

                    <div class="d-none d-lg-flex align-items-center gap-2">
                        <a href="{{ route('cart.index') }}" class="btn-serena-nav">
                            Keranjang <span class="badge rounded-pill bg-danger">{{ $cartCount }}</span>
                        </a>
                        <a href="/menu" class="btn btn-serena-outline" style="color: var(--serena-cream); border-color: var(--serena-cream);">Pesan Sekarang</a>
                    </div>

                    <div class="d-lg-none w-100 mt-3 d-grid gap-2">
                        <a href="{{ route('cart.index') }}" class="btn btn-serena">
                            Keranjang ({{ $cartCount }})
                        </a>
                        <a href="/menu" class="btn btn-serena-outline">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <!-- NAVBAR END -->

    <!-- MAIN CONTENT -->
    <main>
        @yield('konten')
    </main>

    <!-- FOOTER -->
    <footer class="pt-5 pb-4 mt-5" style="background-color: var(--serena-red); color: var(--serena-cream);">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6">
                    <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif;">Serena</h3>
                    <p class="mb-2">Berdiri sejak tahun <strong>2025</strong>.</p>
                    <p class="text-white-50 small">Menyajikan secangkir kebahagiaan dan kehangatan dari biji kopi pilihan.</p>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h5 class="fw-bold mb-3">Lokasi Kami</h5>
                    <p class="mb-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-geo-alt-fill me-2" viewBox="0 0 16 16">
                            <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                        </svg>
                        Jalan Kemiri Barat No.43, Salatiga, Kec. Sidorejo, Kota Salatiga, Jawa Tengah 50711
                    </p>
                </div>

                <div class="col-lg-4 col-md-12">
                    <h5 class="fw-bold mb-3">Hubungi Kami</h5>
                    <p class="mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-whatsapp me-2" viewBox="0 0 16 16">
                            <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
                        </svg>
                        089676417925
                    </p>

                    <p class="mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-instagram me-2" viewBox="0 0 16 16">
                            <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/>
                        </svg>
                        @serena_kopi
                    </p>

                    <p class="mb-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-tiktok me-2" viewBox="0 0 16 16">
                            <path d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3V0Z"/>
                        </svg>
                        @serenacoffee.id
                    </p>
                </div>
            </div>

            <hr class="mt-4 mb-3" style="border-color: rgba(255, 235, 205, 0.3);">

            <div class="text-center small">
                <p class="mb-0">&copy; 2026 Serena Coffee Shop. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
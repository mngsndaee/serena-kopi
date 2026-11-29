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
    </style>
</head>
<body>

    <!-- NAVBAR START -->
    <nav class="navbar navbar-expand-lg navbar-serena sticky-top">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand fs-3" href="/">Serena</a>

            <!-- Toggle Button untuk Mobile -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="filter: invert(100%);"></span>
            </button>

            <!-- Navbar Content (Offcanvas di Mobile, Normal di Desktop) -->
            <div class="offcanvas offcanvas-end" tabindex="-1" id="navbarNav" aria-labelledby="navbarNavLabel" style="background-color: var(--serena-cream);">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title fw-bold" id="navbarNavLabel" style="color: var(--serena-red);">Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="/">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/menu">Menu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/about">About</a>
                        </li>
                    </ul>
                    
                    <!-- Tombol Pesan / CTA -->
                    <a href="/menu" class="btn btn-serena-outline d-none d-lg-block">Pesan Sekarang</a>
                    <a href="/menu" class="btn btn-serena-outline d-lg-none w-100 mt-3">Pesan Sekarang</a>
                </div>
            </div>
        </div>
    </nav>
    <!-- NAVBAR END -->

    <!-- MAIN CONTENT -->
    <main>
        @yield('konten')
    </main>

    <!-- FOOTER (Tambahan agar aplikasi terasa utuh) -->
    <footer class="text-center py-4 mt-5" style="background-color: var(--serena-red); color: var(--serena-cream);">
        <div class="container">
            <p class="mb-0">&copy; 2026 Serena Coffee Shop. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
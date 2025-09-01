<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Portal Berita') }}</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg" style="background-color:#3E3F29;">
        <div class="container">
            <a class="navbar-brand fw-bold text-light" href="{{ url('/') }}">Portal Berita</a>
            <button class="navbar-toggler text-light" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link text-light" href="{{ url('/') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="{{ route('public.profile') }}">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="{{ url('auth.login') }}">Login</a></li>
                    <a href="{{ route('public.search') }}" class="nav-link" style="color:#BCA88D;">
                        <i class="bi bi-search" style="font-size: 1.2rem;"></i>
                    </a>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-center" style="background-color:#3E3F29; color:#F1F0E4;">
        <div class="container">
            <p class="mb-0">© {{ date('Y') }} <span style="color:#BCA88D;">Portal Berita</span>. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html, body {
    height: 100%;
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: #ffffffff; 
    color: #3E3F29; 
}

body {
    display: flex;
    flex-direction: column;
}

main {
    flex: 1;
    padding: 20px;
}

.badge {
    font-size: 0.75rem;
    padding: 0.4em 0.6em;
    border-radius: 8px;
    background-color: #BCA88D;
    color: #3E3F29;
    font-weight: 600;
}

.card:hover img {
    filter: brightness(90%);
    transition: 0.3s ease;
}

.no-scrollbar {
    overflow-x: auto;     
    white-space: nowrap;
    -ms-overflow-style: none !important;  
    scrollbar-width: none !important;     
}
.no-scrollbar::-webkit-scrollbar { display: none !important; }

.no-underline { text-decoration: none; }

.category-link {
    text-decoration: none;
    color: #7D8D86;
    padding: 4px 10px;
    border-radius: 4px;
    font-weight: 500;
    transition: 0.3s;
}

.category-link:hover {
    background-color: #BCA88D;
    color: #3E3F29;
}

.category-link.active {
    font-weight: bold;
    color: #3E3F29;
    border-bottom: 2px solid #BCA88D;
}

.btn-back {
    background: #3E3F29 ;
    border: none;
    border-radius: 8px;
    color: #F1F0E4;
    font-weight: bold;
    transition: 0.3s;
    padding: 10px;
}

.btn-back:hover {
    background: #BCA88D;
    color: #3E3F29 ;
}
</style>

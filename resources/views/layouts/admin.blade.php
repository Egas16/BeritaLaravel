<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Warna Tema Baru */
        :root {
            --primary-color: #3E3F29;   /* hijau gelap */
            --secondary-color: #F1F0E4; /* krem */
            --accent-color: #BCA88D;    /* coklat muda */
            --neutral-color: #7D8D86;   /* abu hijau */
        }

        body {
            background-color: var(--secondary-color);
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background-color: var(--primary-color) !important;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .navbar .nav-link, .navbar-brand {
            color: var(--secondary-color) !important;
        }
        .navbar .nav-link:hover {
            color: var(--accent-color) !important;
        }

        .admin-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .admin-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        .admin-title {
            font-weight: 700;
            font-size: 1.5rem;
            border-left: 4px solid var(--primary-color);
            padding-left: 10px;
            margin-bottom: 20px;
            color: var(--primary-color);
        }

        /* Tabel */
        .table-admin {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
        .table-admin thead {
            background-color: var(--primary-color);
            color: white;
        }
        .table-admin th {
            padding: 12px;
            font-weight: 600;
        }
        .table-admin td {
            padding: 10px;
            vertical-align: middle;
        }

        /* Tombol */
        .btn-admin {
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
            border: none;
        }
        .btn-admin:hover {
            background-color: var(--neutral-color);
        }

        .btn-info {
            background-color: var(--accent-color);
            border: none;
            color: white;
        }
        .btn-info:hover {
            background-color: var(--neutral-color);
        }

        .btn-warning {
            background-color: #FFD580;
            border: none;
        }
        .btn-warning:hover {
            background-color: #e6b566;
        }

        .btn-danger {
            background-color: #D76C82;
            border: none;
        }
        .btn-danger:hover {
            background-color: #B03052;
        }
        
        .btn-back {
            background: #3E3F29 ;
            border: none;
            border-radius: 8px;
            color: #F1F0E4;
            transition: 0.3s;
            padding: 10px;
        }

        .btn-back:hover {
            background: #7D8D86;
            color: #3E3F29 ;
        }

        .btn-add {
            background: #BCA88D;
            border: none;
            border-radius: 8px;
            color: #3E3F29;
            transition: 0.3s;
            padding: 10px;
        }

        .btn-add:hover {
            background: #7D8D86;
            color: #F1F0E4;
        }
    </style>
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Admin Panel</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a></li>
                    <form method="POST" action="{{ url('/logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link nav-link">Logout</button>
                    </form>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <div class="container-fluid mt-4">
        @yield('content')
    </div>
</body>
</html>

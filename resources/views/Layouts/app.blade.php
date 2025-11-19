<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Toko Saya</title>
    <style>
        /* === GLOBAL STYLE === */
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f9; margin: 0; padding-bottom: 50px; }
        
        /* === NAVBAR STYLE === */
        nav {
            background-color: #343a40; /* Warna Gelap */
            padding: 15px 10%; /* Padding kiri kanan 10% agar sejajar container */
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .nav-brand { color: white; font-size: 20px; font-weight: bold; text-decoration: none; }
        .nav-links a { color: #ddd; text-decoration: none; margin-left: 20px; font-size: 14px; transition: 0.3s; }
        .nav-links a:hover { color: white; }

        /* === CONTAINER STYLE === */
        .container {
            width: 80%; margin: 30px auto; background: #fff; padding: 30px;
            border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        /* === FORM & TABLE STYLE (Gabungan dari sebelumnya) === */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #f8f9fa; }
        
        input[type=text], input[type=number], textarea {
            width: 100%; padding: 10px; margin: 5px 0 20px 0;
            border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }

        /* === TOMBOL === */
        .btn { padding: 8px 15px; border-radius: 4px; text-decoration: none; color: white; border: none; cursor: pointer; font-size: 14px; }
        .btn-primary { background-color: #007bff; }
        .btn-success { background-color: #28a745; }
        .btn-warning { background-color: #ffc107; color: #333; }
        .btn-danger { background-color: #dc3545; }
        .btn:hover { opacity: 0.8; }
        .btn-tabel {
            color: White;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <nav>
        <a href="/products" class="nav-brand">☕ Kafe Koding</a>
        <div>
            <a href="/products" class="btn-tabel">Minuman</a>
            |
        <a href="/foods" class="btn-tabel">Makanan</a>
        </div>
        <div class="nav-links">
            

            @guest
                <a href="/login" style="background: #28a745; padding: 5px 10px; border-radius: 4px; color: white;">Login</a>
            @endguest

            @auth
                <span style="color: #bbb; margin-right: 10px;">Halo, {{ Auth::user()->name }}</span>
                
                <form action="/logout" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" style="background: transparent; border: 1px solid #dc3545; color: #dc3545; padding: 5px 10px; border-radius: 4px; cursor: pointer;">Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin-top: 10px; }
        button:hover { background: #218838; }
        .link { text-align: center; margin-top: 15px; display: block; color: #007bff; text-decoration: none; font-size: 14px; }
        .error { color: red; font-size: 12px; margin-bottom: 10px; }
    </style>
</head>
<body>

    <div class="login-card">
        <h2>Daftar Akun</h2>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/register" method="POST">
            @csrf
            
            <label>Nama Lengkap</label>
            <input type="text" name="name" required placeholder="Nama Anda">

            <label>Email</label>
            <input type="email" name="email" required placeholder="email@contoh.com">

            <label>Password</label>
            <input type="password" name="password" required placeholder="Minimal 6 karakter">

            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required placeholder="Ulangi password">

            <button type="submit">Daftar Sekarang</button>
        </form>

        <a href="/login" class="link">Sudah punya akun? Login disini</a>
    </div>

</body>
</html>
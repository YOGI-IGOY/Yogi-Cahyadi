<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Aplikasi</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
        .error { color: red; font-size: 14px; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>

    <div class="login-card">
        <h2>WELCOME TO KAFE KODING</h2>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first('email') }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <label>Email</label>
            <input type="email" name="email" required placeholder="admin@example.com">

            <label>Password</label>
            <input type="password" name="password" required placeholder="password">
            
            <button type="submit">Masuk</button>
        </form>
        
    <div style="text-align: center; margin-top: 15px;">
        <span style="font-size: 14px; color: #666;">Belum punya akun?</span>
        <a href="/register" style="color: #007bff; text-decoration: none; font-size: 14px;">Daftar disini</a>
    </div>
    </div>
    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <style>
        body { background: #f4f3f1; display:flex; align-items:center; justify-content:center; height:100vh; font-family:Poppins; }
        .box { background:white; padding:40px; border-radius:12px; width:340px; text-align:center; box-shadow:0 5px 20px rgba(0,0,0,0.1); }
        h2 { color:#2d554b; }
        input { width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc; }
        button { background:#2d554b; color:white; padding:10px; border:none; border-radius:6px; cursor:pointer; width:100%; }
        a { display:block; margin-top:10px; color:#2d554b; text-decoration:none; }
    </style>
</head>
<body>
<div class="box">
    <h2>🔐 Login Admin</h2>
    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif
    <form method="POST" action="/login">
        @csrf
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Masuk</button>
    </form>
    <a href="/">⬅️ Kembali</a>
</div>
</body>
</html>

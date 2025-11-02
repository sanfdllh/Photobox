<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login User - Photobox</title>
    <style>
        body {
            background-color: #f4f3f1;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }
        h2 {
            color: #2d554b;
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-bottom: 15px;
        }
        button {
            background-color: #2d554b;
            color: white;
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background-color: #20463a;
        }
        .error {
            color: #c0392b;
            font-size: 0.9em;
            margin-bottom: 10px;
        }
        a {
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
            color: #2d554b;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>👤 Login User</h2>

        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ url('/user/login') }}">
            @csrf
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Masuk</button>
        </form>

        <a href="{{ url('/') }}">⬅️ Kembali ke Beranda</a>
    </div>
</body>
</html>

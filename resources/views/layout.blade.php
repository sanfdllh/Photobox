<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Photobox Self-Service' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0d1117;
            color: #fff;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        header {
            background: #161b22;
            padding: 15px 0;
            font-size: 20px;
            font-weight: bold;
            border-bottom: 1px solid #30363d;
        }
        .content {
            padding: 30px;
        }
        a.button {
            background: #238636;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 8px;
            display: inline-block;
            margin-top: 20px;
        }
        a.button:hover {
            background: #2ea043;
        }
        video, canvas {
            border-radius: 10px;
            box-shadow: 0 0 10px #000;
        }
        button {
            background: #238636;
            color: white;
            border: none;
            padding: 10px 20px;
            margin: 10px;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover {
            background: #2ea043;
        }
    </style>
</head>
<body>
    <header>📸 Photobox Self-Service</header>
    <div class="content">
        @yield('content')
    </div>
</body>
</html>

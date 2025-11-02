<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Template Baru - Photobox</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f5f3ef;
            font-family: 'Poppins', sans-serif;
            color: #333;
            text-align: center;
            margin: 0;
            padding: 50px;
        }
        h1 {
            color: #2f6e63;
        }
        form {
            background: white;
            display: inline-block;
            padding: 25px 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-top: 30px;
        }
        input[type="file"] {
            border: 1px solid #ccc;
            padding: 8px;
            border-radius: 6px;
            width: 100%;
        }
        button {
            background-color: #2f6e63;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 15px;
        }
        button:hover {
            background-color: #388f80;
        }
        a {
            display: block;
            margin-top: 20px;
            color: #2f6e63;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
   <h2>🖼️ Upload Template Tema Baru</h2>
<form method="POST" action="#" enctype="multipart/form-data">
    @csrf
    <input type="file" name="template">
    <button type="submit">Upload</button>
</form>
<a href="/admin/dashboard">⬅️ Kembali</a>
<a href="{{ url('/admin/dashboard') }}">⬅️ Kembali ke Dashboard</a>
</body>
</html>
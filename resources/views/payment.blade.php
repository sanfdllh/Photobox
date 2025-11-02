<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Photobox</title>
    <style>
        body {
            background-color: #f4f3f1;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 { color: #2d554b; margin-bottom: 10px; }
        p { color: #555; }
        button {
            background-color: #2d554b;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover { background-color: #1f4137; }
        a {
            display: inline-block;
            margin-top: 15px;
            color: #2d554b;
            text-decoration: none;
        }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h2>💳 Pembayaran</h2>
        <p>Silakan lakukan pembayaran sebesar <strong>Rp10.000</strong> untuk mencetak foto Anda.</p>
        <button onclick="alert('✅ Pembayaran berhasil! Foto Anda sedang dicetak...')">Bayar Sekarang</button>
        <br><br>
        <a href="/capture">⬅️ Kembali ke Halaman Capture</a>
    </div>
</body>
</html>

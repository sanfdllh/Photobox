<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Statistik Penggunaan - Photobox</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background-color: #f5f3ef;
            font-family: 'Poppins', sans-serif;
            text-align: center;
            margin: 0;
            padding: 40px;
        }
        h1 {
            color: #2f6e63;
        }
        .chart-container {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 25px;
            width: 600px;
            max-width: 90%;
            margin: 40px auto;
        }
        a {
            color: #2f6e63;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h1>📊 Statistik Penggunaan</h1>
    <div class="chart-container">
        <canvas id="usageChart"></canvas>
    </div>
    <a href="{{ url('/') }}">⬅️ Kembali ke Beranda</a>

    <script>
        const ctx = document.getElementById('usageChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
                datasets: [{
                    label: 'Jumlah Pengguna',
                    data: [5, 8, 6, 9, 12, 15, 10],
                    backgroundColor: '#2f6e63'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
</body>
</html>

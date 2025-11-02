<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photobox Capture</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            background-color: #1e2329;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            text-align: center;
            padding: 20px;
        }
        h1 { margin-bottom: 15px; }
        .container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 30px;
            flex-wrap: wrap;
        }
        video, canvas, .result {
            width: 400px;
            height: 300px;
            border-radius: 12px;
            background: #000;
            box-shadow: 0 0 10px rgba(255,255,255,0.3);
        }
        button {
            background: #00b386;
            border: none;
            color: white;
            padding: 10px 20px;
            margin: 6px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }
        button:hover:not(:disabled) { background: #01946f; }
        button:disabled { background: #777; cursor: not-allowed; }
        label.upload-btn {
            background: #0066cc;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        .right-side {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
        .gallery {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }
        .gallery img {
            width: 180px;
            height: 130px;
            border-radius: 8px;
            border: 2px solid #00b386;
            object-fit: cover;
        }
        a {
            color: #fff;
            text-decoration: none;
            margin-top: 10px;
            display: inline-block;
        }
        a:hover { color: #00b386; }
        #limitNotice {
            color: #ff6666;
            font-weight: bold;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    <h1>📸 Photobox Capture</h1>

    <div class="container">
        <!-- KAMERA -->
        <div class="camera">
            <video id="video" autoplay playsinline></video>
            <canvas id="canvas" style="display:none;"></canvas>
            <div class="controls">
                <button id="snap">📸 Capture</button>
                <label for="templateUpload" class="upload-btn">🖼️ Gunakan Template</label>
                <input type="file" id="templateUpload" accept="image/*">
                <div id="limitNotice"></div>
            </div>
        </div>

        <!-- HASIL FOTO -->
        <div class="right-side">
            <div class="gallery" id="gallery"></div>
            <button id="upload" disabled>📧 Kirim ke Gmail</button>
            <button id="print" disabled>🖨️ Cetak</button>
            <button id="reset" disabled>🔄 Reset Foto</button>
            <a href="{{ url('/') }}">🏠 Kembali ke Beranda</a>
        </div>
    </div>

    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const snap = document.getElementById('snap');
        const upload = document.getElementById('upload');
        const print = document.getElementById('print');
        const reset = document.getElementById('reset');
        const gallery = document.getElementById('gallery');
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const limitNotice = document.getElementById('limitNotice');

        let capturedPhotos = [];

        // Aktifkan kamera
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(stream => video.srcObject = stream)
            .catch(err => alert("Gagal mengakses kamera: " + err));

        // Tombol Capture
        snap.onclick = () => {
            if (capturedPhotos.length >= 4) {
                limitNotice.innerText = "⚠️ Anda sudah mencapai batas maksimal 4 foto!";
                snap.disabled = true;
                return;
            }

            const ctx = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            const dataURL = canvas.toDataURL('image/png');
            capturedPhotos.push(dataURL);

            // Tampilkan hasil foto di galeri
            const img = document.createElement('img');
            img.src = dataURL;
            gallery.appendChild(img);

            // Aktifkan tombol upload, print, reset
            upload.disabled = false;
            print.disabled = false;
            reset.disabled = false;

            if (capturedPhotos.length === 4) {
                limitNotice.innerText = "✅ Anda sudah mengambil 4 foto (maksimal).";
                snap.disabled = true;
            } else {
                limitNotice.innerText = `📷 Foto ke-${capturedPhotos.length} berhasil diambil.`;
            }
        };

        // Upload ke Gmail (mengambil foto terakhir)
        upload.onclick = async () => {
            if (capturedPhotos.length === 0) return alert('Ambil foto dulu!');
            const response = await fetch('/send-photo', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ image: capturedPhotos[capturedPhotos.length - 1] })
            });
            const data = await response.json();
            alert(data.message);
        };

        // Tombol cetak → menuju halaman payment
        print.onclick = () => {
            window.location.href = "/payment";
        };

        // Tombol Reset Foto
        reset.onclick = () => {
            if (confirm("Yakin ingin menghapus semua hasil foto?")) {
                capturedPhotos = [];
                gallery.innerHTML = "";
                limitNotice.innerText = "";
                snap.disabled = false;
                upload.disabled = true;
                print.disabled = true;
                reset.disabled = true;
            }
        };
    </script>

</body>
</html>

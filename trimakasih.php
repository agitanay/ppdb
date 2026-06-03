<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Riyadhul Ulum</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #c4fcb9;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            text-align: center;
        }

        .success-icon {
            font-size: 60px;
            color: #2ecc71;
            margin-bottom: 15px;
        }

        h1 {
            color: #2c3e50;
            font-size: 24px;
            margin-bottom: 10px;
        }

        p.ucapan {
            color: #7f8c8d;
            font-size: 16px;
            margin-bottom: 30px;
            padding: 0 10px;
        }

        .btn-kembali {
            display: inline-block;
            background-color: #34db5e;
            color: #fff;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            transition: background 0.3s;
            margin-bottom: 40px;
            box-shadow: 0 4px 6px rgba(52, 152, 219, 0.2);
        }
        .btn-kembali:hover {
            background-color: #6ab929;
        }

        .gallery-title {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            padding: 10px;
        }

        .gallery-item {
            overflow: hidden;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            background: #eee;
            aspect-ratio: 4 / 3; 
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover; 
            transition: transform 0.3s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.08);
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            .container {
                padding: 20px 15px;
            }
            h1 {
                font-size: 20px;
            }
            p.ucapan {
                font-size: 14px;
            }
            .gallery-grid {
                grid-template-columns: repeat(2, 1fr); 
                gap: 10px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="success-icon">✓</div>
        
        <h1>Pendaftaran Anda Telah Selesai!</h1>
        
        <p class="ucapan">
            Terima kasih telah melakukan pengisian data PPDB di <strong>SMK Riyadhul Ulum Ujungbatu</strong>.<br> 
            Data Anda telah aman tersimpan di dalam sistem kami. Silakan tunggu informasi selanjutnya dari pihak panitia melalui nomor WhatsApp yang telah Anda daftarkan.
        </p>

        <a href="index.php" class="btn-kembali">Kembali ke Halaman Utama</a>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin-bottom: 30px;">

        <h3 class="gallery-title">Dokumentasi</h3>
        
        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="gambar/rpl.jpg" alt="Fasilitas Lab RPL">
            </div>
            <div class="gallery-item">
                <img src="gambar/tsm.jpg" alt="Bengkel Otomotif TSM">
            </div>
            <div class="gallery-item">
                <img src="gambar/tb.jpg" alt="Ruang Praktik Tata Busana">
            </div>
            <div class="gallery-item">
                <img src="gambar/rusun.png" alt="Gedung Sekolah SMK">
            </div>
        </div>
    </div>

</body>
</html>
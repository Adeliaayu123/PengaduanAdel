<!DOCTYPE html>
<html>
<head>
    <title>Detail Pengaduan - Sistem Pengaduan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #cce7ff, #e6f2ff);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 123, 255, 0.2);
        }

        h2 {
            color: #3399ff;
            text-align: center;
            margin-bottom: 20px;
        }

        a.back {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #3399ff;
            font-weight: bold;
        }

        a.back:hover {
            text-decoration: underline;
        }

        .detail p {
            margin-bottom: 12px;
            font-size: 16px;
        }

        .detail b {
            color: #1a8cff;
        }

        .foto {
            margin-top: 20px;
            text-align: center;
        }

        .foto img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,123,255,0.2);
        }

        .tanggapan {
            background: #e6f2ff;
            border-left: 4px solid #3399ff;
            padding: 15px;
            margin-top: 20px;
            border-radius: 8px;
            font-style: italic;
        }

        .no-tanggapan {
            color: gray;
            font-style: italic;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Detail Pengaduan</h2>

    <a href="/siswa/pengaduan" class="back">&larr; Kembali</a>
    <hr>

    <div class="detail">
        <p><b>Judul:</b> {{ $pengaduan->judul }}</p>
        <p><b>Kategori:</b> {{ $pengaduan->kategori }}</p>
        <p><b>Lokasi:</b> {{ $pengaduan->lokasi }}</p>
        <p><b>Deskripsi:</b> {{ $pengaduan->deskripsi }}</p>
        <p><b>Status:</b> {{ ucfirst($pengaduan->status) }}</p>
    </div>

    <div class="foto">
        @if($pengaduan->foto)
            <img src="{{ asset('uploads/'.$pengaduan->foto) }}" alt="Foto Pengaduan">
        @else
            <p class="no-foto">Tidak ada foto</p>
        @endif
    </div>

    <div class="tanggapan">
        <b>Tanggapan Admin:</b><br>
        @if($pengaduan->tanggapan_admin)
            {{ $pengaduan->tanggapan_admin }}
        @else
            <span class="no-tanggapan">Belum ada tanggapan dari admin</span>
        @endif
    </div>
</div>

</body>
</html>

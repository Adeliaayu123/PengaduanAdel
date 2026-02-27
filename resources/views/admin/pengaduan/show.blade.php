<!DOCTYPE html>
<html>
<head>
    <title>Admin - Detail Pengaduan</title>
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

        .form-update {
            margin-top: 25px;
        }

        .form-update label {
            font-weight: bold;
            color: #3399ff;
        }

        .form-update select, 
        .form-update textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .form-update button {
            padding: 10px 20px;
            background: #3399ff;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .form-update button:hover {
            background: #1a8cff;
        }

        .success-msg {
            color: green;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Admin - Detail Pengaduan</h2>

    <a href="/admin/pengaduan" class="back">&larr; Kembali</a>

    @if(session('success'))
        <p class="success-msg">{{ session('success') }}</p>
    @endif

    <div class="detail">
        <p><b>Nama Siswa:</b> {{ $pengaduan->user->name }}</p>
        <p><b>Judul:</b> {{ $pengaduan->judul }}</p>
        <p><b>Status:</b> {{ ucfirst($pengaduan->status) }}</p>
        <p><b>Deskripsi:</b> {{ $pengaduan->deskripsi }}</p>
    </div>

    @if($pengaduan->foto)
        <div class="foto">
            <img src="{{ asset('uploads/'.$pengaduan->foto) }}" alt="Foto Pengaduan">
        </div>
    @endif

    <div class="form-update">
        <form method="POST" action="/admin/pengaduan/update/{{ $pengaduan->id }}">
            @csrf
            <label>Status</label>
            <select name="status">
                <option value="menunggu" {{ $pengaduan->status=='menunggu'?'selected':'' }}>Menunggu</option>
                <option value="diproses" {{ $pengaduan->status=='diproses'?'selected':'' }}>Diproses</option>
                <option value="selesai" {{ $pengaduan->status=='selesai'?'selected':'' }}>Selesai</option>
                <option value="ditolak" {{ $pengaduan->status=='ditolak'?'selected':'' }}>Ditolak</option>
            </select>

            <label>Tanggapan Admin</label>
            <textarea name="tanggapan_admin" rows="5">{{ $pengaduan->tanggapan_admin }}</textarea>

            <button type="submit">Simpan</button>
        </form>
    </div>
</div>

</body>
</html>

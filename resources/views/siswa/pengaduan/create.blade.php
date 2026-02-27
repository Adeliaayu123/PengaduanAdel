<!DOCTYPE html>
<html>
<head>
    <title>Form Pengaduan - Sistem Pengaduan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #cce7ff, #e6f2ff);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            width: 500px;
            box-shadow: 0 15px 35px rgba(0, 123, 255, 0.2);
        }

        h2 {
            color: #3399ff;
            text-align: center;
            margin-bottom: 25px;
        }

        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        textarea,
        select,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #b3daff;
            font-size: 14px;
        }

        select {
            background-color: #ffffff;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        input[type="text"]:focus,
        textarea:focus,
        select:focus {
            border-color: #3399ff;
            box-shadow: 0 0 5px #99ccff;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            background: #3399ff;
            color: white;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #1a8cff;
        }

        a {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #3399ff;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Pengaduan</h2>

    <a href="/siswa/pengaduan">&larr; Kembali</a>
    <hr>

    {{-- Alert pesan sukses / error --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/siswa/pengaduan/store" enctype="multipart/form-data">
        @csrf

        <label>Judul</label>
        <input type="text" name="judul" placeholder="Judul pengaduan" value="{{ old('judul') }}" required>

        <label>Kategori</label>
        <select name="kategori" required>
            <option value="" disabled selected>Pilih Kategori</option>
            <option value="Kebersihan" {{ old('kategori')=='Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
            <option value="Fasilitas" {{ old('kategori')=='Fasilitas' ? 'selected' : '' }}>Fasilitas</option>
            <option value="Guru" {{ old('kategori')=='Guru' ? 'selected' : '' }}>Guru</option>
            <option value="Lainnya" {{ old('kategori')=='Lainnya' ? 'selected' : '' }}>Lainnya</option>
        </select>

        <label>Lokasi</label>
        <input type="text" name="lokasi" placeholder="Lokasi kejadian" value="{{ old('lokasi') }}" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" placeholder="Tuliskan deskripsi pengaduan" required>{{ old('deskripsi') }}</textarea>

        <label>Foto</label>
        <input type="file" name="foto" accept="image/*">

        <button type="submit">Kirim</button>
    </form>
</div>

</body>
</html>

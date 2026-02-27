<!DOCTYPE html>
<html>
<head>
    <title>Admin - Data Pengaduan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #cce7ff, #e6f2ff);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 123, 255, 0.2);
        }

        h2 {
            color: #3399ff;
            margin-bottom: 20px;
            text-align: center;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .top-bar form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        input, select {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            padding: 8px 15px;
            background: #3399ff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #1a8cff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background: #e6f2ff;
            color: #3399ff;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #e0f0ff;
        }

        img {
            max-width: 80px;
            border-radius: 6px;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            color: white;
            font-size: 13px;
            font-weight: bold;
        }

        .badge-menunggu { background: #ffc107; color:black; }
        .badge-proses { background: #17a2b8; }
        .badge-selesai { background: #28a745; }
        .badge-ditolak { background: #dc3545; }

        .action a {
            text-decoration: none;
            color: #3399ff;
            font-weight: bold;
        }

        .action a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Admin - Data Pengaduan</h2>

    <div style="text-align:right; margin-bottom:10px;">
        Login sebagai: <b>{{ session('user_name') }}</b> |
        <a href="/logout">Logout</a>
    </div>

    <div class="top-bar">
        <form method="GET">
            <input type="text" name="search" placeholder="Cari judul..." value="{{ request('search') }}">

            <select name="status">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status')=='menunggu'?'selected':'' }}>Menunggu</option>
                <option value="proses" {{ request('status')=='proses'?'selected':'' }}>Proses</option>
                <option value="selesai" {{ request('status')=='selesai'?'selected':'' }}>Selesai</option>
                <option value="ditolak" {{ request('status')=='ditolak'?'selected':'' }}>Ditolak</option>
            </select>

            <button type="submit">Filter</button>
        </form>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Judul</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>

        @forelse($data as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->user->name }}</td>
            <td>{{ $item->judul }}</td>
            <td>{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y') }}</td>
            <td>
                @if($item->status == 'menunggu')
                    <span class="badge badge-menunggu">Menunggu</span>
                @elseif($item->status == 'proses')
                    <span class="badge badge-proses">Proses</span>
                @elseif($item->status == 'selesai')
                    <span class="badge badge-selesai">Selesai</span>
                @elseif($item->status == 'ditolak')
                    <span class="badge badge-ditolak">Ditolak</span>
                @endif
            </td>
            <td>
                @if($item->foto)
                    <img src="{{ asset('uploads/'.$item->foto) }}">
                @else
                    -
                @endif
            </td>
            <td class="action">
                <a href="/admin/pengaduan/{{ $item->id }}">Detail</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="text-align:center;">Belum ada data pengaduan</td>
        </tr>
        @endforelse

    </table>

</div>

</body>
</html>
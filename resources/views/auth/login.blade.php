<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistem Pengaduan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #cce7ff, #e6f2ff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            width: 380px;
            box-shadow: 0 15px 35px rgba(0, 123, 255, 0.2);
            text-align: center;
        }

        h2 {
            color: #3399ff;
            margin-bottom: 25px;
        }

        .role-selection {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .role-card {
            width: 48%;
            padding: 18px;
            border-radius: 10px;
            cursor: pointer;
            border: 2px solid #cce7ff;
            transition: all 0.3s ease;
            background: #f2f9ff;
        }

        .role-card:hover {
            background: #d9efff;
            border-color: #66b3ff;
        }

        .role-card.active {
            background: #cce7ff;
            border-color: #3399ff;
            transform: scale(1.05);
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #b3daff;
            outline: none;
        }

        input:focus {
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

        .error { color: red; margin-bottom: 10px; }
        .success { color: green; margin-bottom: 10px; }

        a {
            display: block;
            margin-top: 15px;
            text-decoration: none;
            color: #3399ff;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Login Sistem Pengaduan</h2>

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <form method="POST" action="/login">
        @csrf

        <div class="role-selection">
            <div class="role-card" onclick="selectRole('siswa')" id="siswaCard">
                👤<br><strong>Siswa</strong>
            </div>
            <div class="role-card" onclick="selectRole('admin')" id="adminCard">
                🛠<br><strong>Admin</strong>
            </div>
        </div>

        <input type="hidden" name="role" id="roleInput">

        <input type="email" name="email" placeholder="Masukkan Email" required>
        <input type="password" name="password" placeholder="Masukkan Password" required>

        <button type="submit">Login</button>
    </form>

    <a href="/register">Register Siswa</a>
</div>

<script>
    function selectRole(role) {
        document.getElementById('roleInput').value = role;

        document.getElementById('siswaCard').classList.remove('active');
        document.getElementById('adminCard').classList.remove('active');

        if(role === 'siswa') {
            document.getElementById('siswaCard').classList.add('active');
        } else {
            document.getElementById('adminCard').classList.add('active');
        }
    }
</script>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — Janji Bali</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--forest:#173d35;--forest2:#244f43;--gold:#c69a53;--cream:#fbf7ee;--ink:#26352f;--muted:#69766d;--terra:#a85f45;--border:#e5dcc9}
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;background:var(--cream);color:var(--ink);font-family:'DM Sans',sans-serif;display:grid;place-items:center;padding:24px}
        .card{width:min(430px,100%);background:#fffdf8;border:1px solid var(--border);padding:38px 34px;box-shadow:0 20px 50px rgba(23,61,53,.08);border-radius:6px}
        .brand{display:flex;align-items:center;gap:12px;color:var(--forest);font-weight:700;letter-spacing:.08em;margin-bottom:22px;text-decoration:none}
        .brand-mark{width:38px;height:38px;border:1px solid var(--gold);border-radius:50%;display:grid;place-items:center;color:var(--gold);font-family:Georgia;font-size:20px}
        h1{font-family:'Cormorant Garamond',serif;font-size:36px;line-height:1.05;color:var(--forest);margin:0 0 8px}
        .sub{font-size:13px;color:var(--muted);margin:0 0 26px;line-height:1.6}
        label{display:block;font-size:12px;font-weight:600;color:var(--forest);margin-bottom:6px}
        input[type=email],input[type=password]{width:100%;padding:12px 14px;border:1px solid #d8ceb9;border-radius:4px;background:#fff;font:inherit;font-size:14px;color:var(--ink);margin-bottom:16px}
        input:focus{outline:none;border-color:var(--forest)}
        .remember{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted);margin-bottom:22px;cursor:pointer}
        .btn{width:100%;border:0;border-radius:4px;padding:13px 20px;background:var(--forest);color:#fff;font:inherit;font-weight:600;font-size:14px;cursor:pointer;transition:.2s}
        .btn:hover{background:var(--terra)}
        .err{background:#fdf2ef;border:1px solid #e7b9ac;color:#8c3d27;padding:10px 12px;border-radius:4px;font-size:13px;margin-bottom:16px}
        .back{display:inline-block;margin-top:18px;font-size:12px;color:var(--muted);text-decoration:none}
        .back:hover{color:var(--terra)}
    </style>
</head>
<body>
    <div class="card">
        <a class="brand" href="{{ url('/') }}">
            <span class="brand-mark">✺</span>
            <span>JANJI BALI</span>
        </a>
        <h1>Dashboard Admin</h1>
        <p class="sub">Masuk untuk mengelola undangan digital, upload foto galeri, daftar tamu, dan ucapan RSVP.</p>

        @if ($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@janjibali.id">

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required placeholder="••••••••">

            <label class="remember">
                <input type="checkbox" name="remember" value="1"> Ingat saya
            </label>

            <button class="btn" type="submit">Masuk ke Dashboard</button>
        </form>

        <a class="back" href="{{ url('/') }}">← Kembali ke Beranda</a>
    </div>
</body>
</html>

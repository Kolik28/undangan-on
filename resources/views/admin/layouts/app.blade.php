<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') — Janji Bali</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --forest:#173d35;--forest2:#244f43;--gold:#c69a53;--cream:#fbf7ee;--paper:#fffdf8;
            --ink:#26352f;--muted:#69766d;--terra:#a85f45;--border:#e7dfcf;--danger:#b43c2f;
        }
        *{box-sizing:border-box}
        html{scroll-behavior:smooth;-webkit-font-smoothing:antialiased}
        body{margin:0;background:var(--cream);color:var(--ink);font-family:'DM Sans',sans-serif;font-size:14px}
        .btn,.nav-link,.stat-card,.card{transition:all .25s cubic-bezier(.22,1,.36,1)}
        .stat-card:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(23,61,53,.06)}
        @keyframes fadeUp{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:none}}
        .content{animation:fadeUp .35s cubic-bezier(.22,1,.36,1)}
        a{color:inherit;text-decoration:none}
        .layout{display:grid;grid-template-columns:250px 1fr;min-height:100vh}
        .sidebar{background:var(--forest);color:#e9efe9;padding:24px 18px;display:flex;flex-direction:column;justify-content:space-between;position:sticky;top:0;height:100vh}
        .brand{display:flex;align-items:center;gap:11px;color:#fff;font-weight:700;letter-spacing:.08em;padding:4px 8px 24px;border-bottom:1px solid rgba(198,154,83,.28)}
        .brand-mark{width:34px;height:34px;border:1px solid var(--gold);border-radius:50%;display:grid;place-items:center;color:var(--gold);font-family:Georgia;font-size:18px;flex-shrink:0}
        .nav-group{margin-top:20px;display:flex;flex-direction:column;gap:4px}
        .nav-label{font-size:10px;letter-spacing:.18em;text-transform:uppercase;color:#a8b8ae;padding:10px 10px 4px}
        .nav-link{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:5px;color:#dbe4dc;font-size:13px;font-weight:500;transition:.15s}
        .nav-link:hover{background:rgba(255,255,255,.08);color:#fff}
        .nav-link.active{background:var(--gold);color:#142d27;font-weight:700}
        .sidebar-footer{border-top:1px solid rgba(255,255,255,.12);padding-top:16px;font-size:12px;color:#c3d0c6}
        .main{display:flex;flex-direction:column;min-width:0}
        .topbar{background:var(--paper);border-bottom:1px solid var(--border);padding:14px 28px;display:flex;align-items:center;justify-content:space-between;gap:16px;position:sticky;top:0;z-index:20}
        .topbar-title{font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:600;color:var(--forest);margin:0;line-height:1.1}
        .topbar-actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
        .content{padding:26px 28px 48px;max-width:1280px;width:100%}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;border:0;border-radius:4px;padding:10px 16px;background:var(--forest);color:#fff;font:inherit;font-weight:600;font-size:13px;cursor:pointer;transition:.15s;white-space:nowrap}
        .btn:hover{background:var(--terra)}
        .btn-gold{background:var(--gold);color:#16332c}
        .btn-gold:hover{background:#b48942;color:#fff}
        .btn-outline{background:transparent;color:var(--forest);border:1px solid #c9bea8}
        .btn-outline:hover{background:var(--forest);color:#fff;border-color:var(--forest)}
        .btn-danger{background:#fdf0ed;color:var(--danger);border:1px solid #ecc4bc}
        .btn-danger:hover{background:var(--danger);color:#fff}
        .btn-sm{padding:6px 11px;font-size:12px}
        .card{background:var(--paper);border:1px solid var(--border);border-radius:6px;padding:22px;margin-bottom:20px}
        .card-title{font-family:'Cormorant Garamond',serif;font-size:24px;color:var(--forest);margin:0 0 14px}
        .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px}
        .stat-card{background:var(--paper);border:1px solid var(--border);border-radius:6px;padding:18px 20px}
        .stat-label{font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);margin-bottom:6px}
        .stat-value{font-family:'Cormorant Garamond',serif;font-size:38px;font-weight:700;color:var(--forest);line-height:1}
        .stat-sub{font-size:12px;color:var(--terra);margin-top:6px}
        .alert{padding:12px 16px;border-radius:5px;margin-bottom:18px;font-size:13px}
        .alert-success{background:#edf7f1;border:1px solid #b8dec6;color:#1b5e38}
        .alert-error{background:#fdf2ef;border:1px solid #e7b9ac;color:#8c3d27}
        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse;font-size:13px}
        th,td{padding:12px 14px;text-align:left;border-bottom:1px solid var(--border);vertical-align:middle}
        th{font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);font-weight:700;background:#f7f2e7}
        .badge{display:inline-flex;align-items:center;padding:3px 9px;border-radius:99px;font-size:11px;font-weight:600}
        .badge-green{background:#e7f5ec;color:#1a6339}
        .badge-gray{background:#ece8de;color:#62685f}
        .badge-amber{background:#fbf1dc;color:#8c5e14}
        .badge-red{background:#fbeae6;color:#993224}
        .form-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:16px}
        .form-full{grid-column:1 / -1}
        .field label{display:block;font-size:12px;font-weight:600;color:var(--forest);margin-bottom:6px}
        .field input[type=text],.field input[type=url],.field input[type=datetime-local],.field select,.field textarea{width:100%;padding:10px 12px;border:1px solid #d8ceb9;border-radius:4px;background:#fff;font:inherit;font-size:13px;color:var(--ink)}
        .field input:focus,.field select:focus,.field textarea:focus{outline:none;border-color:var(--forest)}
        .field textarea{min-height:84px;resize:vertical}
        .help{font-size:11px;color:var(--muted);margin-top:4px}
        .subnav{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px;border-bottom:1px solid var(--border);padding-bottom:12px}
        .subnav a{padding:8px 14px;border-radius:4px;font-size:13px;font-weight:600;color:var(--muted);background:#f3ede0}
        .subnav a.active{background:var(--forest);color:#fff}
        .mobile-toggle{display:none;background:transparent;border:1px solid var(--border);color:var(--forest);padding:7px 11px;border-radius:4px;cursor:pointer;font-weight:600}
        .sidebar-backdrop{display:none;position:fixed;inset:0;background:rgba(16,46,40,.45);z-index:35;backdrop-filter:blur(2px)}
        .sidebar-backdrop.open{display:block}
        @media(max-width:960px){
            .layout{grid-template-columns:1fr}
            .sidebar{position:fixed;left:-265px;top:0;width:255px;z-index:40;transition:left .25s cubic-bezier(.22,1,.36,1)}
            .sidebar.open{left:0}
            .mobile-toggle{display:inline-flex}
            .stats-grid{grid-template-columns:repeat(2,1fr)}
            .form-grid{grid-template-columns:1fr}
            .content{padding:18px}
            .topbar{padding:12px 18px}
        }
        @media(max-width:560px){
            .topbar{flex-wrap:wrap;padding:12px 14px}
            .topbar-title{font-size:22px}
            .topbar-actions{width:100%}
            .topbar-actions .btn{width:100%}
            .content{padding:14px 14px 36px}
            .card{padding:16px}
            .stat-card{padding:14px}
            .stat-value{font-size:30px}
            .subnav{gap:6px}
            .subnav a{flex:1 1 auto;text-align:center;font-size:12px;padding:7px 10px}
            .subnav a:last-child{margin-left:0 !important;width:100%}
        }
        @media(max-width:380px){
            .stats-grid{grid-template-columns:1fr}
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="sidebar-backdrop" id="sidebar-backdrop" onclick="toggleSidebar(false)"></div>
<div class="layout">
    <aside class="sidebar" id="sidebar">
        <div>
            <a class="brand" href="{{ route('admin.dashboard') }}">
                <span class="brand-mark">✺</span>
                <span>JANJI BALI</span>
            </a>

            <div class="nav-group">
                <div class="nav-label">Menu Utama</div>
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <span>Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.invitations.*') ? 'active' : '' }}" href="{{ route('admin.invitations.index') }}">
                    <span>Kelola Undangan</span>
                </a>
                <a class="nav-link" href="{{ route('admin.invitations.create') }}">
                    <span>+ Buat Undangan Baru</span>
                </a>

                <div class="nav-label">Halaman Publik</div>
                <a class="nav-link" href="{{ url('/') }}" target="_blank">
                    <span>Landing Page ↗</span>
                </a>
            </div>
        </div>

        <div class="sidebar-footer">
            <div style="margin-bottom:10px">
                <strong style="color:#fff">{{ auth()->user()->name }}</strong><br>
                <span style="font-size:11px;opacity:.8">{{ auth()->user()->email }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm" style="width:100%;background:rgba(255,255,255,.12);color:#fff">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div style="display:flex;align-items:center;gap:12px">
                <button type="button" class="mobile-toggle" onclick="toggleSidebar()">☰ Menu</button>
                <h1 class="topbar-title">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="topbar-actions">
                @yield('topbar-actions')
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Mohon periksa kembali input berikut:</strong>
                    <ul style="margin:6px 0 0 18px;padding:0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script>
function toggleSidebar(force) {
    const sb = document.getElementById('sidebar');
    const bd = document.getElementById('sidebar-backdrop');
    const open = typeof force === 'boolean' ? force : !sb.classList.contains('open');
    sb.classList.toggle('open', open);
    if (bd) bd.classList.toggle('open', open);
}
</script>
@stack('scripts')
</body>
</html>

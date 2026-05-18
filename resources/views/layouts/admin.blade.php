<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <title>DonoDoCrud</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: #0f172a; min-height: 100vh; color: #f1f5f9; }
        header {
            background: #1e293b;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            padding: 14px 28px;
        }
        .logo-icon {
            width: 32px;
            height: 32px;
            background: #ffffff;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .nav-link { color: #94a3b8 !important; font-size: 14px; }
        .nav-link:hover { color: #f1f5f9 !important; }
        .nav-link.active { color: #f1f5f9 !important; }
        .text-muted { color: #94a3b8 !important; font-size: 13px; }
        .btn-danger { background: #7f1d1d !important; border: none !important; font-size: 12px; }
        .btn-danger:hover { background: #991b1b !important; }
        .container-conteudo { padding: 2rem 1rem; }

        /* Estilo das tabelas e cards do admin */
        .card { background: #1e293b !important; border: 1px solid rgba(255,255,255,0.1) !important; border-radius: 16px !important; }
        .card-header { background: transparent !important; border-bottom: 1px solid rgba(255,255,255,0.08) !important; color: #f1f5f9 !important; }
        .table { color: #f1f5f9 !important; }
        .table thead { border-color: rgba(255,255,255,0.08) !important; }
        .table tbody tr { border-color: rgba(255,255,255,0.06) !important; }
        .table tbody tr:hover { background: rgba(255,255,255,0.04) !important; }
        .form-control { background: #0f172a !important; border: 1px solid rgba(255,255,255,0.12) !important; color: #f1f5f9 !important; }
        .form-control::placeholder { color: #475569; }
        .form-label { color: #94a3b8; font-size: 13px; }
        .btn-primary { background: #6366f1 !important; border: none !important; }
        .btn-primary:hover { background: #4f46e5 !important; }
    </style>
</head>
<body>

    <header>
        <div class="container d-flex flex-wrap align-items-center justify-content-between">

            <div class="d-flex align-items-center gap-2">
                <div class="logo-icon">
                    <span style="color:#fff; font-size:16px;">&#9889;</span>
                </div>
                <div>
                    <div class="text-white fw-medium" style="font-size:15px;">DonoDoCrud</div>
                    <div style="font-size:12px; color:#94a3b8;">Painel administrativo</div>
                </div>
            </div>

            <ul class="nav mb-0">
                <li><a href="{{ route('user.index') }}" class="nav-link px-2">Home</a></li>
                <li><a href="{{ route('user.index') }}" class="nav-link px-2">Usuários</a></li>
            </ul>

            @auth
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted">Olá, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Sair</button>
                </form>
            </div>
            @endauth

        </div>
    </header>

    <div class="container container-conteudo">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>

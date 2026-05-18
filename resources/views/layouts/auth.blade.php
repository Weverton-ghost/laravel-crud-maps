<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: #0f172a; min-height: 100vh; }
        header {
            background: #1e293b;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            padding: 14px 28px;
            width: 100%;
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
        .conteudo {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 61px);
            padding: 2rem;
        }
        .card { background: #1e293b !important; border: 1px solid rgba(255,255,255,0.1) !important; border-radius: 16px !important; }
        .card-header { background: transparent !important; border-bottom: 1px solid rgba(255,255,255,0.08) !important; color: #f1f5f9 !important; }
        .form-control { background: #0f172a !important; border: 1px solid rgba(255,255,255,0.12) !important; color: #f1f5f9 !important; }
        .form-control::placeholder { color: #475569; }
        .form-label { color: #94a3b8; font-size: 13px; }
        .btn-primary { background: #6366f1 !important; border: none !important; }
        .btn-primary:hover { background: #4f46e5 !important; }
    </style>
</head>
<body>

    <header class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <div class="logo-icon">
                <span style="color:#fff; font-size:16px;">&#9889;</span>
            </div>
            <div>
                <div class="text-white fw-medium" style="font-size:15px;">DonoDoCrud</div>
                <div style="font-size:12px; color:#94a3b8;">Painel administrativo</div>
            </div>
        </div>
        <div style="font-size:13px; color:#94a3b8;">Acesso restrito</div>
    </header>

    <div class="conteudo">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>

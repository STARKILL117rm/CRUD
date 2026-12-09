<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - RETlanalapaConToDO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --morena-guinda: #691c32;
            --morena-guinda-dark: #4a1323;
            --morena-gold: #b38e5d;
            --bg: #f8f9fa;
            --card: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #e5e7eb;
        }
        [data-theme="dark"] {
            --morena-guinda: #a62c4e;
            --morena-gold: #d4af7a;
            --bg: #0d1015;
            --card: #161b22;
            --text: #f1f5f9;
            --muted: #94a3b8;
            --border: #2b3340;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Outfit', sans-serif; }
        body {
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-top: 5px solid var(--morena-guinda);
            border-radius: 20px;
            padding: 40px 34px;
            width: 100%;
            max-width: 420px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
        }
        .login-logo {
            width: 78px;
            height: 78px;
            border-radius: 16px;
            border: 2px solid var(--morena-gold);
            object-fit: cover;
            margin-bottom: 16px;
        }
        h1 {
            font-size: 1.7rem;
            font-weight: 800;
            color: var(--morena-guinda);
            margin-bottom: 4px;
        }
        [data-theme="dark"] h1 { color: #f47296; }
        .subtitle {
            font-size: 0.88rem;
            color: var(--morena-gold);
            font-weight: 600;
            margin-bottom: 24px;
        }
        .desc {
            font-size: 0.9rem;
            color: var(--muted);
            line-height: 1.5;
            margin-bottom: 28px;
        }
        .alert-error {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 20px;
            text-align: left;
        }
        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            height: 48px;
            background: #ffffff;
            color: #1f2937;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
            transition: all 0.2s ease;
        }
        .btn-google:hover {
            background: #f9fafb;
            border-color: var(--morena-guinda);
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(105, 28, 50, 0.14);
        }
        .footer-note {
            margin-top: 24px;
            font-size: 0.78rem;
            color: var(--muted);
        }
    </style>
</head>
<body>
    <script>
        if (localStorage.getItem('retlanalapa_theme') === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    </script>

    <div class="login-card">
        <img src="{{ asset('LogoTlanalapa.jpeg') }}" onerror="this.onerror=null; this.src='{{ asset('logo.png') }}'" alt="Logo" class="login-logo">
        <h1>RETlanalapaConToDO</h1>
        <p class="subtitle">Control Territorial • Acceso Seguro</p>
        <p class="desc">Inicia sesión con tu cuenta de Google autorizada para consultar y sincronizar el padrón territorial en tiempo real.</p>

        @if(session('error'))
            <div class="alert-error">
                <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
            </div>
        @endif

        <a href="{{ route('google.login') }}" class="btn-google">
            <svg width="20" height="20" viewBox="0 0 48 48">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>
            Continuar con Google
        </a>

        <p class="footer-note">
            <i class="fa-solid fa-shield-halved"></i> Sincronización centralizada con MySQL
        </p>
    </div>
</body>
</html>
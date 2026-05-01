<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;

            /* ============================================ */
            /* 👇 METS TON IMAGE ICI                       */
            /* Exemple local  : url('/images/login-bg.jpg')*/
            /* Exemple en ligne: url('https://...')        */
            /* ============================================ */
            background-image:
linear-gradient(rgba(10,20,35,0.15), rgba(10,20,35,0.15)),
                url('/images/login.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            /* Couleur de secours si l'image ne charge pas */
            background-color: #0d1b2a;
        }

        .btn-back {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 50;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.25);
            color: #fff;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            backdrop-filter: blur(8px);
            transition: background 0.2s;
        }
        .btn-back:hover { background: rgba(255,255,255,0.22); }

        .auth-card {
            background: rgba(255,255,255,0.97);
            border-radius: 18px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.35);
            animation: slideUp 0.5s ease forwards;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .logo-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 24px;
        }

        .logo-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #1a3a8f, #2563eb);
            border-radius: 10px;
            color: #fff;
            font-weight: 800;
            font-size: 14px;
        }

        .logo-name {
            color: #1a3a8f;
            font-weight: 700;
            font-size: 16px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <a href="{{ route('home') }}" class="btn-back" wire:navigate>
        <i class="fas fa-arrow-left" style="font-size:11px"></i> Accueil
    </a>

    <div class="auth-card">
        <div class="logo-wrap">
            <div class="logo-badge">AN</div>
            <span class="logo-name">Académie Numérique</span>
        </div>
        {{ $slot }}
    </div>

    @fluxScripts
</body>
</html>
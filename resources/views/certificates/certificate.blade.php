<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #fff;
        }
        .certificate {
            width: 100%;
            height: 100%;
            border: 20px solid #1a6e6e;
            padding: 40px;
            text-align: center;
            box-sizing: border-box;
        }
        .logo {
            font-size: 28px;
            color: #1a6e6e;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .title {
            font-size: 42px;
            color: #1a6e6e;
            font-weight: bold;
            margin: 20px 0 10px;
            text-transform: uppercase;
            letter-spacing: 4px;
        }
        .subtitle {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
        }
        .student-name {
            font-size: 36px;
            color: #333;
            font-weight: bold;
            border-bottom: 2px solid #1a6e6e;
            display: inline-block;
            padding-bottom: 5px;
            margin: 10px 0 20px;
        }
        .course-name {
            font-size: 22px;
            color: #1a6e6e;
            font-weight: bold;
            margin: 10px 0 30px;
        }
        .description {
            font-size: 14px;
            color: #555;
            max-width: 600px;
            margin: 0 auto 30px;
            line-height: 1.6;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        .footer-item {
            text-align: center;
            flex: 1;
        }
        .footer-item .label {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .footer-item .value {
            font-size: 13px;
            color: #333;
            font-weight: bold;
            margin-top: 5px;
        }
        .qr-info {
            font-size: 10px;
            color: #999;
            margin-top: 20px;
        }
        .stars {
            color: #ffc107;
            font-size: 24px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="logo">🎓 Académie Numérique</div>
        <div class="stars">★ ★ ★ ★ ★</div>
        <div class="title">Certificat</div>
        <div class="subtitle">de réussite</div>

        <p style="font-size:16px; color:#555;">Ce certificat est décerné à</p>

        <div class="student-name">{{ $user->name }}</div>

        <p style="font-size:16px; color:#555;">pour avoir complété avec succès le cours</p>

        <div class="course-name">{{ $course->title }}</div>

        <div class="description">
            Ce certificat atteste que l'étudiant a suivi et réussi l'ensemble du programme
            de formation dispensé par Académie Numérique.
        </div>

        <div class="footer">
            <div class="footer-item">
                <div class="label">Date de délivrance</div>
                <div class="value">{{ now()->format('d/m/Y') }}</div>
            </div>
            <div class="footer-item">
                <div class="label">Niveau</div>
                <div class="value">{{ ucfirst($course->level) }}</div>
            </div>
            <div class="footer-item">
                <div class="label">Référence</div>
                <div class="value">{{ strtoupper(substr($certificate->uuid, 0, 8)) }}</div>
            </div>
        </div>

        <div class="qr-info">
            Vérifiez ce certificat sur : {{ url('/certificates/verify/' . $certificate->uuid) }}
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #1a6e6e;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #1a6e6e;
            font-size: 24px;
            margin: 0;
        }
        .header p {
            color: #666;
            margin: 5px 0;
        }
        .student-info {
            background: #f0f9f9;
            border: 1px solid #1a6e6e;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .student-info h2 {
            color: #1a6e6e;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        .student-info table {
            width: 100%;
        }
        .student-info td {
            padding: 4px 0;
            font-size: 13px;
        }
        .student-info td:first-child {
            font-weight: bold;
            width: 150px;
            color: #1a6e6e;
        }
        .notes-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .notes-table th {
            background: #1a6e6e;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 13px;
        }
        .notes-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            font-size: 13px;
        }
        .notes-table tr:nth-child(even) {
            background: #f0f9f9;
        }
        .note-good { color: #2e7d32; font-weight: bold; }
        .note-bad  { color: #c62828; font-weight: bold; }
        .moyenne-box {
            text-align: center;
            border: 3px solid #1a6e6e;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .moyenne-box .score {
            font-size: 48px;
            font-weight: bold;
            color: #1a6e6e;
        }
        .moyenne-box .mention {
            font-size: 20px;
            color: #555;
            margin-top: 5px;
        }
        .feedback-box {
            background: #fff8e1;
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 12px;
            margin-top: 8px;
            font-size: 12px;
            color: #555;
        }
        .footer {
            text-align: center;
            border-top: 2px solid #1a6e6e;
            padding-top: 15px;
            margin-top: 20px;
            color: #666;
            font-size: 11px;
        }
    </style>
</head>
<body>

    {{-- EN-TÊTE --}}
    <div class="header">
        <h1>🎓 Académie Numérique</h1>
        <p>Bulletin de Notes Officiel</p>
        <p>Généré le {{ now()->format('d/m/Y à H:i') }}</p>
    </div>

    {{-- INFOS ÉTUDIANT --}}
    <div class="student-info">
        <h2>Informations de l'étudiant</h2>
        <table>
            <tr>
                <td>Nom complet :</td>
                <td>{{ $user->name }}</td>
            </tr>
            <tr>
                <td>Email :</td>
                <td>{{ $user->email }}</td>
            </tr>
            <tr>
                <td>Date :</td>
                <td>{{ now()->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td>Nombre d'examens :</td>
                <td>{{ $submissions->count() }}</td>
            </tr>
        </table>
    </div>

    {{-- TABLEAU DES NOTES --}}
    <table class="notes-table">
        <thead>
            <tr>
                <th>Cours</th>
                <th>Examen</th>
                <th>Note /20</th>
                <th>Statut</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($submissions as $submission)
                <tr>
                    <td>{{ $submission->exam->course->title ?? 'N/A' }}</td>
                    <td>
                        {{ $submission->exam->title }}
                        @if($submission->feedback)
                            <div class="feedback-box">{{ $submission->feedback }}</div>
                        @endif
                    </td>
                    <td class="{{ $submission->score >= $submission->exam->pass_score ? 'note-good' : 'note-bad' }}">
                        {{ $submission->score }}/20
                    </td>
                    <td>
                        {{ $submission->score >= $submission->exam->pass_score ? '✅ Réussi' : '❌ Échoué' }}
                    </td>
                    <td>{{ $submission->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center; color:#999;">
                        Aucun examen corrigé pour le moment.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- MOYENNE --}}
    <div class="moyenne-box">
        <div class="score">{{ $moyenne }}/20</div>
        <div class="mention">Mention : {{ $mention }}</div>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        <p>Ce bulletin est généré automatiquement par Académie Numérique</p>
        <p>© {{ date('Y') }} Académie Numérique — Tous droits réservés</p>
    </div>

</body>
</html>
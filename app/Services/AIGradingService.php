<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser;

class AIGradingService
{
    protected string $apiKey;
    protected string $apiUrl = 'https://api.groq.com/openai/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = config('services.groq.key');
    }

    public function gradeExam(array $answers, string $correction, string $examTitle, ?string $correctionPdf = null, ?array $bareme = null): array
    {
        // Lire le PDF si disponible
        $correctionText = $correction;
        if ($correctionPdf && Storage::exists('public/' . $correctionPdf)) {
            try {
                $parser = new Parser();
                $pdf = $parser->parseFile(Storage::path('public/' . $correctionPdf));
                $correctionText = $pdf->getText();
            } catch (\Exception $e) {
                $correctionText = $correction;
            }
        }

        // Construire le barème
        $baremeText = '';
        if ($bareme && count($bareme) > 0) {
            $baremeText = "\nBarème :\n";
            foreach ($bareme as $item) {
                $baremeText .= "- {$item['question']} : {$item['points']} points\n";
            }
            $totalPoints = array_sum(array_column($bareme, 'points'));
            $baremeText .= "Total : $totalPoints points\n";
        }

        // Construire les réponses
        $answersText = collect($answers)->map(function ($answer, $question) {
            return "Question : $question\nRéponse de l'étudiant : $answer";
        })->join("\n\n");

        $prompt = "Tu es un professeur bienveillant qui corrige des examens.

Examen : $examTitle

Corrigé type :
$correctionText

$baremeText

Réponses de l'étudiant :
$answersText

Instructions :
- Corrige chaque réponse selon le corrigé type fourni
- Respecte strictement le barème pour attribuer les points
- Convertis la note finale sur 20
- Sois généreux si la réponse est partiellement correcte
- Donne des commentaires encourageants

Réponds UNIQUEMENT avec ce JSON valide :
{\"score\": 15, \"feedback\": \"commentaire général\", \"details\": [{\"question\": \"question\", \"commentaire\": \"commentaire\", \"points\": 3}]}";

        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type'  => 'application/json',
                ])
                ->post($this->apiUrl, [
                    'model'    => 'llama-3.3-70b-versatile',
                    'messages' => [
                        [
                            'role'    => 'user',
                            'content' => $prompt,
                        ]
                    ],
                    'temperature' => 0.3,
                ]);

            $text = $response->json('choices.0.message.content');
            $text = preg_replace('/```json|```/', '', trim($text));
            $result = json_decode(trim($text), true);

            if (json_last_error() !== JSON_ERROR_NONE || !isset($result['score'])) {
                preg_match('/"score"\s*:\s*(\d+\.?\d*)/', $text, $matches);
                $score = isset($matches[1]) ? (float) $matches[1] : 0;
                preg_match('/"feedback"\s*:\s*"([^"]+)"/', $text, $feedbackMatches);
                $feedback = $feedbackMatches[1] ?? 'Correction effectuée par l\'IA.';
                return ['score' => $score, 'feedback' => $feedback, 'details' => []];
            }

            return $result;

        } catch (\Exception $e) {
            return ['score' => 0, 'feedback' => 'Erreur : ' . $e->getMessage(), 'details' => []];
        }
    }
}
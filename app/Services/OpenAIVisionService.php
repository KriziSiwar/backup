<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Tyre;

class OpenAIVisionService
{
    protected $apiKey;
    protected $baseUrl = 'https://api.openai.com/v1';

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key');
    }

    /**
     * Analyser une image de pneu avec l'IA
     */
    public function analyzeTyreImage(string $imagePath, Tyre $tyre): array
    {
        try {
            // Encoder l'image en base64
            $imageData = base64_encode(file_get_contents($imagePath));
            $imageUrl = "data:image/jpeg;base64,{$imageData}";

            // Préparer le prompt contextualisé
            $prompt = $this->buildAnalysisPrompt($tyre);

            // Appel à l'API OpenAI Vision
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/chat/completions', [
                'model' => 'gpt-4-vision-preview',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => $prompt
                            ],
                            [
                                'type' => 'image_url',
                                'image_url' => [
                                    'url' => $imageUrl,
                                    'detail' => 'high'
                                ]
                            ]
                        ]
                    ]
                ],
                'max_tokens' => 1000,
                'temperature' => 0.1
            ]);

            if ($response->successful()) {
                $result = $response->json();
                $analysisText = $result['choices'][0]['message']['content'];
                
                return $this->parseAnalysisResult($analysisText);
            }

            throw new \Exception('Erreur API OpenAI: ' . $response->body());

        } catch (\Exception $e) {
            Log::error('Erreur OpenAI Vision: ' . $e->getMessage());
            
            // Retourner une analyse par défaut en cas d'erreur
            return $this->getDefaultAnalysis();
        }
    }

    /**
     * Construire le prompt d'analyse contextualisé
     */
    private function buildAnalysisPrompt(Tyre $tyre): string
    {
        return "
        Analyse cette image de pneu Mercedes-Benz avec les informations suivantes:
        - Marque: {$tyre->brand}
        - Modèle: {$tyre->model} 
        - Taille: {$tyre->size}
        - Kilométrage: " . ($tyre->mileage ?? 'Non spécifié') . " km
        - Date de pose: " . ($tyre->installation_date ? $tyre->installation_date->format('d/m/Y') : 'Non spécifiée') . "

        Évalue précisément:
        1. USURE: Pourcentage d'usure de la bande de roulement (0-100%)
        2. ÉTAT: Présence de fissures, déformations, objets incrustés
        3. SÉCURITÉ: Niveau de sécurité (excellent/bon/moyen/faible/dangereux)
        4. DURÉE DE VIE: Estimation km restants basée sur l'usure visible
        5. RECOMMANDATIONS: Actions à prendre (rotation, remplacement, surveillance)

        Réponds UNIQUEMENT au format JSON suivant:
        {
            \"wear_percentage\": 0-100,
            \"condition_score\": 0-10,
            \"safety_level\": \"excellent|bon|moyen|faible|dangereux\",
            \"km_remaining\": 0-50000,
            \"defects\": [\"liste des défauts détectés\"],
            \"recommendations\": [\"liste des recommandations\"],
            \"confidence\": 0-100,
            \"analysis_summary\": \"résumé en français\"
        }
        ";
    }

    /**
     * Parser le résultat de l'analyse IA
     */
    private function parseAnalysisResult(string $analysisText): array
    {
        try {
            // Extraire le JSON du texte de réponse
            $jsonStart = strpos($analysisText, '{');
            $jsonEnd = strrpos($analysisText, '}') + 1;
            
            if ($jsonStart !== false && $jsonEnd !== false) {
                $jsonText = substr($analysisText, $jsonStart, $jsonEnd - $jsonStart);
                $analysis = json_decode($jsonText, true);
                
                if ($analysis) {
                    return $this->validateAndNormalizeAnalysis($analysis);
                }
            }

            throw new \Exception('Format JSON invalide');

        } catch (\Exception $e) {
            Log::warning('Erreur parsing analyse IA: ' . $e->getMessage());
            return $this->getDefaultAnalysis();
        }
    }

    /**
     * Valider et normaliser les résultats d'analyse
     */
    private function validateAndNormalizeAnalysis(array $analysis): array
    {
        return [
            'wear_percentage' => max(0, min(100, $analysis['wear_percentage'] ?? 50)),
            'condition_score' => max(0, min(10, $analysis['condition_score'] ?? 5)),
            'safety_level' => $analysis['safety_level'] ?? 'moyen',
            'km_remaining' => max(0, min(50000, $analysis['km_remaining'] ?? 10000)),
            'defects' => $analysis['defects'] ?? [],
            'recommendations' => $analysis['recommendations'] ?? ['Inspection manuelle recommandée'],
            'confidence' => max(0, min(100, $analysis['confidence'] ?? 70)),
            'analysis_summary' => $analysis['analysis_summary'] ?? 'Analyse automatique effectuée',
            'analyzed_at' => now()->toISOString()
        ];
    }

    /**
     * Analyse par défaut en cas d'erreur
     */
    private function getDefaultAnalysis(): array
    {
        return [
            'wear_percentage' => 50,
            'condition_score' => 5,
            'safety_level' => 'moyen',
            'km_remaining' => 10000,
            'defects' => ['Analyse IA non disponible'],
            'recommendations' => ['Inspection manuelle requise'],
            'confidence' => 0,
            'analysis_summary' => 'Analyse automatique non disponible - inspection manuelle recommandée',
            'analyzed_at' => now()->toISOString()
        ];
    }
}

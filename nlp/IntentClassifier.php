<?php
/**
 * Intent Classifier - Rule-Based dengan Keyword Matching & Scoring
 */
require_once __DIR__ . '/../includes/db.php';

class IntentClassifier {
    private $keywords = [];

    public function __construct() {
        $this->loadKeywords();
    }

    private function loadKeywords(): void {
        $db = getDB();
        $stmt = $db->query("SELECT intent, kata_kunci, bobot FROM tb_kata_kunci");
        $rows = $stmt->fetchAll();
        foreach ($rows as $row) {
            $this->keywords[] = [
                'intent' => $row['intent'],
                'keyword' => mb_strtolower($row['kata_kunci']),
                'weight' => (int)$row['bobot']
            ];
        }
    }

    /**
     * Klasifikasikan intent dari tokens yang sudah diproses
     */
    public function classify(array $tokens, array $stemmed, string $originalText): array {
        $scores = [];
        $matchedKeywords = [];
        $textLower = mb_strtolower($originalText);

        foreach ($this->keywords as $kw) {
            $keyword = $kw['keyword'];
            $intent = $kw['intent'];
            $weight = $kw['weight'];
            $matched = false;

            // Check multi-word keywords in original text
            if (str_contains($keyword, ' ')) {
                if (str_contains($textLower, $keyword)) {
                    $matched = true;
                }
            } else {
                // Check in tokens and stemmed
                if (in_array($keyword, $tokens) || in_array($keyword, $stemmed)) {
                    $matched = true;
                }
                // Partial match for longer words
                if (!$matched) {
                    foreach ($tokens as $token) {
                        if (strlen($token) >= 3 && (str_contains($token, $keyword) || str_contains($keyword, $token))) {
                            $matched = true;
                            break;
                        }
                    }
                }
            }

            if ($matched) {
                if (!isset($scores[$intent])) {
                    $scores[$intent] = 0;
                    $matchedKeywords[$intent] = [];
                }
                $scores[$intent] += $weight;
                $matchedKeywords[$intent][] = $keyword;
            }
        }

        // Sort by score descending
        arsort($scores);

        // Build result
        $intents = [];
        foreach ($scores as $intent => $score) {
            if ($score >= 2) { // Minimum threshold
                $intents[] = [
                    'intent' => $intent,
                    'score' => $score,
                    'keywords' => $matchedKeywords[$intent]
                ];
            }
        }

        return $intents;
    }

    /**
     * Cek apakah ada nama destinasi spesifik dalam teks
     */
    public function detectDestinationName(string $text): ?string {
        $db = getDB();
        $stmt = $db->query("SELECT nama_destinasi, slug FROM tb_destinasi WHERE status='aktif'");
        $destinations = $stmt->fetchAll();
        $textLower = mb_strtolower($text);

        foreach ($destinations as $dest) {
            $name = mb_strtolower($dest['nama_destinasi']);
            if (str_contains($textLower, $name)) {
                return $dest['slug'];
            }
            // Check partial name (e.g., "mutun" for "Pantai Mutun")
            $parts = explode(' ', $name);
            foreach ($parts as $part) {
                if (strlen($part) >= 4 && str_contains($textLower, $part) && !in_array($part, ['yang','dari','untuk','dengan'])) {
                    return $dest['slug'];
                }
            }
        }
        return null;
    }
}

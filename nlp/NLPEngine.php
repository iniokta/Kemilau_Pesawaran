<?php
/**
 * NLP Engine - Orchestrator utama chatbot
 */
require_once __DIR__ . '/TextPreprocessor.php';
require_once __DIR__ . '/IntentClassifier.php';
require_once __DIR__ . '/ResponseGenerator.php';
require_once __DIR__ . '/../includes/db.php';

class NLPEngine {
    private $preprocessor;
    private $classifier;
    private $responseGen;

    public function __construct() {
        $this->preprocessor = new TextPreprocessor();
        $this->classifier = new IntentClassifier();
        $this->responseGen = new ResponseGenerator();
    }

    public function process(string $userMessage): array {
        $userMessage = trim($userMessage);
        if (empty($userMessage)) {
            return ['status' => 'error', 'response' => ['type' => 'error', 'text' => 'Silakan ketik pertanyaan Anda.', 'destinations' => [], 'suggestions' => []]];
        }

        // Preprocess
        $processed = $this->preprocessor->process($userMessage);
        $tokens = $processed['tokens'];
        $stemmed = $processed['stemmed'];

        // Classify intent
        $intents = $this->classifier->classify($tokens, $stemmed, $userMessage);

        // Check for specific destination name
        $destSlug = $this->classifier->detectDestinationName($userMessage);

        // Generate response based on intent
        $response = $this->handleIntents($intents, $destSlug, $tokens);

        // Log chat
        $this->logChat($userMessage, $response, $intents);

        return ['status' => 'success', 'response' => $response];
    }

    private function handleIntents(array $intents, ?string $destSlug, array $tokens): array {
        // If specific destination detected, show detail
        if ($destSlug) {
            return $this->getDestinationDetail($destSlug);
        }

        if (empty($intents)) {
            return $this->responseGen->generateNotFound();
        }

        $primaryIntent = $intents[0]['intent'];

        // Handle non-search intents
        if ($primaryIntent === 'SALAM') {
            return $this->responseGen->generateGreeting();
        }
        if ($primaryIntent === 'TERIMAKASIH') {
            return $this->responseGen->generateThanks();
        }

        // Build query from intents
        $destinations = $this->queryDestinations($intents, $tokens);

        if (empty($destinations)) {
            return $this->responseGen->generateNotFound();
        }

        return $this->responseGen->generateDestinationList($destinations, $intents);
    }

    private function queryDestinations(array $intents, array $tokens): array {
        $db = getDB();
        $conditions = [];
        $params = [];
        $orderBy = 'd.rating DESC';
        $intentNames = array_map(fn($i) => $i['intent'], $intents);

        // Category mapping
        $categoryMap = [
            'CARI_PANTAI' => 'Pantai',
            'CARI_AIRTERJUN' => 'Air Terjun',
            'CARI_SNORKELING' => 'Snorkeling & Diving',
            'CARI_PULAU' => 'Pulau',
            'CARI_KULINER' => 'Kuliner',
            'CARI_EDUKASI' => 'Edukasi',
            'CARI_BUDAYA' => 'Budaya',
            'CARI_ALAM' => 'Alam',
            'CARI_FOTO' => 'Spot Foto',
        ];

        $categories = [];
        foreach ($intentNames as $intent) {
            if (isset($categoryMap[$intent])) {
                $categories[] = $categoryMap[$intent];
            }
        }

        if (!empty($categories)) {
            $placeholders = implode(',', array_fill(0, count($categories), '?'));
            $conditions[] = "k.nama_kategori IN ($placeholders)";
            $params = array_merge($params, $categories);
        }

        // Price filter
        if (in_array('CARI_MURAH', $intentNames)) {
            $orderBy = 'd.harga_tiket ASC, d.rating DESC';
            $conditions[] = 'd.harga_tiket <= 20000';
        }

        // Tag-based search for healing, keluarga, foto
        $tagIntents = ['CARI_HEALING' => ['healing','sepi','tenang'], 'CARI_KELUARGA' => ['keluarga','family'], 'CARI_FOTO' => ['foto','instagramable']];
        foreach ($tagIntents as $intent => $tags) {
            if (in_array($intent, $intentNames) && !isset($categoryMap[$intent]) || ($intent === 'CARI_FOTO' && empty($categories))) {
                $tagConditions = [];
                foreach ($tags as $tag) {
                    $tagConditions[] = "d.tags LIKE ?";
                    $params[] = "%$tag%";
                }
                if (!empty($tagConditions)) {
                    $conditions[] = '(' . implode(' OR ', $tagConditions) . ')';
                }
            }
        }

        // General search - search in tags
        if (in_array('CARI_WISATA', $intentNames) && empty($categories)) {
            // Search tokens in tags
            $tokenConditions = [];
            foreach ($tokens as $token) {
                if (strlen($token) >= 3) {
                    $tokenConditions[] = "d.tags LIKE ?";
                    $params[] = "%$token%";
                }
            }
            if (!empty($tokenConditions)) {
                $conditions[] = '(' . implode(' OR ', $tokenConditions) . ')';
            }
        }

        // Info intents
        if (in_array('INFO_HARGA', $intentNames) && empty($categories)) {
            $orderBy = 'd.harga_tiket ASC';
        }

        $conditions[] = "d.status = 'aktif'";

        $where = implode(' AND ', $conditions);
        $sql = "SELECT d.*, k.nama_kategori, k.icon 
                FROM tb_destinasi d 
                JOIN tb_kategori k ON d.id_kategori = k.id_kategori 
                WHERE $where 
                ORDER BY $orderBy 
                LIMIT 6";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll();

        // Fallback: if no results from category, try tag search
        if (empty($results) && !empty($categories)) {
            $tagParams = [];
            $tagConds = ["d.status = 'aktif'"];
            foreach ($tokens as $token) {
                if (strlen($token) >= 3) {
                    $tagConds[] = "(d.tags LIKE ? OR d.nama_destinasi LIKE ? OR d.deskripsi LIKE ?)";
                    $tagParams[] = "%$token%";
                    $tagParams[] = "%$token%";
                    $tagParams[] = "%$token%";
                }
            }
            $sql2 = "SELECT d.*, k.nama_kategori, k.icon 
                     FROM tb_destinasi d 
                     JOIN tb_kategori k ON d.id_kategori = k.id_kategori 
                     WHERE " . implode(' AND ', $tagConds) . " 
                     ORDER BY d.rating DESC LIMIT 6";
            $stmt2 = $db->prepare($sql2);
            $stmt2->execute($tagParams);
            $results = $stmt2->fetchAll();
        }

        return $results;
    }

    private function getDestinationDetail(string $slug): array {
        $db = getDB();
        $stmt = $db->prepare("SELECT d.*, k.nama_kategori, k.icon FROM tb_destinasi d JOIN tb_kategori k ON d.id_kategori = k.id_kategori WHERE d.slug = ? AND d.status = 'aktif'");
        $stmt->execute([$slug]);
        $dest = $stmt->fetch();

        if (!$dest) {
            return $this->responseGen->generateNotFound();
        }

        $stmt2 = $db->prepare("SELECT * FROM tb_fasilitas WHERE id_destinasi = ?");
        $stmt2->execute([$dest['id_destinasi']]);
        $fasilitas = $stmt2->fetchAll();

        return $this->responseGen->generateDestinationDetail($dest, $fasilitas);
    }

    private function logChat(string $message, array $response, array $intents): void {
        try {
            $db = getDB();
            $intentStr = implode(',', array_map(fn($i) => $i['intent'], $intents));
            $keywordStr = '';
            foreach ($intents as $i) {
                $keywordStr .= implode(',', $i['keywords'] ?? []) . ',';
            }
            $responseText = $response['text'] ?? '';

            $stmt = $db->prepare("INSERT INTO tb_chat_log (user_message, bot_response, detected_intent, detected_keywords) VALUES (?, ?, ?, ?)");
            $stmt->execute([$message, $responseText, $intentStr, trim($keywordStr, ',')]);
        } catch (\Exception $e) {
            error_log("Chat log error: " . $e->getMessage());
        }
    }
}

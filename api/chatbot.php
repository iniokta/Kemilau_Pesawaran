<?php
/**
 * API Endpoint - Chatbot
 * POST /api/chatbot.php
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

try {
    require_once __DIR__ . '/../nlp/NLPEngine.php';

    // Get input
    $input = json_decode(file_get_contents('php://input'), true);
    $message = trim($input['message'] ?? '');

    if (empty($message)) {
        echo json_encode([
            'status' => 'error',
            'response' => [
                'type' => 'error',
                'text' => 'Silakan ketik pertanyaan Anda 😊',
                'destinations' => [],
                'suggestions' => ['🏖️ Pantai murah', '💧 Air terjun', '🤿 Snorkeling']
            ]
        ]);
        exit;
    }

    $engine = new NLPEngine();
    $result = $engine->process($message);

    echo json_encode($result, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    error_log("Chatbot API error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'response' => [
            'type' => 'error',
            'text' => 'Maaf, terjadi kesalahan sistem. Silakan coba lagi. 🙏',
            'destinations' => [],
            'suggestions' => []
        ]
    ]);
}

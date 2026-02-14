<?php
ob_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/CSRF.php';

header('Content-Type: application/json; charset=utf-8');

// Vérif utilisateur connecté
if (!isset($_SESSION['user']['user_id'])) {
    http_response_code(401);
    ob_clean();
    echo json_encode(['error' => 'Utilisateur non connecté']);
    exit;
}

$userId     = (int) $_SESSION['user']['user_id'];
$universeId = (int) ($_SESSION['user']['universe_id'] ?? 0);

if ($universeId === 0) {
    http_response_code(400);
    ob_clean();
    echo json_encode(['error' => 'Univers non défini']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

// Récupérer les messages
if ($method === 'GET') {

    $stmt = $pdo->prepare("
        SELECT 
            m.message,
            u.pseudo
        FROM messages m
        INNER JOIN users u ON u.id = m.user_id
        WHERE m.universe_id = :universe_id
        ORDER BY m.created_at ASC
        LIMIT 50
    ");

    $stmt->execute([':universe_id' => $universeId]);
    ob_clean();
    echo json_encode([
        'messages' => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ]);
    exit;
}

// Envoyer un message
if ($method === 'POST') {

    // Vérif CSRF
    $csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($csrfToken)) {
        http_response_code(403);
        ob_clean();
        echo json_encode(['error' => 'CSRF invalide']);
        exit;
    }

    $message = trim($_POST['message'] ?? '');

    $stmt = $pdo->prepare("
        INSERT INTO messages (user_id, message, universe_id)
        VALUES (:user_id, :message, :universe_id)
    ");

    $stmt->execute([
        ':user_id'     => $userId,
        ':message'     => $message,
        ':universe_id' => $universeId
    ]);
    ob_clean();

    echo json_encode(['success' => true]);
    exit;
}

// Méthode non autorisée
http_response_code(405);
ob_clean();

echo json_encode(['error' => 'Méthode non autorisée']);
exit;

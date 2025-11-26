<?php
session_start();
require __DIR__ . '/../../config/config.php';

if (empty($_SESSION['loggedin']) || ($_SESSION['role'] ?? '') !== 'teacher') {
    http_response_code(403);
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    http_response_code(400);
    exit;
}

try {
    // Fetch question
    $stmt = $pdo->prepare("SELECT * FROM questions WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $question = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$question) {
        echo json_encode(['error'=>'Question not found']);
        exit;
    }

    // Fetch answers
    $stmt2 = $pdo->prepare("SELECT * FROM answers WHERE question_id = ?");
    $stmt2->execute([$id]);
    $answers = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'id' => $question['id'],
        'question_text' => $question['question_text'],
        'question_type' => $question['question_type'],
        'answers' => $answers
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error'=>$e->getMessage()]);
}
?>

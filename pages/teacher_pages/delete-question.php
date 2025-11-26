<?php
session_start();
require __DIR__ . '/../../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['loggedin'])) {
    http_response_code(403);
    exit;
}

$question_id = $_POST['question_id'] ?? null;
if (!$question_id) {
    echo json_encode(['success'=>false, 'msg'=>'No question ID provided']);
    exit;
}

try {
    // Verify ownership
    $stmtCheck = $pdo->prepare("SELECT id FROM questions WHERE id=? AND user_id=?");
    $stmtCheck->execute([$question_id, $_SESSION['user_id']]);
    $question = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if (!$question) {
        echo json_encode(['success'=>false, 'msg'=>'Question not found or not owned by you']);
        exit;
    }

    // Delete answers
    $stmt = $pdo->prepare("DELETE FROM answers WHERE question_id=?");
    $stmt->execute([$question_id]);

    // Delete question
    $stmt2 = $pdo->prepare("DELETE FROM questions WHERE id=?");
    $stmt2->execute([$question_id]);

    echo json_encode(['success'=>true]);
} catch (PDOException $e) {
    echo json_encode(['success'=>false, 'msg'=>$e->getMessage()]);
}
?>

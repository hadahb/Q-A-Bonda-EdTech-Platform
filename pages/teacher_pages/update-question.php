<?php
session_start();
require __DIR__ . '/../../config/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['loggedin'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'msg' => 'Unauthorized']);
    exit;
}

$question_id = intval($_POST['question_id'] ?? 0);
$question_text = trim($_POST['question_text'] ?? '');
$correct_answer_id = intval($_POST['correct_answer_id'] ?? 0);

if ($question_id <= 0 || $question_text === '') {
    echo json_encode(['success' => false, 'msg' => 'Missing required fields']);
    exit;
}

try {
    $pdo->beginTransaction();

    // Ensure question belongs to logged-in user
    $check = $pdo->prepare("SELECT id FROM questions WHERE id=? AND user_id=?");
    $check->execute([$question_id, $_SESSION['user_id']]);

    if ($check->rowCount() === 0) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'msg' => 'Invalid question']);
        exit;
    }

    // Update question text AND modified_at
    $stmt = $pdo->prepare("UPDATE questions SET question_text=?, modified_at=NOW() WHERE id=?");
    $stmt->execute([$question_text, $question_id]);

    // Fetch valid answer IDs for the question
    $answer_ids = $pdo->prepare("SELECT id FROM answers WHERE question_id=?");
    $answer_ids->execute([$question_id]);
    $valid_answers = $answer_ids->fetchAll(PDO::FETCH_COLUMN);

    // Ensure correct answer actually belongs to question
    if ($correct_answer_id && !in_array($correct_answer_id, $valid_answers)) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'msg' => 'Invalid correct answer ID']);
        exit;
    }

    // Update each answer AND modified_at
    foreach ($_POST as $key => $value) {
        if (!str_starts_with($key, 'answer_')) continue;

        $answer_id = intval(str_replace('answer_', '', $key));
        if (!in_array($answer_id, $valid_answers)) continue; // skip invalid answers

        $answer_text = trim($value);
        $is_correct = ($answer_id === $correct_answer_id) ? 1 : 0;

        $stmt2 = $pdo->prepare("
            UPDATE answers 
            SET answer_text=?, is_correct=?, modified_at=NOW()
            WHERE id=? AND question_id=?
        ");
        $stmt2->execute([$answer_text, $is_correct, $answer_id, $question_id]);
    }

    $pdo->commit();
    echo json_encode(['success' => true]);

} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'msg' => 'DB Error: ' . $e->getMessage()]);
}
?>

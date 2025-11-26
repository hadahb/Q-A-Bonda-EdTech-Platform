<?php
session_start();
require dirname(__DIR__, 2) . '/config/config.php';

// Only logged-in users
if (empty($_SESSION['loggedin'])) {
    header('Location: index.php');
    exit;
}

// Helper function to redirect with error
function redirect_with_error($msg) {
    header('Location: add-question.php?error=' . urlencode($msg));
    exit;
}

// Get POST data
$question_text = trim($_POST['question_text'] ?? '');
$question_type = $_POST['question_type'] ?? '';

if (!$question_text || !$question_type) {
    redirect_with_error('Question text and type are required.');
}

try {
    // Insert into questions table
    $stmt = $pdo->prepare("INSERT INTO questions (user_id, question_text, question_type) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $question_text, $question_type]);
    $question_id = $pdo->lastInsertId();

    // Handle MCQ
    if ($question_type === 'mcq') {
        $options = [
            'a' => trim($_POST['option_a'] ?? ''),
            'b' => trim($_POST['option_b'] ?? ''),
            'c' => trim($_POST['option_c'] ?? ''),
            'd' => trim($_POST['option_d'] ?? '')
        ];
        $correct = $_POST['correct_option'] ?? '';

        // Validate all options
        if (in_array('', $options, true)) {
            redirect_with_error('All MCQ options are required.');
        }

        if (!array_key_exists($correct, $options)) {
            redirect_with_error('Correct option is invalid.');
        }

        foreach ($options as $key => $text) {
            $is_correct = ($key === $correct) ? 1 : 0;
            $stmt = $pdo->prepare("INSERT INTO answers (question_id, answer_text, is_correct) VALUES (?, ?, ?)");
            $stmt->execute([$question_id, $text, $is_correct]);
        }

    } elseif ($question_type === 'structured') {
        $expected_answer = trim($_POST['expected_answer'] ?? '');
        if (!$expected_answer) {
            redirect_with_error('Expected answer is required for structured questions.');
        }
        $stmt = $pdo->prepare("INSERT INTO answers (question_id, answer_text, is_correct) VALUES (?, ?, ?)");
        $stmt->execute([$question_id, $expected_answer, 1]);

    } elseif ($question_type === 'essay') {
        $model_answer = trim($_POST['model_answer'] ?? '');
        if (!$model_answer) {
            redirect_with_error('Model answer is required for essay questions.');
        }
        $stmt = $pdo->prepare("INSERT INTO answers (question_id, answer_text, is_correct) VALUES (?, ?, ?)");
        $stmt->execute([$question_id, $model_answer, 1]);
    }

    // Redirect after success
    header('Location: add-question.php?success=1');
    exit;

} catch (PDOException $e) {
    redirect_with_error("Database error: " . $e->getMessage());
}

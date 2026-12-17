<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json; charset=UTF-8');

$stmt = db()->query('SELECT id, question, option_a, option_b, option_c, option_d, correct_option FROM quiz_questions WHERE is_active = 1 ORDER BY RAND() LIMIT 10');
echo json_encode(['ok' => true, 'questions' => $stmt->fetchAll()]);

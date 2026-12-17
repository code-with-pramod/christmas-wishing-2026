<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
init_secure_session();
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Invalid security token.']);
    exit;
}

$name = trim(strip_tags((string)($_POST['name'] ?? '')));
$email = trim((string)($_POST['email'] ?? ''));
$type = in_array($_POST['request_type'] ?? 'general', ['general', 'data_deletion', 'report_greeting', 'partnership'], true)
    ? $_POST['request_type'] : 'general';
$subject = trim(strip_tags((string)($_POST['subject'] ?? '')));
$message = trim(strip_tags((string)($_POST['message'] ?? '')));

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Please complete all required fields with a valid email address.']);
    exit;
}

$stmt = db()->prepare('INSERT INTO contact_messages (name, email, request_type, subject, message) VALUES (?, ?, ?, ?, ?)');
$stmt->execute([mb_substr($name, 0, 120), mb_substr($email, 0, 180), $type, mb_substr($subject, 0, 200), mb_substr($message, 0, 3000)]);

echo json_encode(['ok' => true, 'message' => 'Thank you! Your message has been received.']);

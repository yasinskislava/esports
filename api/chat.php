<?php
declare(strict_types=1);
require __DIR__ . '/../lib/chatbot.php';

header('Content-Type: application/json; charset=utf-8');

function reply(int $code, array $body): never
{
    http_response_code($code);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    reply(405, ['error' => 'POST only']);
}

session_start();

$input   = json_decode(file_get_contents('php://input') ?: '', true);
$message = trim((string)($input['message'] ?? ''));
if ($message === '' || mb_strlen($message) > 1000) {
    reply(422, ['error' => 'Message must be 1-1000 characters.']);
}

$now = time();
$_SESSION['chat_times'] = array_values(array_filter($_SESSION['chat_times'] ?? [], fn($t) => $t > $now - 60));
if (count($_SESSION['chat_times']) >= 10) {
    reply(429, ['error' => 'Too many messages. Please wait a minute.']);
}
$_SESSION['chat_times'][] = $now;

$history = $_SESSION['chat_history'] ?? [];
try {
    $answer = ask($message, $history);
    $_SESSION['chat_history'] = $history;
    reply(200, ['reply' => $answer]);
} catch (Throwable $e) {
    error_log('chat.php: ' . $e->getMessage());
    reply(502, ['error' => 'The chatbot is unavailable right now.']);
}

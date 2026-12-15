<?php
declare(strict_types=1);
require __DIR__ . '/../lib/chatbot.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function reply(int $code, array $body): never
{
    http_response_code($code);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

/** The conversation as the widget shows it: [{who: 'user'|'bot', text}]. */
function chat_view(): array
{
    return array_map(
        fn($turn) => ['who' => $turn['role'] === 'user' ? 'user' : 'bot', 'text' => $turn['parts'][0]['text'] ?? ''],
        $_SESSION['chat_history'] ?? []
    );
}

session_start();

// GET: current conversation, so a page opened mid-reply can pick up the answer.
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $body = ['history' => chat_view(), 'seq' => $_SESSION['chat_seq'] ?? 0];
    session_write_close();
    reply(200, $body);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    reply(405, ['error' => 'GET or POST only']);
}

$input = json_decode(file_get_contents('php://input') ?: '', true);

// POST {"reset": true}: start a new conversation.
if (!empty($input['reset'])) {
    $_SESSION['chat_history'] = [];
    $_SESSION['chat_epoch'] = ($_SESSION['chat_epoch'] ?? 0) + 1;
    $_SESSION['chat_seq'] = ($_SESSION['chat_seq'] ?? 0) + 1;
    reply(200, ['ok' => true, 'seq' => $_SESSION['chat_seq']]);
}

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
$epoch = $_SESSION['chat_epoch'] ?? 0;

// Release the session lock while Gemini works, so the visitor can keep browsing.
// Keep running if they navigate away: the answer is saved and shown on the next page.
session_write_close();
ignore_user_abort(true);

$answer = null;
try {
    $answer = ask($message, $history);
} catch (Throwable $e) {
    error_log('chat.php: ' . $e->getMessage());
}

session_start();
if ($answer !== null && ($_SESSION['chat_epoch'] ?? 0) === $epoch) { // skip if reset meanwhile
    $_SESSION['chat_history'] = $history;
}
$_SESSION['chat_seq'] = $seq = ($_SESSION['chat_seq'] ?? 0) + 1;
session_write_close();

$answer === null
    ? reply(502, ['error' => 'The chatbot is unavailable right now.', 'seq' => $seq])
    : reply(200, ['reply' => $answer, 'seq' => $seq]);

<?php
declare(strict_types=1);

require __DIR__ . '/tools.php';

function cfg(string $key, string $default = ''): string
{
    static $env;
    $env ??= parse_ini_file(dirname(__DIR__) . '/.env', false, INI_SCANNER_RAW) ?: [];
    return (string)($env[$key] ?? $default);
}

function db(): PDO
{
    static $pdo;
    return $pdo ??= new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', cfg('DB_HOST', '127.0.0.1'), cfg('DB_NAME', 'esports')),
        cfg('DB_USER', 'root'),
        cfg('DB_PASS'),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
}

function gemini(array $payload): array
{
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/'
         . rawurlencode(cfg('GEMINI_MODEL', 'gemini-3.5-flash-lite')) . ':generateContent';
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'x-goog-api-key: ' . cfg('GEMINI_API_KEY')],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
    ]);
    $raw  = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($raw === false || $code >= 400) {
        throw new RuntimeException("Gemini HTTP $code: " . ($raw ?: curl_error($ch)));
    }
    return json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
}

/** Sends one user message, runs any tool calls, returns the final text. $history is updated in place. */
function ask(string $message, array &$history): string
{
    $system = 'You are the assistant for ' . cfg('SITE_NAME', 'our esports website') . '. Today is ' . date('Y-m-d') . '. '
        . 'Answer questions about teams, players, matches, tournaments, news and shop products using ONLY the tools. '
        . 'Never invent results, scores or stats; the database stores no match scores. '
        . 'If nothing is found, say so. Keep answers short and reply in the user\'s language. '
        . 'Write plain text with no Markdown: the chat window shows text as-is.';

    $contents   = $history;
    $contents[] = ['role' => 'user', 'parts' => [['text' => $message]]];

    for ($step = 0; $step < 5; $step++) {
        $res = gemini([
            'systemInstruction' => ['parts' => [['text' => $system]]],
            'tools'    => [['functionDeclarations' => tool_declarations()]],
            'contents' => $contents,
        ]);

        $content = $res['candidates'][0]['content'] ?? null;
        if (!$content || empty($content['parts'])) {
            throw new RuntimeException('Empty Gemini response: ' . json_encode($res));
        }
        // json_decode turns {} into [] - restore empty objects so the API accepts the turn back.
        foreach ($content['parts'] as &$p) {
            if (isset($p['functionCall']) && empty($p['functionCall']['args'])) {
                $p['functionCall']['args'] = new stdClass();
            }
        }
        unset($p);
        $contents[] = $content; // send back unchanged: keeps thought signatures intact

        $calls = array_column($content['parts'], 'functionCall');
        if (!$calls) {
            $text = trim(implode('', array_column(
                array_filter($content['parts'], fn($p) => empty($p['thought'])), 'text')));
            $history[] = ['role' => 'user', 'parts' => [['text' => $message]]];
            $history[] = ['role' => 'model', 'parts' => [['text' => $text]]];
            $history   = array_slice($history, -12); // last 6 exchanges
            return $text !== '' ? $text : "Sorry, I couldn't find an answer to that.";
        }

        $responses = [];
        foreach ($calls as $call) {
            try {
                $result = ['rows' => run_tool(db(), $call['name'], (array)($call['args'] ?? []))];
            } catch (Throwable $e) {
                error_log('chat tool ' . $call['name'] . ': ' . $e->getMessage());
                $result = ['error' => 'Lookup failed'];
            }
            $fr = ['name' => $call['name'], 'response' => $result];
            if (isset($call['id'])) {
                $fr['id'] = $call['id'];
            }
            $responses[] = ['functionResponse' => $fr];
        }
        $contents[] = ['role' => 'user', 'parts' => $responses];
    }
    return 'Sorry, that took too many steps. Try asking a simpler question.';
}

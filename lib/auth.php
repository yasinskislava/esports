<?php
/**
 * Current user, flash messages and CSRF protection for pages that change data.
 *
 * login.php and signup.php set $_SESSION['user_id'] (log_in()); logout.php clears it.
 * When nobody is in the session the site still acts as DEMO_USER_ID.
 *
 * Require this BEFORE includes/header.php: it starts the session, and the header
 * closes it for writing.
 */
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Create the token now: forms print it after includes/header.php has closed the session for writing.
csrf_token();

const DEMO_USER_ID = 1;

function current_user_id(): int
{
    return (int) ($_SESSION['user_id'] ?? DEMO_USER_ID);
}

/** The signed-in user's row (without the password hash). */
function current_user(PDO $pdo): array
{
    static $user = null;
    if ($user === null) {
        $stmt = $pdo->prepare("SELECT user_id, email, username, role, phone, country, dob, language, currency
                               FROM users WHERE user_id = ?");
        $stmt->execute([current_user_id()]);
        $user = $stmt->fetch();
        if (!$user) {
            http_response_code(500);
            die('The current user does not exist. Import esports_seed.sql or log in again.');
        }
    }
    return $user;
}

/** True when someone has logged in (not the demo fallback). */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Sign the user in. With $remember the session cookie lasts 30 days,
 * otherwise until the browser closes.
 */
function log_in(int $userId, bool $remember = false): void
{
    session_regenerate_id(true); // new session id, so a planted one can't be reused
    $_SESSION['user_id'] = $userId;
    unset($_SESSION['chat_history'], $_SESSION['chat_seq']);

    $params = session_get_cookie_params();
    setcookie(session_name(), session_id(), [
        'expires'  => $remember ? time() + 60 * 60 * 24 * 30 : 0,
        'path'     => $params['path'],
        'domain'   => $params['domain'],
        'secure'   => $params['secure'],
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

/** Sign out: forget everything in the session and start a fresh one. */
function log_out(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
    $params = session_get_cookie_params();
    setcookie(session_name(), session_id(), [
        'expires'  => 0,
        'path'     => $params['path'],
        'domain'   => $params['domain'],
        'secure'   => $params['secure'],
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

/** Remember a one-line message to show on the next page load. */
function flash(string $message, string $type = 'ok'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

/** The pending flash message (and forget it), or null. */
function take_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function redirect(string $url): never
{
    header('Location: ' . $url, true, 303);
    exit;
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

/** Hidden input to put inside every POST form. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(csrf_token()) . '">';
}

/** True when this is a POST with a valid CSRF token; stops the request on a bad token. */
function is_valid_post(): bool
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    if (!hash_equals(csrf_token(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        die('Your session expired. Go back, reload the page and try again.');
    }
    return true;
}

/** A positive integer from the POST body, or null. */
function post_id(string $name): ?int
{
    $value = filter_input(INPUT_POST, $name, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $value ?: null;
}

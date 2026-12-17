<?php
/**
 * Friends, friend requests and blocks between users.
 * Every function returns a message for the user, or throws DomainException with the reason it refused.
 *
 * Rules (the seed follows them too):
 *   friends rows are stored once with user_low_id < user_high_id;
 *   there are no requests between friends or between users where either blocked the other.
 */

/** [low, high] pair for the friends table. */
function friend_pair(int $a, int $b): array
{
    return [min($a, $b), max($a, $b)];
}

function username_of(PDO $pdo, int $userId): string
{
    $stmt = $pdo->prepare("SELECT username FROM users WHERE user_id = ?");
    $stmt->execute([$userId]);
    $name = $stmt->fetchColumn();
    if ($name === false) {
        throw new DomainException('That user does not exist.');
    }
    return $name;
}

function are_friends(PDO $pdo, int $a, int $b): bool
{
    $stmt = $pdo->prepare("SELECT 1 FROM friends WHERE user_low_id = ? AND user_high_id = ?");
    $stmt->execute(friend_pair($a, $b));
    return (bool) $stmt->fetchColumn();
}

/** True when either user has blocked the other. */
function is_blocked_between(PDO $pdo, int $a, int $b): bool
{
    $stmt = $pdo->prepare("SELECT 1 FROM blocks WHERE (blocker_id = ? AND blocked_id = ?) OR (blocker_id = ? AND blocked_id = ?)");
    $stmt->execute([$a, $b, $b, $a]);
    return (bool) $stmt->fetchColumn();
}

/** Make two users friends and clear any requests between them. */
function make_friends(PDO $pdo, int $a, int $b): void
{
    $pdo->beginTransaction();
    $pdo->prepare("INSERT IGNORE INTO friends (user_low_id, user_high_id) VALUES (?, ?)")->execute(friend_pair($a, $b));
    $pdo->prepare("DELETE FROM friend_requests WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)")
        ->execute([$a, $b, $b, $a]);
    $pdo->commit();
}

function send_friend_request(PDO $pdo, int $me, int $other): string
{
    $name = username_of($pdo, $other);
    if ($other === $me) {
        throw new DomainException('You cannot add yourself.');
    }
    if (are_friends($pdo, $me, $other)) {
        throw new DomainException("You and $name are already friends.");
    }
    if (is_blocked_between($pdo, $me, $other)) {
        throw new DomainException("You cannot send $name a friend request.");
    }
    $stmt = $pdo->prepare("SELECT sender_id FROM friend_requests WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)");
    $stmt->execute([$me, $other, $other, $me]);
    $existing = $stmt->fetchColumn();
    if ($existing !== false) {
        if ((int) $existing === $other) { // they already asked: adding them back accepts
            make_friends($pdo, $me, $other);
            return "You and $name are now friends.";
        }
        throw new DomainException("You already sent $name a friend request.");
    }
    $pdo->prepare("INSERT INTO friend_requests (sender_id, receiver_id) VALUES (?, ?)")->execute([$me, $other]);
    return "Friend request sent to $name.";
}

/** The request row if it exists and $me is its receiver (or sender, when $asSender). */
function own_request(PDO $pdo, int $requestId, int $me, bool $asSender = false): array
{
    $column = $asSender ? 'sender_id' : 'receiver_id';
    $stmt = $pdo->prepare("SELECT * FROM friend_requests WHERE request_id = ? AND $column = ?");
    $stmt->execute([$requestId, $me]);
    $request = $stmt->fetch();
    if (!$request) {
        throw new DomainException('That friend request no longer exists.');
    }
    return $request;
}

function accept_friend_request(PDO $pdo, int $me, int $requestId): string
{
    $request = own_request($pdo, $requestId, $me);
    $sender = (int) $request['sender_id'];
    make_friends($pdo, $me, $sender);
    return 'You and ' . username_of($pdo, $sender) . ' are now friends.';
}

function decline_friend_request(PDO $pdo, int $me, int $requestId): string
{
    $request = own_request($pdo, $requestId, $me);
    $pdo->prepare("DELETE FROM friend_requests WHERE request_id = ?")->execute([$requestId]);
    return 'Declined the request from ' . username_of($pdo, (int) $request['sender_id']) . '.';
}

function cancel_friend_request(PDO $pdo, int $me, int $requestId): string
{
    $request = own_request($pdo, $requestId, $me, true);
    $pdo->prepare("DELETE FROM friend_requests WHERE request_id = ?")->execute([$requestId]);
    return 'Cancelled your request to ' . username_of($pdo, (int) $request['receiver_id']) . '.';
}

function remove_friend(PDO $pdo, int $me, int $other): string
{
    $name = username_of($pdo, $other);
    $stmt = $pdo->prepare("DELETE FROM friends WHERE user_low_id = ? AND user_high_id = ?");
    $stmt->execute(friend_pair($me, $other));
    if (!$stmt->rowCount()) {
        throw new DomainException("$name is not on your friends list.");
    }
    return "Removed $name from your friends.";
}

/** Block a user: also ends the friendship and any pending requests between you. */
function block_user(PDO $pdo, int $me, int $other): string
{
    $name = username_of($pdo, $other);
    if ($other === $me) {
        throw new DomainException('You cannot block yourself.');
    }
    $stmt = $pdo->prepare("SELECT 1 FROM blocks WHERE blocker_id = ? AND blocked_id = ?");
    $stmt->execute([$me, $other]);
    if ($stmt->fetchColumn()) {
        throw new DomainException("$name is already blocked.");
    }
    $pdo->beginTransaction();
    $pdo->prepare("INSERT INTO blocks (blocker_id, blocked_id) VALUES (?, ?)")->execute([$me, $other]);
    $pdo->prepare("DELETE FROM friends WHERE user_low_id = ? AND user_high_id = ?")->execute(friend_pair($me, $other));
    $pdo->prepare("DELETE FROM friend_requests WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)")
        ->execute([$me, $other, $other, $me]);
    $pdo->commit();
    return "Blocked $name. They can no longer message you or send you friend requests.";
}

function unblock_user(PDO $pdo, int $me, int $other): string
{
    $name = username_of($pdo, $other);
    $stmt = $pdo->prepare("DELETE FROM blocks WHERE blocker_id = ? AND blocked_id = ?");
    $stmt->execute([$me, $other]);
    if (!$stmt->rowCount()) {
        throw new DomainException("$name is not blocked.");
    }
    return "Unblocked $name.";
}

/** The current user's friends: user_id, username, country, since. */
function friends_of(PDO $pdo, int $me): array
{
    $stmt = $pdo->prepare("SELECT u.user_id, u.username, u.country, f.created_at AS since
                           FROM friends f
                           JOIN users u ON u.user_id = IF(f.user_low_id = ?, f.user_high_id, f.user_low_id)
                           WHERE f.user_low_id = ? OR f.user_high_id = ?
                           ORDER BY u.username");
    $stmt->execute([$me, $me, $me]);
    return $stmt->fetchAll();
}

/**
 * Run one social action from a POST form (field "action" + "user_id" or "request_id"),
 * store the result as a flash message and return to $back.
 */
function handle_social_post(PDO $pdo, int $me, string $back): never
{
    $userId = post_id('user_id') ?? 0;
    $requestId = post_id('request_id') ?? 0;
    try {
        $message = match ($_POST['action'] ?? '') {
            'add'     => send_friend_request($pdo, $me, $userId),
            'accept'  => accept_friend_request($pdo, $me, $requestId),
            'decline' => decline_friend_request($pdo, $me, $requestId),
            'cancel'  => cancel_friend_request($pdo, $me, $requestId),
            'remove'  => remove_friend($pdo, $me, $userId),
            'block'   => block_user($pdo, $me, $userId),
            'unblock' => unblock_user($pdo, $me, $userId),
            default   => throw new DomainException('Unknown action.'),
        };
        flash($message);
    } catch (DomainException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        flash($e->getMessage(), 'err');
    }
    redirect($back);
}

/** A one-button POST form for handle_social_post(). */
function social_button(string $action, string $label, array $fields, string $class = 'btn s', string $confirm = ''): string
{
    $html = '<form class="act" method="post"' . ($confirm !== '' ? ' onsubmit="return confirm(' . htmlspecialchars(json_encode($confirm)) . ')"' : '') . '>'
        . csrf_field()
        . '<input type="hidden" name="action" value="' . htmlspecialchars($action) . '">';
    foreach ($fields as $name => $value) {
        $html .= '<input type="hidden" name="' . htmlspecialchars($name) . '" value="' . (int) $value . '">';
    }
    return $html . '<button type="submit" class="' . htmlspecialchars($class) . '">' . htmlspecialchars($label) . '</button></form>';
}

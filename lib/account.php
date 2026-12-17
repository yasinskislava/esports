<?php
/**
 * Data shared by the account pages (profile, friends, messages, settings):
 * the current user and the counts shown in their header.
 */
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/matches.php';
require_once __DIR__ . '/filters.php';

$user = current_user($pdo);
$uid = (int) $user['user_id'];

$stmt = $pdo->prepare("SELECT
        (SELECT COUNT(*) FROM friends WHERE user_low_id = :a OR user_high_id = :b) AS friends,
        (SELECT COUNT(*) FROM friend_requests WHERE receiver_id = :c) AS requests,
        (SELECT COUNT(*) FROM orders WHERE user_id = :d) AS orders,
        (SELECT COUNT(*) FROM blocks WHERE blocker_id = :e) AS blocked");
$stmt->execute(['a' => $uid, 'b' => $uid, 'c' => $uid, 'd' => $uid, 'e' => $uid]);
$accountCounts = array_map('intval', $stmt->fetch());

// Badge in the profile menu (includes/header.php)
$notificationCount = $accountCounts['requests'];

/** "a friend" / "3 friends" */
function plural(int $n, string $word): string
{
    return $n . ' ' . $word . ($n === 1 ? '' : 's');
}

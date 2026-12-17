<?php
/* PAGE: Profile and notifications   (file: profile.php)   Styles: css/profile.css */
$pageTitle = 'Profile and notifications';
$pageCss = 'profile.css';
$bodyClass = 'signed-in';
$profileTab = 'profile.php';
require_once __DIR__ . '/lib/account.php';
require_once __DIR__ . '/lib/helper.php';

// Notifications: friend requests waiting for an answer, then tournaments starting within 30 days
$stmt = $pdo->prepare("SELECT u.username FROM friend_requests fr JOIN users u ON u.user_id = fr.sender_id
                       WHERE fr.receiver_id = ? ORDER BY fr.request_id DESC");
$stmt->execute([$uid]);
$requestsFrom = $stmt->fetchAll(PDO::FETCH_COLUMN);

$soon = $pdo->query("SELECT tr.tournament_id, tr.title, tr.started_at, g.name AS game
                     FROM tournaments tr JOIN games g USING (game_id)
                     WHERE tr.started_at > CURDATE() AND tr.started_at <= CURDATE() + INTERVAL 30 DAY
                     ORDER BY tr.started_at")->fetchAll();

// Orders with their items and total
$stmt = $pdo->prepare("SELECT o.order_id, o.created_at, o.currency,
                              COUNT(oi.product_id) AS items, COALESCE(SUM(p.price), 0) AS total,
                              GROUP_CONCAT(p.title ORDER BY p.title SEPARATOR ', ') AS titles
                       FROM orders o
                       LEFT JOIN order_items oi ON oi.order_id = o.order_id
                       LEFT JOIN products p ON p.product_id = oi.product_id
                       WHERE o.user_id = ?
                       GROUP BY o.order_id ORDER BY o.created_at DESC, o.order_id DESC LIMIT 10");
$stmt->execute([$uid]);
$orders = $stmt->fetchAll();

$notificationTotal = count($requestsFrom) + count($soon);

require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
<?php require __DIR__ . '/includes/profile-header.php'; ?>

    <!-- Section: Notifications -->
    <section>
      <div class="wrap">
        <div class="grid g2">
          <div class="card">
            <h3 style="margin-bottom:14px">Notifications<?= $notificationTotal ? ' <span class="badge">' . $notificationTotal . '</span>' : '' ?></h3>
            <?php foreach ($requestsFrom as $sender): ?>
            <a class="notif" href="friends.php#requests">
              <span class="spark"></span>
              <div><b><?= htmlspecialchars($sender) ?> sent you a friend request</b><br><small class="mute">Friends · Accept or decline</small></div>
            </a>
            <?php endforeach; ?>
            <?php foreach ($soon as $tournament): ?>
            <a class="notif" href="tournament.php?tournament-id=<?= (int) $tournament['tournament_id'] ?>">
              <span class="spark"></span>
              <div><b><?= htmlspecialchars($tournament['title']) ?> starts <?= htmlspecialchars(mb_strtolower(relative_day($tournament['started_at']))) ?></b><br><small class="mute"><?= htmlspecialchars($tournament['game']) ?> · <?= htmlspecialchars(utilDate($tournament['started_at'])) ?></small></div>
            </a>
            <?php endforeach; ?>
            <?php if (!$notificationTotal): ?>
            <p class="mute">You are all caught up.</p>
            <?php endif; ?>
          </div>
          <div class="grid">
            <div class="card">
              <h3>Account</h3>
              <div class="tg"><span>Email</span><span class="mute"><?= htmlspecialchars($user['email']) ?></span></div>
              <div class="tg"><span>Country</span><span class="mute"><?= htmlspecialchars(country_name($user['country'])) ?></span></div>
              <div class="tg"><span>Language</span><span class="mute"><?= htmlspecialchars(language_name($user['language'])) ?></span></div>
              <div class="tg"><span>Role</span><span class="mute"><?= $user['role'] === 'admin' ? 'Administrator' : 'Member' ?></span></div>
            </div>
            <div class="card">
              <h3>Recent orders</h3>
              <?php foreach ($orders as $order): ?>
              <div class="tg">
                <span><b>#<?= (int) $order['order_id'] ?></b> <?= htmlspecialchars($order['titles'] ?? 'No items') ?><br><small class="mute"><?= htmlspecialchars(date('j M Y', strtotime($order['created_at']))) ?> · <?= plural((int) $order['items'], 'item') ?></small></span>
                <b>£<?= number_format((float) $order['total'], 2) ?></b>
              </div>
              <?php endforeach; ?>
              <?php if (!$orders): ?>
              <p class="mute">No orders yet. <a href="marketplace.php" style="color:var(--gold)">Visit the marketplace</a>.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

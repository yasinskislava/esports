<?php
/* PAGE: Friends   (file: friends.php)   Styles: css/friends.css
   Friends, friend requests (received and sent), blocked users and a user search (?q=). */
$pageTitle = 'Friends';
$pageCss = 'friends.css';
$bodyClass = 'signed-in';
$profileTab = 'friends.php';
require_once __DIR__ . '/lib/account.php';
require_once __DIR__ . '/lib/social.php';

$search = trim((string) ($_GET['q'] ?? ''));

if (is_valid_post()) {
    handle_social_post($pdo, $uid, 'friends.php' . ($search !== '' ? '?q=' . urlencode($search) : ''));
}
$flash = take_flash();

$friends = friends_of($pdo, $uid);

$stmt = $pdo->prepare("SELECT fr.request_id, u.user_id, u.username, u.country
                       FROM friend_requests fr JOIN users u ON u.user_id = fr.sender_id
                       WHERE fr.receiver_id = ? ORDER BY fr.request_id DESC");
$stmt->execute([$uid]);
$received = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT fr.request_id, u.user_id, u.username
                       FROM friend_requests fr JOIN users u ON u.user_id = fr.receiver_id
                       WHERE fr.sender_id = ? ORDER BY fr.request_id DESC");
$stmt->execute([$uid]);
$sent = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT u.user_id, u.username
                       FROM blocks b JOIN users u ON u.user_id = b.blocked_id
                       WHERE b.blocker_id = ? ORDER BY u.username");
$stmt->execute([$uid]);
$blocked = $stmt->fetchAll();

// Search other users (people who blocked you, or you blocked, are left out)
$results = [];
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT u.user_id, u.username, u.country
                           FROM users u
                           WHERE u.username LIKE ? AND u.user_id <> ?
                             AND NOT EXISTS (SELECT 1 FROM blocks b
                                             WHERE (b.blocker_id = u.user_id AND b.blocked_id = ?)
                                                OR (b.blocker_id = ? AND b.blocked_id = u.user_id))
                           ORDER BY u.username LIMIT 12");
    $stmt->execute(['%' . addcslashes($search, '%_\\') . '%', $uid, $uid, $uid]);
    $results = $stmt->fetchAll();
}
$friendIds = array_column($friends, 'user_id');
$sentTo = array_column($sent, 'request_id', 'user_id');
$receivedFrom = array_column($received, 'request_id', 'user_id');

require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
<?php require __DIR__ . '/includes/profile-header.php'; ?>

    <!-- Section: Friends -->
    <section>
      <div class="wrap">
<?php require __DIR__ . '/includes/flash.php'; ?>
        <form class="ctl" method="get" role="search">
          <div class="inp" style="flex:1"><input class="fin" type="search" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Find people by username…" aria-label="Find people by username"></div>
          <button type="submit" class="btn s">Search</button>
        </form>

        <?php if ($search !== ''): ?>
        <div class="sh">
          <div>
            <h2>Results for “<?= htmlspecialchars($search) ?>”</h2>
            <p><a href="friends.php" class="mute">Clear search</a></p>
          </div>
        </div>
        <div class="grid g4">
          <?php foreach ($results as $person): $pid = (int) $person['user_id']; ?>
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="ca" style="width:44px;height:44px"></div>
              <div style="flex:1"><b><?= htmlspecialchars($person['username']) ?></b><br><small class="mute"><?= htmlspecialchars(country_name($person['country'])) ?></small></div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
              <?php if (in_array($pid, array_map('intval', $friendIds), true)): ?>
              <span class="btn s">Friends</span>
              <?php elseif (isset($sentTo[$pid])): ?>
              <?= social_button('cancel', 'Cancel request', ['request_id' => $sentTo[$pid]]) ?>
              <?php elseif (isset($receivedFrom[$pid])): ?>
              <?= social_button('accept', 'Accept request', ['request_id' => $receivedFrom[$pid]], 'btn s g') ?>
              <?php else: ?>
              <?= social_button('add', 'Add friend', ['user_id' => $pid], 'btn s g') ?>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
          <?php if (!$results): ?>
          <p class="empty">Nobody matches that username.</p>
          <?php endif; ?>
        </div>
        <div style="height:36px"></div>
        <?php endif; ?>

        <div class="sh">
          <div>
            <h2>Friends (<?= count($friends) ?>)</h2>
            <p></p>
          </div>
        </div>
        <div class="grid g4">
          <?php foreach ($friends as $friend): ?>
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="ca" style="width:44px;height:44px"></div>
              <div style="flex:1"><b><?= htmlspecialchars($friend['username']) ?></b><br><small class="mute"><?= htmlspecialchars(country_name($friend['country'])) ?> · Friends since <?= htmlspecialchars(date('M Y', strtotime($friend['since']))) ?></small></div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
              <a class="btn s p" href="messages.php?with=<?= (int) $friend['user_id'] ?>">Message</a><?= social_button('remove', 'Remove', ['user_id' => $friend['user_id']], 'btn s', 'Remove ' . $friend['username'] . ' from your friends?') ?>
            </div>
          </div>
          <?php endforeach; ?>
          <?php if (!$friends): ?>
          <p class="empty">No friends yet. Search for people above.</p>
          <?php endif; ?>
        </div>

        <div style="height:36px"></div>
        <div class="sh" id="requests">
          <div>
            <h2>Friend requests (<?= count($received) ?>)</h2>
            <p></p>
          </div>
        </div>
        <div class="grid g4">
          <?php foreach ($received as $request): ?>
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="ca" style="width:44px;height:44px"></div>
              <div><b><?= htmlspecialchars($request['username']) ?></b><br><small class="mute"><?= htmlspecialchars(country_name($request['country'])) ?></small></div>
            </div>
            <div style="display:flex;gap:8px">
              <?= social_button('accept', 'Accept', ['request_id' => $request['request_id']], 'btn s g') ?><?= social_button('decline', 'Decline', ['request_id' => $request['request_id']]) ?>
            </div>
          </div>
          <?php endforeach; ?>
          <?php if (!$received): ?>
          <p class="empty">No friend requests waiting.</p>
          <?php endif; ?>
        </div>

        <div style="height:36px"></div>
        <div class="grid g2">
          <div>
            <div class="sh">
              <div>
                <h2>Sent requests (<?= count($sent) ?>)</h2>
                <p></p>
              </div>
            </div>
            <div class="grid">
              <?php foreach ($sent as $request): ?>
              <div class="card">
                <div class="fav" style="border:0;padding:0">
                  <div class="ca" style="width:40px;height:40px"></div>
                  <div style="flex:1"><b><?= htmlspecialchars($request['username']) ?></b><br><small class="mute">Waiting for an answer</small></div>
                  <?= social_button('cancel', 'Cancel', ['request_id' => $request['request_id']]) ?>
                </div>
              </div>
              <?php endforeach; ?>
              <?php if (!$sent): ?>
              <p class="mute">No requests waiting for an answer.</p>
              <?php endif; ?>
            </div>
          </div>
          <div>
            <div class="sh" id="blocked">
              <div>
                <h2>Blocked users (<?= count($blocked) ?>)</h2>
                <p></p>
              </div>
            </div>
            <div class="grid">
              <?php foreach ($blocked as $person): ?>
              <div class="card">
                <div class="fav" style="border:0;padding:0">
                  <div class="ca" style="width:40px;height:40px"></div>
                  <div style="flex:1"><b><?= htmlspecialchars($person['username']) ?></b></div>
                  <?= social_button('unblock', 'Unblock', ['user_id' => $person['user_id']]) ?>
                </div>
              </div>
              <?php endforeach; ?>
              <?php if (!$blocked): ?>
              <p class="mute">You have not blocked anyone.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

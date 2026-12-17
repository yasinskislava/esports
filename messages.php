<?php
/* PAGE: Messages   (file: messages.php?with=USER_ID)   Styles: css/messages.css
   Conversations are with friends. The database has no messages table yet, so threads start empty;
   blocking works (blocks table). */
$pageTitle = 'Messages';
$pageCss = 'messages.css';
$bodyClass = 'signed-in';
$profileTab = 'messages.php';
require_once __DIR__ . '/lib/account.php';
require_once __DIR__ . '/lib/social.php';

if (is_valid_post()) {
    // Blocking someone ends the conversation, so go back to the list
    handle_social_post($pdo, $uid, 'messages.php');
}
$flash = take_flash();

$search = trim((string) ($_GET['q'] ?? ''));
$friends = friends_of($pdo, $uid);
if ($search !== '') {
    $friends = array_values(array_filter($friends, fn($f) => mb_stripos($f['username'], $search) !== false));
}

$withId = query_id('with');
$partner = null;
foreach ($friends as $friend) {
    if ((int) $friend['user_id'] === $withId) {
        $partner = $friend;
    }
}
$partner ??= $friends[0] ?? null;

require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
<?php require __DIR__ . '/includes/profile-header.php'; ?>

    <!-- Section: Conversations -->
    <section>
      <div class="wrap">
<?php require __DIR__ . '/includes/flash.php'; ?>
        <div class="ps">
          <div class="card" style="padding:0">
            <form style="padding:12px" method="get" role="search">
              <div class="inp" style="margin:0"><input class="fin" type="search" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search conversations" aria-label="Search conversations"></div>
            </form>
            <?php foreach ($friends as $friend): $isOn = $partner && $friend['user_id'] === $partner['user_id']; ?>
            <a class="cv<?= $isOn ? ' on' : '' ?>" href="messages.php?with=<?= (int) $friend['user_id'] ?><?= $search !== '' ? '&amp;q=' . urlencode($search) : '' ?>"<?= $isOn ? ' aria-current="true"' : '' ?>>
              <div class="ca" style="width:38px;height:38px"></div>
              <div style="flex:1"><b><?= htmlspecialchars($friend['username']) ?></b><br><small class="mute"><?= htmlspecialchars(country_name($friend['country'])) ?></small></div>
            </a>
            <?php endforeach; ?>
            <?php if (!$friends): ?>
            <p class="mute" style="padding:0 16px 12px"><?= $search !== '' ? 'No friends match that name.' : 'Add friends to start a conversation.' ?> <a href="friends.php" style="color:var(--gold)">Find people</a></p>
            <?php endif; ?>
          </div>
          <?php if ($partner): ?>
          <div class="card" style="padding:0">
            <div class="cv">
              <div class="ca" style="width:38px;height:38px"></div>
              <div style="flex:1"><b><?= htmlspecialchars($partner['username']) ?></b><br><small class="mute">Friends since <?= htmlspecialchars(date('j M Y', strtotime($partner['since']))) ?></small></div>
            </div>
            <div style="padding:12px 16px;min-height:200px">
              <p class="mute">No messages yet. Say hi to <?= htmlspecialchars($partner['username']) ?>!</p>
            </div>
            <div class="cin">
              <div class="inp">
                <span class="mute">Write a message</span><span><svg class="i" aria-hidden="true"><use href="#icon-smile"/></svg></span>
              </div>
            </div>
          </div>
          <div class="grid">
            <div class="card">
              <h3>Block this user</h3>
              <p>
                They can no longer message you or send you friend requests, and they are removed from your friends. They are not told you blocked them.
              </p>
              <div style="margin-top:12px"><?= social_button('block', 'Block ' . $partner['username'], ['user_id' => $partner['user_id']], 'btn s', 'Block ' . $partner['username'] . '?') ?></div>
            </div>
            <div class="card gb">
              <h3>Report this user</h3>
              <p style="margin-bottom:8px">Choose a reason.</p>
              <div class="ck"><span class="box on"></span><span>Harassment or bullying</span></div>
              <div class="ck"><span class="box"></span><span>Hate speech</span></div>
              <div class="ck"><span class="box"></span><span>Spam</span></div>
              <div class="ck"><span class="box"></span><span>Inappropriate behaviour</span></div>
              <div class="ck"><span class="box"></span><span>Scam or fraud</span></div>
              <div class="ck"><span class="box"></span><span>Terms of Service violation</span></div>
              <div class="ck"><span class="box"></span><span>Other</span></div>
              <div class="inp" style="height:70px;align-items:flex-start;margin-top:10px">
                <span class="mute">Add more detail (optional)</span>
              </div>
              <a class="btn s g" role="button" tabindex="0">Submit report</a>
              <p class="note">Reports are stored for the moderation team. This needs a moderation backend.</p>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

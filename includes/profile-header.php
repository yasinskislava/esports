<?php
/**
 * Top of the account pages: avatar, name, counts and the section chips.
 * Needs lib/account.php ($user, $accountCounts). Set $profileTab to the current file, e.g. 'friends.php'.
 */
$profileTabs = [
    'profile.php'  => 'Overview',
    'friends.php'  => 'Friends',
    'messages.php' => 'Messages',
    'settings.php' => 'Settings',
];
?>
    <div class="wrap ph">
      <div class="fav" style="border:0">
        <div class="avbig"><svg class="i" aria-hidden="true"><use href="#icon-star-gold"/></svg></div>
        <div style="flex:1">
          <h1 style="font-size:34px"><?= htmlspecialchars($user['username']) ?></h1>
          <p style="margin:2px 0"><?= $user['role'] === 'admin' ? 'Administrator · ' : '' ?><?= htmlspecialchars(country_name($user['country'])) ?> · <?= htmlspecialchars(language_name($user['language'])) ?></p>
          <small class="mute"><?= plural($accountCounts['friends'], 'friend') ?> · <?= plural($accountCounts['requests'], 'friend request') ?> · <?= plural($accountCounts['orders'], 'order') ?></small>
        </div>
        <a class="btn s" href="settings.php">Edit profile</a>
      </div>
      <div class="chips" style="margin:18px 0 0">
        <?php foreach ($profileTabs as $file => $label): ?><a class="chip<?= $file === $profileTab ? ' on' : '' ?>" href="<?= $file ?>"<?= $file === $profileTab ? ' aria-current="page"' : '' ?>><?= $label ?></a><?php endforeach; ?>

      </div>
    </div>

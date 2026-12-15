<?php
/* PAGE: Profile and notifications   (file: profile.php)   Styles: css/profile.css */
$pageTitle = 'Profile and notifications';
$pageCss = 'profile.css';
$bodyClass = 'signed-in';
require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
    <div class="wrap ph">
      <div class="fav" style="border:0">
        <div class="avbig"><svg class="i" aria-hidden="true"><use href="#icon-star-gold"/></svg></div>
        <div style="flex:1">
          <h1 style="font-size:34px">kira_77</h1>
          <p style="margin:2px 0">Valorant fan · Nova supporter · London</p>
          <small class="mute">128 friends · 2.4K followers · 87 following</small>
        </div>
        <a class="btn s" href="settings.php">Edit profile</a>
      </div>
      <div class="chips" style="margin:18px 0 0">
        <a class="chip on" href="profile.php">Overview</a><a class="chip" href="friends.php">Friends and followers</a><a class="chip" href="messages.php">Messages</a><a class="chip" href="settings.php">Settings</a>
      </div>
    </div>

    <!-- Section: Notifications 3 -->
    <section>
      <div class="wrap">
        <div class="grid g2">
          <div class="card">
            <h3 style="margin-bottom:14px">Notifications <span class="badge">3</span></h3>
            <div class="notif">
              <span class="spark"></span>
              <div><b>Nova vs Eclipse starts in 15 minutes</b><br><small class="mute">Valorant · Grand Final</small></div>
            </div>
            <div class="notif">
              <span class="spark"></span>
              <div><b>Apex Masters tickets are on sale</b><br><small class="mute">Marketplace · 1h ago</small></div>
            </div>
            <div class="notif">
              <span class="spark"></span>
              <div>
                <b>Gemini picked a tournament for you: Northern Open</b><br><small class="mute">Recommendation · 3h ago</small>
              </div>
            </div>
            <div class="notif">
              <span class="spark"></span>
              <div><b>Your weekly esports recap is ready</b><br><small class="mute">Recap · Yesterday</small></div>
            </div>
          </div>
          <div class="grid">
            <div class="card">
              <h3>Notification preferences</h3>
              <div class="tg">
                <span>Match starting alerts</span><span class="sw on" role="switch" aria-checked="true" aria-label="Match starting alerts" tabindex="0"></span>
              </div>
              <div class="tg">
                <span>Tournament reminders</span><span class="sw on" role="switch" aria-checked="true" aria-label="Tournament reminders" tabindex="0"></span>
              </div>
              <div class="tg">
                <span>Gemini recommendations</span><span class="sw on" role="switch" aria-checked="true" aria-label="Gemini recommendations" tabindex="0"></span>
              </div>
              <div class="tg">
                <span>Marketplace offers</span><span class="sw" role="switch" aria-checked="false" aria-label="Marketplace offers" tabindex="0"></span>
              </div>
            </div>
            <div class="card">
              <h3>Favourites</h3>
              <div class="chips" style="margin:10px 0 0">
                <span class="chip on" role="button" tabindex="0" aria-pressed="true">Nova</span><span class="chip on" role="button" tabindex="0" aria-pressed="true">Valorant</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Eclipse</span><span class="chip" role="button" tabindex="0" aria-pressed="false">+ Add</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

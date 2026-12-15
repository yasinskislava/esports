<?php
/* PAGE: Settings   (file: settings.php)   Styles: css/account-settings.css */
$pageTitle = 'Settings';
$pageCss = 'account-settings.css';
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
        <a class="chip" href="profile.php">Overview</a><a class="chip" href="friends.php">Friends and followers</a><a class="chip" href="messages.php">Messages</a><a class="chip on" href="settings.php">Settings</a>
      </div>
    </div>

    <!-- Section: Account -->
    <section>
      <div class="wrap">
        <div class="grid g2" style="align-items:start">
          <div class="grid">
            <div class="card">
              <h3 style="margin-bottom:8px">Account</h3>
              <div class="tg"><span>Username</span><span class="mute">kira_77 · Change</span></div>
              <div class="tg"><span>Email</span><span class="mute">kira@example.com · Change</span></div>
              <div class="tg"><span>Password</span><span class="mute">Last changed 3 months ago · Change</span></div>
              <p class=note>Changing your email or password sends a 6-digit code to your current email first.</p>
              <div class=chips style='margin-top:10px'>
                <span class=chip>_</span><span class=chip>_</span><span class=chip>_</span><span class=chip>_</span><span class=chip>_</span><span class=chip>_</span>
              </div>
            </div>
            <div class="card">
              <h3 style="margin-bottom:8px">Profile</h3>
              <div class="fav" style="border:0">
                <div class="avbig"><svg class="i" aria-hidden="true"><use href="#icon-star-gold"/></svg></div>
                <a class="btn s" role="button" tabindex="0">Upload picture</a>
              </div>
              <div class="inp" style="height:80px;align-items:flex-start;margin-top:8px">Valorant fan · Nova supporter · London</div>
            </div>
            <div class="card">
              <h3 style="margin-bottom:8px">Region, language and currency</h3>
              <div class="fl">
                <label for="fi11">Region / country *</label>
                <div class="inp">
                  <input id="fi11" class="fin" value="United Kingdom" readonly role="combobox" aria-haspopup="listbox" aria-expanded="false"><span class="mute"><svg class="i" aria-hidden="true"><use href="#icon-chevron-down"/></svg></span>
                </div>
              </div>
              <div class="fl">
                <label for="fi12">Language *</label>
                <div class="inp">
                  <input id="fi12" class="fin" value="English (UK)" readonly role="combobox" aria-haspopup="listbox" aria-expanded="false"><span class="mute"><svg class="i" aria-hidden="true"><use href="#icon-chevron-down"/></svg></span>
                </div>
              </div>
              <div class="fl">
                <label for="fi13">Marketplace currency *</label>
                <div class="inp">
                  <input id="fi13" class="fin" value="GBP (£)" readonly role="combobox" aria-haspopup="listbox" aria-expanded="false"><span class="mute"><svg class="i" aria-hidden="true"><use href="#icon-chevron-down"/></svg></span>
                </div>
                <small>Applied to prices across the marketplace and subscriptions.</small>
              </div>
            </div>
          </div>
          <div class="grid">
            <div class="card">
              <h3>Notifications</h3>
              <div class="tg">
                <span>Match starting alerts</span><span class="sw on" role="switch" aria-checked="true" aria-label="Match starting alerts" tabindex="0"></span>
              </div>
              <div class="tg">
                <span>Friend requests</span><span class="sw on" role="switch" aria-checked="true" aria-label="Friend requests" tabindex="0"></span>
              </div>
              <div class="tg">
                <span>Messages</span><span class="sw on" role="switch" aria-checked="true" aria-label="Messages" tabindex="0"></span>
              </div>
              <div class="tg">
                <span>Marketplace offers</span><span class="sw" role="switch" aria-checked="false" aria-label="Marketplace offers" tabindex="0"></span>
              </div>
            </div>
            <div class="card">
              <h3>Privacy</h3>
              <div class="tg">
                <span>Anyone can follow me</span><span class="sw on" role="switch" aria-checked="true" aria-label="Anyone can follow me" tabindex="0"></span>
              </div>
              <div class="tg">
                <span>Only friends can message me</span><span class="sw on" role="switch" aria-checked="true" aria-label="Only friends can message me" tabindex="0"></span>
              </div>
              <div class="tg">
                <span>Show when I am online</span><span class="sw" role="switch" aria-checked="false" aria-label="Show when I am online" tabindex="0"></span>
              </div>
              <div class="tg">
                <span>Show my watch history</span><span class="sw" role="switch" aria-checked="false" aria-label="Show my watch history" tabindex="0"></span>
              </div>
              <p class="note">Blocked users: 2 · Manage</p>
            </div>
            <div class="card">
              <h3>Appearance and accessibility</h3>
              <p class="note" style="margin:6px 0 10px">Switch light or dark mode with the toggle in the top bar.</p>
              <div class="chips" style="margin:0 0 8px">
                <span class="chip on" role="button" tabindex="0" aria-pressed="true">Dark</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Light</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Use device setting</span>
              </div>
              <div class="tg">
                <span>Screen reader friendly mode</span><span class="sw on" role="switch" aria-checked="true" aria-label="Screen reader friendly mode" tabindex="0"></span>
              </div>
              <div class="tg">
                <span>Read live captions aloud</span><span class="sw" role="switch" aria-checked="false" aria-label="Read live captions aloud" tabindex="0"></span>
              </div>
              <div class="tg">
                <span>Larger text</span><span class="sw" role="switch" aria-checked="false" aria-label="Larger text" tabindex="0"></span>
              </div>
              <div class="tg">
                <span>High contrast</span><span class="sw" role="switch" aria-checked="false" aria-label="High contrast" tabindex="0"></span>
              </div>
              <div class="tg">
                <span>Reduce motion</span><span class="sw" role="switch" aria-checked="false" aria-label="Reduce motion" tabindex="0"></span>
              </div>
              <p class="note">Keyboard: Tab and Shift+Tab move between items. Enter or Space activates. Esc closes menus.</p>
            </div>
            <div class="card">
              <h3>Security</h3>
              <div class="tg">
                <span>Two-step verification</span><span class="sw on" role="switch" aria-checked="true" aria-label="Two-step verification" tabindex="0"></span>
              </div>
              <div class="tg"><span>Active sessions</span><span class="mute">2 devices · Manage</span></div>
              <a class="btn s" href="index.php" style="margin-top:12px">Log out</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

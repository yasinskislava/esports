<?php
/* PAGE: Messages   (file: messages.php)   Styles: css/messages.css */
$pageTitle = 'Messages';
$pageCss = 'messages.css';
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
        <a class="chip" href="profile.php">Overview</a><a class="chip" href="friends.php">Friends and followers</a><a class="chip on" href="messages.php">Messages</a><a class="chip" href="settings.php">Settings</a>
      </div>
    </div>

    <!-- Section: Block this user -->
    <section>
      <div class="wrap">
        <div class="ps">
          <div class="card" style="padding:0">
            <div style="padding:12px"><div class="inp" style="margin:0">Search conversations</div></div>
            <div class="cv on">
              <div class="ca" style="width:38px;height:38px"></div>
              <div style="flex:1"><b>NeonPilot</b><br><small class="mute">See you in the final!</small></div>
            </div>
            <div class="cv">
              <div class="ca" style="width:38px;height:38px"></div>
              <div style="flex:1"><b>Zerøfox</b><br><small class="mute">gg</small></div>
            </div>
            <div class="cv">
              <div class="ca" style="width:38px;height:38px"></div>
              <div style="flex:1"><b>Vyk</b><br><small class="mute">Muted conversation</small></div>
              <svg class="i" aria-hidden="true"><use href="#icon-bell-off"/></svg>
            </div>
            <div class="cv">
              <div class="ca" style="width:38px;height:38px"></div>
              <div style="flex:1"><b>pulsegirl</b><br><small class="mute">Want to watch together?</small></div>
            </div>
          </div>
          <div class="card" style="padding:0">
            <div class="cv">
              <div class="ca" style="width:38px;height:38px"></div>
              <div style="flex:1"><b>NeonPilot</b><br><small class="mute">Online</small></div>
              <a class="btn s" role="button" tabindex="0">View profile</a><span class="ca" style="background:var(--panel2);width:30px;height:30px;display:grid;place-items:center"><svg class="i" aria-hidden="true"><use href="#icon-more"/></svg></span>
            </div>
            <div class="mm" style="margin:4px 12px 0auto;margin-left:auto;margin-right:12px">
              <a role="button" tabindex="0">View profile</a><a role="button" tabindex="0">Mute conversation</a><a role="button" tabindex="0">Hide conversation</a><a role="button" tabindex="0">Block user</a><a role="button" tabindex="0">Report user</a>
            </div>
            <div style="padding:12px 16px;min-height:200px">
              <div class="bub">Are you watching the final tonight?</div>
              <div class="bub u">Yes! Nova are going to win it</div>
              <div class="bub">See you in the final!</div>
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
                They can no longer message you and are not told you blocked them. Other interactions follow your privacy settings.
              </p>
              <a class="btn s" style="margin-top:12px" role="button" tabindex="0">Block NeonPilot</a>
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
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

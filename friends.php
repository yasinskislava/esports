<?php
/* PAGE: Friends and followers   (file: friends.php)   Styles: css/friends.css */
$pageTitle = 'Friends and followers';
$pageCss = 'friends.css';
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
        <a class="chip" href="profile.php">Overview</a><a class="chip on" href="friends.php">Friends and followers</a><a class="chip" href="messages.php">Messages</a><a class="chip" href="settings.php">Settings</a>
      </div>
    </div>

    <!-- Section: Friends (128) -->
    <section>
      <div class="wrap">
        <div class="ctl"><div class="inp" style="flex:1"><span class="mute">Search friends…</span></div></div>
        <div class="sh">
          <div>
            <h2>Friends (128)</h2>
            <p></p>
          </div>
        </div>
        <div class="grid g4">
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="ca" style="width:44px;height:44px"></div>
              <span class="od"></span>
              <div style="flex:1"><b>NeonPilot</b><br><small class="mute">Playing Valorant</small></div>
            </div>
            <div style="display:flex;gap:8px">
              <a class="btn s p" href="messages.php">Message</a><a class="btn s" role="button" tabindex="0">Profile</a><a class="btn s" role="button" tabindex="0">Remove</a>
            </div>
          </div>
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="ca" style="width:44px;height:44px"></div>
              <span class="od"></span>
              <div style="flex:1"><b>Zerøfox</b><br><small class="mute">Watching the Grand Final</small></div>
            </div>
            <div style="display:flex;gap:8px">
              <a class="btn s p" href="messages.php">Message</a><a class="btn s" role="button" tabindex="0">Profile</a><a class="btn s" role="button" tabindex="0">Remove</a>
            </div>
          </div>
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="ca" style="width:44px;height:44px"></div>
              <span class="od"></span>
              <div style="flex:1"><b>Vyk</b><br><small class="mute">Online</small></div>
            </div>
            <div style="display:flex;gap:8px">
              <a class="btn s p" href="messages.php">Message</a><a class="btn s" role="button" tabindex="0">Profile</a><a class="btn s" role="button" tabindex="0">Remove</a>
            </div>
          </div>
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="ca" style="width:44px;height:44px"></div>
              <span class="od"></span>
              <div style="flex:1"><b>pulsegirl</b><br><small class="mute">Last seen 2h ago</small></div>
            </div>
            <div style="display:flex;gap:8px">
              <a class="btn s p" href="messages.php">Message</a><a class="btn s" role="button" tabindex="0">Profile</a><a class="btn s" role="button" tabindex="0">Remove</a>
            </div>
          </div>
        </div>
        <div style="height:36px"></div>
        <div class="sh">
          <div>
            <h2>Friend requests (2)</h2>
            <p></p>
          </div>
        </div>
        <div class="grid g4">
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="ca" style="width:44px;height:44px"></div>
              <div><b>ranked_rex</b><br><small class="mute">3 mutual friends</small></div>
            </div>
            <div style="display:flex;gap:8px">
              <a class="btn s g" role="button" tabindex="0">Accept</a><a class="btn s" role="button" tabindex="0">Decline</a>
            </div>
          </div>
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="ca" style="width:44px;height:44px"></div>
              <div><b>vortexfan</b><br><small class="mute">Follows you</small></div>
            </div>
            <div style="display:flex;gap:8px">
              <a class="btn s g" role="button" tabindex="0">Accept</a><a class="btn s" role="button" tabindex="0">Decline</a>
            </div>
          </div>
        </div>
        <div style="height:36px"></div>
        <div class="grid g2">
          <div>
            <div class="sh">
              <div>
                <h2>Followers (2.4K)</h2>
                <p></p>
              </div>
            </div>
            <div class="grid">
              <div class="card">
                <div class="fav" style="border:0;padding:0">
                  <div class="ca" style="width:40px;height:40px"></div>
                  <div style="flex:1"><b>esports_anna</b></div>
                  <a class="btn s" role="button" tabindex="0">Follow back</a>
                </div>
              </div>
              <div class="card">
                <div class="fav" style="border:0;padding:0">
                  <div class="ca" style="width:40px;height:40px"></div>
                  <div style="flex:1"><b>clutchking</b></div>
                  <a class="btn s" role="button" tabindex="0">Following</a>
                </div>
              </div>
              <div class="card">
                <div class="fav" style="border:0;padding:0">
                  <div class="ca" style="width:40px;height:40px"></div>
                  <div style="flex:1"><b>rl_marcus</b></div>
                  <a class="btn s" role="button" tabindex="0">Follow back</a>
                </div>
              </div>
              <div class="card">
                <div class="fav" style="border:0;padding:0">
                  <div class="ca" style="width:40px;height:40px"></div>
                  <div style="flex:1"><b>nova_fan_88</b></div>
                  <a class="btn s" role="button" tabindex="0">Following</a>
                </div>
              </div>
            </div>
          </div>
          <div>
            <div class="sh">
              <div>
                <h2>Following (87)</h2>
                <p></p>
              </div>
            </div>
            <div class="grid">
              <div class="card">
                <div class="fav" style="border:0;padding:0">
                  <div class="ca" style="width:40px;height:40px"></div>
                  <div style="flex:1"><b>esports_anna</b></div>
                  <a class="btn s" role="button" tabindex="0">Follow back</a>
                </div>
              </div>
              <div class="card">
                <div class="fav" style="border:0;padding:0">
                  <div class="ca" style="width:40px;height:40px"></div>
                  <div style="flex:1"><b>clutchking</b></div>
                  <a class="btn s" role="button" tabindex="0">Following</a>
                </div>
              </div>
              <div class="card">
                <div class="fav" style="border:0;padding:0">
                  <div class="ca" style="width:40px;height:40px"></div>
                  <div style="flex:1"><b>rl_marcus</b></div>
                  <a class="btn s" role="button" tabindex="0">Follow back</a>
                </div>
              </div>
              <div class="card">
                <div class="fav" style="border:0;padding:0">
                  <div class="ca" style="width:40px;height:40px"></div>
                  <div style="flex:1"><b>nova_fan_88</b></div>
                  <a class="btn s" role="button" tabindex="0">Following</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

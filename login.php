<?php
/* PAGE: Log in   (file: login.php)   Styles: css/login.css */
$pageTitle = 'Log in';
$pageCss = 'login.css';
require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">

    <!-- Section: Welcome back -->
    <section>
      <div class="wrap">
        <div class="auth2">
          <div class="l">
            <span class="star" style="width:44px;height:44px"></span>
            <h2 style="font-size:32px;margin:16px 0 8px">Welcome back</h2>
            <p class="mute">Log in to continue watching.</p>
            <div style="margin-top:22px">
              <div class="ck">
                <b><svg class="i" aria-hidden="true"><use href="#icon-check"/></svg></b><span>Catch up on any match with Gemini</span>
              </div>
              <div class="ck">
                <b><svg class="i" aria-hidden="true"><use href="#icon-check"/></svg></b><span>Follow your favourite teams and players</span>
              </div>
              <div class="ck">
                <b><svg class="i" aria-hidden="true"><use href="#icon-check"/></svg></b><span>Shop jerseys and tickets in your currency</span>
              </div>
            </div>
          </div>
          <div class="r">
            <h3 style="font-size:24px;margin-bottom:18px">Log in</h3>
            <div class="fl">
              <label for="fi1">Email or username *</label>
              <div class="inp"><input id="fi1" class="fin" value="kira_77" readonly></div>
            </div>
            <div class="fl">
              <label for="fi2">Password *</label>
              <div class="inp">
                <input id="fi2" class="fin" value="••••••••••" readonly><button type="button" class="x" aria-label="Show password">Show</button>
              </div>
            </div>
            <div class="rb">
              <div class="ck"><span class="box on"></span><span>Remember me</span></div>
              <a class="note" style="margin:0" role="button" tabindex="0">Forgot password?</a>
            </div>
            <a class="btn g" href="profile.php" style="width:100%;justify-content:center;margin:16px 0">Log in</a>
            <div class="inp" style="justify-content:center">Continue with Google</div>
            <p class="note">New to Star Streams? <a href="signup.php" style="color:var(--gold)">Sign up</a></p>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

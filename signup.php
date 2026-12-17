<?php
/* PAGE: Sign up   (file: signup.php)   Styles: css/signup.css */
$pageTitle = 'Sign up';
$pageCss = 'signup.css';
require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">

    <!-- Section: Join Star Streams -->
    <section>
      <div class="wrap">
        <div class="auth2">
          <div class="l">
            <span class="star" style="width:44px;height:44px"></span>
            <h2 style="font-size:32px;margin:16px 0 8px">Join Star Streams</h2>
            <p class="mute">Create your account in under a minute.</p>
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
              <div class="card" style="margin-top:22px">
                <h3 style="font-size:16px">Your regional defaults</h3>
                <div class="tw">
                  <table class="t" style="min-width:0">
                    <tr>
                      <th>Region</th>
                      <th>Language</th>
                      <th>Currency</th>
                    </tr>
                    <tr>
                      <td>United Kingdom</td>
                      <td>English</td>
                      <td><b>GBP (£)</b></td>
                    </tr>
                    <tr>
                      <td>United States</td>
                      <td>English</td>
                      <td><b>USD ($)</b></td>
                    </tr>
                    <tr>
                      <td>France</td>
                      <td>Français</td>
                      <td><b>EUR (€)</b></td>
                    </tr>
                    <tr>
                      <td>Japan</td>
                      <td>日本語</td>
                      <td><b>JPY (¥)</b></td>
                    </tr>
                  </table>
                </div>
                <p class="note">Language and currency can be changed later in settings.</p>
              </div>
            </div>
          </div>
          <div class="r">
            <h3 style="font-size:24px;margin-bottom:18px">Create account</h3>
            <div class="f2">
              <div class="fl">
                <label for="fi3">Email address *</label>
                <div class="inp"><input id="fi3" class="fin" value="you@example.com" readonly></div>
                <small>We will send a verification link.</small>
              </div>
              <div class="fl">
                <label for="fi4">Username *</label>
                <div class="inp"><input id="fi4" class="fin" value="kira_77" readonly></div>
                <small><svg class="i" aria-hidden="true"><use href="#icon-check"/></svg> Available. Usernames must be unique.</small>
              </div>
              <div class="fl">
                <label for="fi5">Phone number (optional)</label>
                <div class="inp"><input id="fi5" class="fin" value="+44 7700 900123" readonly></div>
              </div>
              <div class="fl">
                <label for="fi6">Region / country *</label>
                <div class="inp">
                  <input id="fi6" class="fin" value="United Kingdom" readonly role="combobox" aria-haspopup="listbox" aria-expanded="false"><span class="mute"><svg class="i" aria-hidden="true"><use href="#icon-chevron-down"/></svg></span>
                </div>
              </div>
              <div class="fl">
                <label for="fi7">Preferred language *</label>
                <div class="inp">
                  <input id="fi7" class="fin" value="English (UK)" readonly role="combobox" aria-haspopup="listbox" aria-expanded="false"><span class="mute"><svg class="i" aria-hidden="true"><use href="#icon-chevron-down"/></svg></span>
                </div>
                <small>Languages available in United Kingdom</small>
              </div>
              <div class="fl">
                <label for="fi8">Date of birth *</label>
                <div class="inp"><input id="fi8" class="fin" value="14 / 03 / 2005" readonly></div>
                <small>You must be 16 or over.</small>
              </div>
            </div>
            <div class="f2">
              <div>
                <div class="fl">
                  <label for="fi9">Password *</label>
                  <div class="inp">
                    <input id="fi9" class="fin" value="••••••••••••" readonly><button type="button" class="x" aria-label="Show password">Show</button>
                  </div>
                </div>
                <div class="meter"><i class="on"></i><i class="on"></i><i class="on"></i><i></i></div>
                <small class="mute">Strength: Strong</small>
              </div>
              <div>
                <div class="fl">
                  <label for="fi10">Confirm password *</label>
                  <div class="inp">
                    <input id="fi10" class="fin" value="••••••••••••" readonly><button type="button" class="x" aria-label="Show password">Show</button>
                  </div>
                  <small><svg class="i" aria-hidden="true"><use href="#icon-check"/></svg> Passwords match</small>
                </div>
              </div>
            </div>
            <div class="ck">
              <b><svg class="i" aria-hidden="true"><use href="#icon-check"/></svg></b><span>At least 9 characters</span>
            </div>
            <div class="ck">
              <b><svg class="i" aria-hidden="true"><use href="#icon-check"/></svg></b><span>Upper and lower case letters</span>
            </div>
            <div class="ck">
              <b><svg class="i" aria-hidden="true"><use href="#icon-check"/></svg></b><span>A number and a special character</span>
            </div>
            <div style="margin-top:10px">
              <div class="ck"><input class="box on" type="checkbox"/><span>I agree to the Terms of Service and Privacy Policy</span></div>
            </div>
            <a class="btn g" href="profile.php" style="width:100%;justify-content:center;margin:14px 0">Create account</a>
            <p class="note">Already have an account? <a href="login.php" style="color:var(--gold)">Log in</a></p>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

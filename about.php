<?php
/* PAGE: About and contact   (file: about.php)   Styles: css/about.css */
$pageTitle = 'About and contact';
$pageCss = 'about.css';
$activeTab = 'about.php';
require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
    <div class="wrap ph">
      <h1>About and contact</h1>
      <p>About the National eSports League, and how to get support.</p>
    </div>

    <!-- Section: About the NeSL -->
    <section>
      <div class="wrap">
        <div class="grid g2">
          <div class="card gb">
            <h3>About the NeSL</h3>
            <p style="margin-top:8px;color:var(--text2)">
              The NeSL runs competitive esports tournaments and streams matches to fans in the UK and around the world. We partner with game publishers and sponsors, and work with Google Gemini to make esports easier to follow and more inclusive.
            </p>
            <div class="grid g3" style="margin-top:16px">
              <div>
                <div class="big" style="font-size:30px">120+</div>
                <small class="mute">events</small>
              </div>
              <div>
                <div class="big" style="font-size:30px">38</div>
                <small class="mute">partners</small>
              </div>
              <div>
                <div class="big" style="font-size:30px">11</div>
                <small class="mute">languages</small>
              </div>
            </div>
          </div>
          <div class="card">
            <h3 style="margin-bottom:14px">Contact us</h3>
            <div class="inp">Your name</div>
            <div class="inp">Email address</div>
            <div class="inp" style="height:90px">How can we help?</div>
            <a class="btn p" role="button" tabindex="0">Send message</a>
          </div>
        </div>
        <div class="grid g3" style="margin-top:18px">
          <div class="card">
            <h3>Support</h3>
            <p>support@nesl.example</p>
          </div>
          <div class="card">
            <h3>Sponsors and partners</h3>
            <p>partners@nesl.example</p>
          </div>
          <div class="card">
            <h3>Accessibility</h3>
            <p>Captions, translation and audio description on every stream.</p>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

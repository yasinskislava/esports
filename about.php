<?php
/* PAGE: About and contact   (file: about.php)   Styles: css/about.css */
$pageTitle = 'About and contact';
$pageCss = 'about.css';
$activeTab = 'about.php';
require_once __DIR__ . '/lib/auth.php';

$contact = ['name' => '', 'email' => '', 'message' => ''];
$error = null;

if (is_valid_post()) {
    foreach ($contact as $field => $_) {
        $contact[$field] = trim((string) ($_POST[$field] ?? ''));
    }
    if ($contact['name'] === '' || $contact['email'] === '' || $contact['message'] === '') {
        $error = 'Fill in your name, email address and message.';
    } elseif (!filter_var($contact['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } else {
        // Prototype: messages are not stored or sent anywhere yet.
        flash('Thanks, ' . $contact['name'] . '! We will get back to you soon.');
        redirect('about.php#contact');
    }
}
$flash = $error !== null ? ['message' => $error, 'type' => 'err'] : take_flash();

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
          <form class="card" id="contact" method="post" action="about.php#contact" novalidate>
            <?= csrf_field() ?>
            <h3 style="margin-bottom:14px">Contact us</h3>
<?php require __DIR__ . '/includes/flash.php'; ?>
            <div class="fl">
              <label for="name">Your name</label>
              <div class="inp"><input id="name" class="fin" type="text" name="name" value="<?= htmlspecialchars($contact['name']) ?>" required maxlength="100" autocomplete="name"></div>
            </div>
            <div class="fl">
              <label for="email">Email address</label>
              <div class="inp"><input id="email" class="fin" type="email" name="email" value="<?= htmlspecialchars($contact['email']) ?>" required maxlength="255" autocomplete="email"></div>
            </div>
            <div class="fl">
              <label for="message">How can we help?</label>
              <div class="inp"><textarea id="message" class="fin" name="message" rows="4" required maxlength="2000"><?= htmlspecialchars($contact['message']) ?></textarea></div>
            </div>
            <button class="btn p" type="submit">Send message</button>
          </form>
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

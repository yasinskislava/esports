<?php
/* PAGE: Settings   (file: settings.php)   Styles: css/account-settings.css
   The account and region forms save to the users table. Password changes belong to log in, which is not wired up yet. */
$pageTitle = 'Settings';
$pageCss = 'account-settings.css';
$bodyClass = 'signed-in';
$profileTab = 'settings.php';
require_once __DIR__ . '/lib/account.php';

// Choices for the region form: every country/currency/language the site knows, plus the user's own
$defaults = $pdo->query("SELECT country, currency, language FROM country_defaults")->fetchAll();
$countries = array_unique([...array_column($defaults, 'country'), $user['country']]);
$currencies = array_unique([...array_column($defaults, 'currency'), $user['currency'], 'GBP', 'USD', 'EUR']);
$languages = array_unique([...array_column($defaults, 'language'), $user['language']]);
$countryOptions = array_combine($countries, array_map('country_name', $countries));
$languageOptions = array_combine($languages, array_map('language_name', $languages));
asort($countryOptions);
asort($languageOptions);
sort($currencies);

$errors = [];
$form = $user;

if (is_valid_post()) {
    $section = $_POST['section'] ?? '';
    if ($section === 'account') {
        $form['username'] = trim((string) ($_POST['username'] ?? ''));
        $form['email'] = trim((string) ($_POST['email'] ?? ''));
        $form['phone'] = trim((string) ($_POST['phone'] ?? ''));
        $form['dob'] = (string) ($_POST['dob'] ?? '');

        if (!preg_match('/^[A-Za-z0-9._-]{3,30}$/', $form['username'])) {
            $errors['username'] = 'Use 3 to 30 letters, numbers, dots, dashes or underscores.';
        }
        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 255) {
            $errors['email'] = 'Enter a valid email address.';
        }
        if ($form['phone'] !== '' && !preg_match('/^\+?[0-9 ]{6,19}$/', $form['phone'])) {
            $errors['phone'] = 'Use digits only, optionally starting with +.';
        }
        $dob = DateTimeImmutable::createFromFormat('!Y-m-d', $form['dob']);
        if (!$dob || $dob->format('Y-m-d') !== $form['dob'] || $dob > new DateTimeImmutable('-13 years')) {
            $errors['dob'] = 'Enter your date of birth. You must be at least 13.';
        }
        if (!$errors) {
            $stmt = $pdo->prepare("SELECT username = ? AS taken_username, email = ? AS taken_email
                                   FROM users WHERE (username = ? OR email = ?) AND user_id <> ?");
            $stmt->execute([$form['username'], $form['email'], $form['username'], $form['email'], $uid]);
            foreach ($stmt->fetchAll() as $clash) {
                if ($clash['taken_username']) {
                    $errors['username'] = 'That username is taken.';
                }
                if ($clash['taken_email']) {
                    $errors['email'] = 'Another account uses that email.';
                }
            }
        }
        if (!$errors) {
            $pdo->prepare("UPDATE users SET username = ?, email = ?, phone = ?, dob = ? WHERE user_id = ?")
                ->execute([$form['username'], $form['email'], $form['phone'] === '' ? null : $form['phone'], $form['dob'], $uid]);
            flash('Account details saved.');
            redirect('settings.php');
        }
    } elseif ($section === 'region') {
        $form['country'] = (string) ($_POST['country'] ?? '');
        $form['language'] = (string) ($_POST['language'] ?? '');
        $form['currency'] = (string) ($_POST['currency'] ?? '');
        if (!isset($countryOptions[$form['country']])) {
            $errors['country'] = 'Choose a country from the list.';
        }
        if (!isset($languageOptions[$form['language']])) {
            $errors['language'] = 'Choose a language from the list.';
        }
        if (!in_array($form['currency'], $currencies, true)) {
            $errors['currency'] = 'Choose a currency from the list.';
        }
        if (!$errors) {
            $pdo->prepare("UPDATE users SET country = ?, language = ?, currency = ? WHERE user_id = ?")
                ->execute([$form['country'], $form['language'], $form['currency'], $uid]);
            flash('Region, language and currency saved.');
            redirect('settings.php');
        }
    }
    if ($errors) {
        $flash = ['message' => 'Please fix the highlighted fields.', 'type' => 'err'];
    }
}
$flash ??= take_flash();

/** Error text under a field, if any. */
$fieldError = fn(string $name) => isset($errors[$name])
    ? '<small style="color:var(--red)" id="err-' . $name . '">' . htmlspecialchars($errors[$name]) . '</small>' : '';

require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
<?php require __DIR__ . '/includes/profile-header.php'; ?>

    <!-- Section: Account -->
    <section>
      <div class="wrap">
<?php require __DIR__ . '/includes/flash.php'; ?>
        <div class="grid g2" style="align-items:start">
          <div class="grid">
            <form class="card" method="post" novalidate>
              <?= csrf_field() ?>
              <input type="hidden" name="section" value="account">
              <h3 style="margin-bottom:8px">Account</h3>
              <div class="fl">
                <label for="fi1">Username *</label>
                <div class="inp"><input id="fi1" class="fin" name="username" value="<?= htmlspecialchars($form['username']) ?>" required maxlength="30" autocomplete="username"></div>
                <?= $fieldError('username') ?>
              </div>
              <div class="fl">
                <label for="fi2">Email *</label>
                <div class="inp"><input id="fi2" class="fin" type="email" name="email" value="<?= htmlspecialchars($form['email']) ?>" required maxlength="255" autocomplete="email"></div>
                <?= $fieldError('email') ?>
              </div>
              <div class="fl">
                <label for="fi3">Phone</label>
                <div class="inp"><input id="fi3" class="fin" type="tel" name="phone" value="<?= htmlspecialchars($form['phone'] ?? '') ?>" maxlength="20" autocomplete="tel"></div>
                <?= $fieldError('phone') ?>
              </div>
              <div class="fl">
                <label for="fi4">Date of birth *</label>
                <div class="inp"><input id="fi4" class="fin" type="date" name="dob" value="<?= htmlspecialchars($form['dob']) ?>" required autocomplete="bday"></div>
                <?= $fieldError('dob') ?>
              </div>
              <button type="submit" class="btn s g">Save account</button>
              <p class="note">Password changes will be available once log in is connected.</p>
            </form>
            <form class="card" method="post" novalidate>
              <?= csrf_field() ?>
              <input type="hidden" name="section" value="region">
              <h3 style="margin-bottom:8px">Region, language and currency</h3>
              <div class="fl">
                <label for="fi11">Region / country *</label>
                <div class="inp">
                  <select id="fi11" class="fin" name="country">
                    <?php foreach ($countryOptions as $code => $name): ?>
                    <option value="<?= htmlspecialchars($code) ?>"<?= $code === $form['country'] ? ' selected' : '' ?>><?= htmlspecialchars($name) ?></option>
                    <?php endforeach; ?>
                  </select><span class="mute"><svg class="i" aria-hidden="true"><use href="#icon-chevron-down"/></svg></span>
                </div>
                <?= $fieldError('country') ?>
              </div>
              <div class="fl">
                <label for="fi12">Language *</label>
                <div class="inp">
                  <select id="fi12" class="fin" name="language">
                    <?php foreach ($languageOptions as $code => $name): ?>
                    <option value="<?= htmlspecialchars($code) ?>"<?= $code === $form['language'] ? ' selected' : '' ?>><?= htmlspecialchars($name) ?></option>
                    <?php endforeach; ?>
                  </select><span class="mute"><svg class="i" aria-hidden="true"><use href="#icon-chevron-down"/></svg></span>
                </div>
                <?= $fieldError('language') ?>
              </div>
              <div class="fl">
                <label for="fi13">Marketplace currency *</label>
                <div class="inp">
                  <select id="fi13" class="fin" name="currency">
                    <?php foreach ($currencies as $code): ?>
                    <option value="<?= htmlspecialchars($code) ?>"<?= $code === $form['currency'] ? ' selected' : '' ?>><?= htmlspecialchars($code) ?></option>
                    <?php endforeach; ?>
                  </select><span class="mute"><svg class="i" aria-hidden="true"><use href="#icon-chevron-down"/></svg></span>
                </div>
                <?= $fieldError('currency') ?>
                <small>Saved to your account. Marketplace prices are shown in GBP until exchange rates are loaded.</small>
              </div>
              <button type="submit" class="btn s g">Save region</button>
            </form>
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
              <p class="note"><a href="friends.php#blocked">Blocked users: <?= $accountCounts['blocked'] ?> · Manage</a></p>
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
              <a class="btn s" href="logout.php?csrf=<?= urlencode(csrf_token()) ?>" style="margin-top:12px">Log out</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

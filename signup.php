<?php
/* PAGE: Sign up   (file: signup.php)   Styles: css/signup.css
   Creates a row in the users table and signs the new user in. */
$pageTitle = 'Sign up';
$pageCss = 'signup.css';
$extraJs = ['js/auth-forms.js'];
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/matches.php'; // country_name(), language_name()

// Countries the site knows, with the language and currency each one defaults to
$defaults = [];
foreach ($pdo->query("SELECT country, currency, language FROM country_defaults") as $row) {
    $defaults[$row['country']] = $row;
}
$countryOptions = array_combine(array_keys($defaults), array_map('country_name', array_keys($defaults)));
$languages = array_unique(array_column($defaults, 'language'));
$languageOptions = array_combine($languages, array_map('language_name', $languages));
asort($countryOptions);
asort($languageOptions);

$form = ['email' => '', 'username' => '', 'phone' => '', 'country' => 'GB', 'language' => 'en', 'dob' => '', 'terms' => false];
$errors = [];

if (is_valid_post()) {
    foreach (['email', 'username', 'phone', 'country', 'language', 'dob'] as $field) {
        $form[$field] = trim((string) ($_POST[$field] ?? ''));
    }
    $form['terms'] = !empty($_POST['terms']);
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirm'] ?? '');

    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 255) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if (!preg_match('/^[A-Za-z0-9._-]{3,30}$/', $form['username'])) {
        $errors['username'] = 'Use 3 to 30 letters, numbers, dots, dashes or underscores.';
    }
    if ($form['phone'] !== '' && !preg_match('/^\+?[0-9 ]{6,19}$/', $form['phone'])) {
        $errors['phone'] = 'Use digits only, optionally starting with +.';
    }
    if (!isset($countryOptions[$form['country']])) {
        $errors['country'] = 'Choose a country from the list.';
    }
    if (!isset($languageOptions[$form['language']])) {
        $errors['language'] = 'Choose a language from the list.';
    }
    $dob = DateTimeImmutable::createFromFormat('!Y-m-d', $form['dob']);
    if (!$dob || $dob->format('Y-m-d') !== $form['dob'] || $dob < new DateTimeImmutable('-120 years')) {
        $errors['dob'] = 'Enter your date of birth.';
    } elseif ($dob > new DateTimeImmutable('-16 years')) {
        $errors['dob'] = 'You must be 16 or over.';
    }
    if (strlen($password) < 9 || !preg_match('/[a-z]/', $password) || !preg_match('/[A-Z]/', $password)
        || !preg_match('/[0-9]/', $password) || !preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors['password'] = 'The password does not meet the rules below.';
    } elseif (strlen($password) > 72) {
        $errors['password'] = 'Use 72 characters or fewer.';
    }
    if ($password !== $confirm) {
        $errors['password_confirm'] = 'Passwords do not match.';
    }
    if (!$form['terms']) {
        $errors['terms'] = 'You need to agree to the terms to create an account.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare("SELECT username = ? AS taken_username, email = ? AS taken_email
                               FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$form['username'], $form['email'], $form['username'], $form['email']]);
        foreach ($stmt->fetchAll() as $clash) {
            if ($clash['taken_username']) {
                $errors['username'] = 'That username is taken.';
            }
            if ($clash['taken_email']) {
                $errors['email'] = 'An account with that email already exists. Log in instead.';
            }
        }
    }

    if (!$errors) {
        try {
            $pdo->prepare("INSERT INTO users (email, password, username, role, phone, country, dob, language, currency)
                           VALUES (?, ?, ?, 'user', ?, ?, ?, ?, ?)")
                ->execute([
                    $form['email'],
                    password_hash($password, PASSWORD_DEFAULT),
                    $form['username'],
                    $form['phone'] === '' ? null : $form['phone'],
                    $form['country'],
                    $form['dob'],
                    $form['language'],
                    $defaults[$form['country']]['currency'],
                ]);
            log_in((int) $pdo->lastInsertId());
            flash('Welcome to Star Streams, ' . $form['username'] . '!');
            redirect('profile.php');
        } catch (PDOException $e) {
            if ($e->errorInfo[1] !== 1062) { // 1062: duplicate key (someone took the name a moment ago)
                throw $e;
            }
            $errors['username'] = 'That username or email was just taken. Try another.';
        }
    }
}
$flash = $errors ? ['message' => 'Please fix the highlighted fields.', 'type' => 'err'] : take_flash();

/** Error text under a field, if any. */
$fieldError = fn(string $name) => isset($errors[$name])
    ? '<small style="color:var(--red)" id="err-' . $name . '">' . htmlspecialchars($errors[$name]) . '</small>' : '';
$describedBy = fn(string $name) => isset($errors[$name]) ? ' aria-invalid="true" aria-describedby="err-' . $name . '"' : '';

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
                <p class="note">Your currency is set from your region. Language and currency can be changed later in settings.</p>
              </div>
            </div>
          </div>
          <form class="r" method="post" novalidate>
            <?= csrf_field() ?>
            <h3 style="font-size:24px;margin-bottom:18px">Create account</h3>
<?php require __DIR__ . '/includes/flash.php'; ?>
            <div class="f2">
              <div class="fl">
                <label for="fi3">Email address *</label>
                <div class="inp"><input id="fi3" class="fin" type="email" name="email" value="<?= htmlspecialchars($form['email']) ?>" required maxlength="255" autocomplete="email"<?= $describedBy('email') ?>></div>
                <?= $fieldError('email') ?>
              </div>
              <div class="fl">
                <label for="fi4">Username *</label>
                <div class="inp"><input id="fi4" class="fin" name="username" value="<?= htmlspecialchars($form['username']) ?>" required maxlength="30" autocomplete="username"<?= $describedBy('username') ?>></div>
                <?= $fieldError('username') ?: '<small>3 to 30 letters, numbers, dots, dashes or underscores. Must be unique.</small>' ?>
              </div>
              <div class="fl">
                <label for="fi5">Phone number (optional)</label>
                <div class="inp"><input id="fi5" class="fin" type="tel" name="phone" value="<?= htmlspecialchars($form['phone']) ?>" maxlength="20" autocomplete="tel"<?= $describedBy('phone') ?>></div>
                <?= $fieldError('phone') ?>
              </div>
              <div class="fl">
                <label for="fi6">Region / country *</label>
                <div class="inp">
                  <select id="fi6" class="fin" name="country" autocomplete="country"<?= $describedBy('country') ?>>
                    <?php foreach ($countryOptions as $code => $name): ?>
                    <option value="<?= htmlspecialchars($code) ?>" data-language="<?= htmlspecialchars($defaults[$code]['language']) ?>"<?= $code === $form['country'] ? ' selected' : '' ?>><?= htmlspecialchars($name) ?></option>
                    <?php endforeach; ?>
                  </select><span class="mute"><svg class="i" aria-hidden="true"><use href="#icon-chevron-down"/></svg></span>
                </div>
                <?= $fieldError('country') ?>
              </div>
              <div class="fl">
                <label for="fi7">Preferred language *</label>
                <div class="inp">
                  <select id="fi7" class="fin" name="language"<?= $describedBy('language') ?>>
                    <?php foreach ($languageOptions as $code => $name): ?>
                    <option value="<?= htmlspecialchars($code) ?>"<?= $code === $form['language'] ? ' selected' : '' ?>><?= htmlspecialchars($name) ?></option>
                    <?php endforeach; ?>
                  </select><span class="mute"><svg class="i" aria-hidden="true"><use href="#icon-chevron-down"/></svg></span>
                </div>
                <?= $fieldError('language') ?>
              </div>
              <div class="fl">
                <label for="fi8">Date of birth *</label>
                <div class="inp"><input id="fi8" class="fin" type="date" name="dob" value="<?= htmlspecialchars($form['dob']) ?>" required autocomplete="bday"<?= $describedBy('dob') ?>></div>
                <?= $fieldError('dob') ?: '<small>You must be 16 or over.</small>' ?>
              </div>
            </div>
            <div class="f2">
              <div>
                <div class="fl">
                  <label for="fi9">Password *</label>
                  <div class="inp">
                    <input id="fi9" class="fin" type="password" name="password" required maxlength="72" autocomplete="new-password"<?= $describedBy('password') ?>><button type="button" class="x" aria-label="Show password" aria-controls="fi9">Show</button>
                  </div>
                  <?= $fieldError('password') ?>
                </div>
                <div class="meter" data-for="fi9" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
                <small class="mute" id="fi9-strength" aria-live="polite"></small>
              </div>
              <div>
                <div class="fl">
                  <label for="fi10">Confirm password *</label>
                  <div class="inp">
                    <input id="fi10" class="fin" type="password" name="password_confirm" required maxlength="72" autocomplete="new-password"<?= $describedBy('password_confirm') ?>><button type="button" class="x" aria-label="Show password" aria-controls="fi10">Show</button>
                  </div>
                  <?= $fieldError('password_confirm') ?>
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
              <label class="ck"><input class="box" type="checkbox" name="terms" value="1"<?= $form['terms'] ? ' checked' : '' ?><?= $describedBy('terms') ?>><span>I agree to the Terms of Service and Privacy Policy</span></label>
              <?= $fieldError('terms') ?>
            </div>
            <button type="submit" class="btn g" style="width:100%;justify-content:center;margin:14px 0">Create account</button>
            <p class="note">Already have an account? <a href="login.php" style="color:var(--gold)">Log in</a></p>
          </form>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
/* PAGE: Log in   (file: login.php)   Styles: css/login.css
   Checks the email or username and password against the users table and signs the user in. */
$pageTitle = 'Log in';
$pageCss = 'login.css';
$extraJs = ['js/auth-forms.js'];
require_once __DIR__ . '/lib/auth.php';

$login = '';
$remember = true;
$error = null;

if (is_valid_post()) {
    $login = trim((string) ($_POST['login'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $remember = !empty($_POST['remember']);

    if ($login === '' || $password === '') {
        $error = 'Enter your email or username and your password.';
    } else {
        $stmt = $pdo->prepare("SELECT user_id, password FROM users WHERE email = ? OR username = ? LIMIT 1");
        $stmt->execute([$login, $login]);
        $row = $stmt->fetch();
        if ($row && password_verify($password, $row['password'])) {
            if (password_needs_rehash($row['password'], PASSWORD_DEFAULT)) {
                $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?")
                    ->execute([password_hash($password, PASSWORD_DEFAULT), $row['user_id']]);
            }
            log_in((int) $row['user_id'], $remember);
            flash('Welcome back!');
            redirect('profile.php');
        }
        $error = 'That email, username or password is not right.';
    }
}
$flash = $error !== null ? ['message' => $error, 'type' => 'err'] : take_flash();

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
          <form class="r" method="post" novalidate>
            <?= csrf_field() ?>
            <h3 style="font-size:24px;margin-bottom:18px">Log in</h3>
<?php require __DIR__ . '/includes/flash.php'; ?>
            <div class="fl">
              <label for="fi1">Email or username *</label>
              <div class="inp"><input id="fi1" class="fin" name="login" value="<?= htmlspecialchars($login) ?>" required maxlength="255" autocomplete="username" autofocus></div>
            </div>
            <div class="fl">
              <label for="fi2">Password *</label>
              <div class="inp">
                <input id="fi2" class="fin" type="password" name="password" required autocomplete="current-password"><button type="button" class="x" aria-label="Show password" aria-controls="fi2">Show</button>
              </div>
            </div>
            <div class="rb">
              <label class="ck"><input class="box" type="checkbox" name="remember" value="1"<?= $remember ? ' checked' : '' ?>><span>Remember me</span></label>
              <a class="note" style="margin:0" role="button" tabindex="0">Forgot password?</a>
            </div>
            <button type="submit" class="btn g" style="width:100%;justify-content:center;margin:16px 0">Log in</button>
            <div class="inp" style="justify-content:center">Continue with Google</div>
            <p class="note">New to Star Streams? <a href="signup.php" style="color:var(--gold)">Sign up</a></p>
          </form>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

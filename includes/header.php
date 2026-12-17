<?php
/**
 * Shared page header: <head>, SVG icon sprite, skip link and navigation bar.
 *
 * Set before requiring:
 *   $pageTitle  page name shown in the <title> (" | Star Streams" is appended)
 *   $pageCss    stylesheet file inside css/, e.g. "home.css"
 *   $activeTab  (optional) nav tab file to mark as current, e.g. "index.php"
 *   $bodyClass  (optional) class for <body>, e.g. "signed-in"
 *   $extraCss   (optional) array of extra stylesheet URLs, loaded before the shared and page stylesheets
 *   $extraJs    (optional) array of script URLs (or [url, integrity] pairs), loaded at the end of <body>
 *   $notificationCount (optional) badge on "Notifications" in the profile menu (set by lib/account.php)
 */
// Session keeps the Gemini chat conversation between pages (see includes/footer.php, api/chat.php)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$chatHistory = $_SESSION['chat_history'] ?? [];
$chatSeq = $_SESSION['chat_seq'] ?? 0;
$logoutUrl = 'logout.php?csrf=' . urlencode($_SESSION['csrf'] ?? '');
$isLoggedIn = isset($_SESSION['user_id']);
session_write_close(); // pages only read the session; don't block parallel chat requests

$activeTab = $activeTab ?? '';
$bodyClass = $bodyClass ?? '';
// Signed-in visitors get the profile menu instead of "Log in" / "Sign up" (css/shared/nav.css)
if ($isLoggedIn && !preg_match('/\bsigned-in\b/', $bodyClass)) {
    $bodyClass = trim($bodyClass . ' signed-in');
}
$extraCss = $extraCss ?? [];
$extraJs = $extraJs ?? [];
$navTabs = [
    'index.php'       => 'Home',
    'tournaments.php' => 'Tournaments',
    'teams.php'       => 'Teams and players',
    'live.php'        => 'Live hub',
    'marketplace.php' => 'Marketplace',
    'about.php'       => 'About and contact',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($pageTitle) ?> | Star Streams</title>
  <meta name="description" content="Star Streams, the National eSports League website powered by Google Gemini (design prototype).">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

  <!-- Google Fonts -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Barlow:wght@400;500;600&display=swap">

<?php foreach ($extraCss as $href): ?>
  <link rel="stylesheet" href="<?= htmlspecialchars($href) ?>">
<?php endforeach; ?>

  <!-- Shared styles (every page). Order matters: later files override earlier ones. -->
<?php foreach (['tokens', 'base', 'nav', 'footer', 'chat-widget', 'theme-light'] as $sharedCss): ?>
  <link rel="stylesheet" href="css/shared/<?= $sharedCss ?>.css">
<?php endforeach; ?>

  <!-- Styles for this page -->
  <link rel="stylesheet" href="css/<?= htmlspecialchars($pageCss) ?>">

  <!-- Gemini chat widget (shared by every page) -->
  <link rel="stylesheet" href="css/chat.css">
</head>

<body<?= $bodyClass !== '' ? ' class="' . htmlspecialchars($bodyClass) . '"' : '' ?>>
  <!-- SVG icon sprite: every icon on the site is defined once here and reused with <use> -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="icon-check" viewBox="0 0 24 24"><path d="M5 12l5 5L20 7"/></symbol>
    <symbol id="icon-chevron-down" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol>
    <symbol id="icon-arrow-left" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></symbol>
    <symbol id="icon-heart" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></symbol>
    <symbol id="icon-play" viewBox="0 0 24 24"><polygon points="6 4 20 12 6 20" fill="currentColor"/></symbol>
    <symbol id="icon-volume-muted" viewBox="0 0 24 24"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19" fill="currentColor"/><path d="M22 9l-6 6M16 9l6 6"/></symbol>
    <symbol id="icon-copy" viewBox="0 0 24 24"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v1"/></symbol>
    <symbol id="icon-pause" viewBox="0 0 24 24"><rect x="6" y="4" width="4" height="16" fill="currentColor"/><rect x="14" y="4" width="4" height="16" fill="currentColor"/></symbol>
    <symbol id="icon-volume" viewBox="0 0 24 24"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19" fill="currentColor"/><path d="M15.5 8.5a5 5 0 0 1 0 7M19 5a10 10 0 0 1 0 14"/></symbol>
    <symbol id="icon-settings" viewBox="0 0 24 24"><path d="M4 7h9M17 7h3M4 17h3M11 17h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/></symbol>
    <symbol id="icon-theatre" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="12" rx="1"/></symbol>
    <symbol id="icon-fullscreen" viewBox="0 0 24 24"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></symbol>
    <symbol id="icon-gift" viewBox="0 0 24 24"><rect x="3" y="8" width="18" height="4"/><rect x="5" y="12" width="14" height="9"/><path d="M12 8v13M7.5 8a2.5 2.5 0 0 1 0-5C10 3 12 8 12 8s2-5 4.5-5a2.5 2.5 0 0 1 0 5"/></symbol>
    <symbol id="icon-star-outline" viewBox="0 0 24 24"><polygon points="12 2 15 9 22 9.5 16.5 14.5 18 22 12 18 6 22 7.5 14.5 2 9.5 9 9"/></symbol>
    <symbol id="icon-dot" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5" fill="currentColor"/></symbol>
    <symbol id="icon-share" viewBox="0 0 24 24"><path d="M4 12v7a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-7M16 6l-4-4-4 4M12 2v13"/></symbol>
    <symbol id="icon-more" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.6" fill="currentColor"/><circle cx="12" cy="12" r="1.6" fill="currentColor"/><circle cx="12" cy="19" r="1.6" fill="currentColor"/></symbol>
    <symbol id="icon-collapse-chat" viewBox="0 0 24 24"><path d="M4 12h12M12 8l4 4-4 4M20 5v14"/></symbol>
    <symbol id="icon-pin" viewBox="0 0 24 24"><path d="M12 17v5M9 3h6l-1 6 3 3H7l3-3z"/></symbol>
    <symbol id="icon-flame" viewBox="0 0 24 24"><path d="M12 2s5 4 5 9a5 5 0 0 1-10 0c0-2 1-3 2-4 0 2 1 3 2 3 0-3-1-5 1-8z"/></symbol>
    <symbol id="icon-smile" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><circle cx="9" cy="10" r="1" fill="currentColor"/><circle cx="15" cy="10" r="1" fill="currentColor"/></symbol>
    <symbol id="icon-star-gold" viewBox="0 0 24 24"><polygon points="12 2 15 9 22 9.5 16.5 14.5 18 22 12 18 6 22 7.5 14.5 2 9.5 9 9" fill="#FFC83D" stroke="none"/></symbol>
    <symbol id="icon-bell-off" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M3 3l18 18"/></symbol>
    <symbol id="icon-grip" viewBox="0 0 24 24"><g fill="currentColor"><circle cx="9" cy="6" r="1.5"/><circle cx="15" cy="6" r="1.5"/><circle cx="9" cy="12" r="1.5"/><circle cx="15" cy="12" r="1.5"/><circle cx="9" cy="18" r="1.5"/><circle cx="15" cy="18" r="1.5"/></g></symbol>
    <symbol id="icon-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
    <symbol id="icon-minus" viewBox="0 0 24 24"><path d="M5 12h14"/></symbol>
    <symbol id="icon-send" viewBox="0 0 24 24"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4z"/></symbol>
    <symbol id="icon-close" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></symbol>
  </svg>

  <!-- Skip link: visible only when a keyboard user presses Tab -->
  <a class="sk" href="#main">Skip to main content</a>

  <!-- ============================================================
       NAVIGATION BAR (logo, search, light/dark switch, log in, profile menu, page tabs)
       ============================================================ -->
  <nav aria-label="Main">
    <div class="wrap">
      <a class="logo" href="index.php" aria-label="Star Streams home"><span class="star"></span>Star <b>Streams</b></a>
      <div class="sp"></div>
      <form class="search" role="search" action="search.php" method="get">
        <span class="mg" aria-hidden="true"></span><input class="fin" type="search" name="q" value="<?= htmlspecialchars($siteSearch ?? '') ?>" placeholder="Search teams, players, tournaments…" aria-label="Search teams, players and tournaments">
      </form>
      <input type="checkbox" id="lm" class="tglc" role="switch" title="Switch between dark and light mode" aria-label="Light mode">
      <div class="auth"><a class="btn s" href="login.php">Log in</a><a class="btn g s" href="signup.php">Sign up</a></div>
      <div class="me">
        <a class="av0" href="profile.php" aria-label="Open profile menu"></a>
        <div class="dd" role="menu" aria-label="Profile menu">
          <a href="profile.php">My profile</a><a href="friends.php">Friends</a><a href="messages.php">Messages</a><a href="settings.php">Settings</a><a href="profile.php">Notifications<?= !empty($notificationCount) ? ' <span class="badge">' . (int) $notificationCount . '</span>' : '' ?></a><a href="<?= htmlspecialchars($logoutUrl) ?>">Log out</a>
        </div>
      </div>
    </div>
    <div class="tabs">
      <?php foreach ($navTabs as $file => $label): ?><a href="<?= $file ?>"<?= $file === $activeTab ? ' aria-current="page"' : '' ?>><?= $label ?></a><?php endforeach; ?>

    </div>
  </nav>


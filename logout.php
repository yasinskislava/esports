<?php
/* Log out (file: logout.php). Linked from the profile menu with the CSRF token in the URL. */
require_once __DIR__ . '/lib/auth.php';

$token = (string) ($_POST['csrf'] ?? $_GET['csrf'] ?? '');
if (hash_equals(csrf_token(), $token)) {
    log_out();
    flash('You are logged out.');
}
redirect('login.php');

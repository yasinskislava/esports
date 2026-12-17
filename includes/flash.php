<?php
/** Shows the message left by the last action. Set $flash = take_flash() (lib/auth.php) before the header. */
if (!empty($flash)): ?>
        <p class="flash<?= $flash['type'] === 'err' ? ' err' : '' ?>" role="status"><?= htmlspecialchars($flash['message']) ?></p>
<?php endif; ?>

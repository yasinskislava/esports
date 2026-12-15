<?php
/* PAGE: Tournaments   (file: tournaments.php)   Styles: css/tournaments.css */
$pageTitle = 'Tournaments';
$pageCss = 'tournaments.css';
$activeTab = 'tournaments.php';
require_once './lib/db.php';
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query("SELECT tr.*, g.name AS game
                     FROM tournaments tr
                     JOIN games g USING (game_id)
                     ORDER BY tr.started_at");
$tournaments = $stmt->fetchAll();

?>
  <main id="main" tabindex="-1">
    <div class="wrap ph">
      <h1>Tournaments</h1>
      <p>
        Search by game or streamer. Gemini recommends events based on what you watch. Select a tournament to see its broadcasts.
      </p>
    </div>

    <!-- Section: NeSL Grand Championship -->
    <section>
      <div class="wrap">
        <div class="inp" style="max-width:520px">Search tournaments, games or streamers…</div>
        <div class="chips">
          <span class="chip on" role="button" tabindex="0" aria-pressed="true">All games</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Valorant</span><span class="chip" role="button" tabindex="0" aria-pressed="false">League of Legends</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Rocket League</span><span class="chip" role="button" tabindex="0" aria-pressed="false">Streamers I follow</span>
        </div>
        <div class="grid g3">
          <?php foreach($tournaments as $tournament): ?>
          <a href="tournament.php">
            <div class="card tc gb">
              <div class="banner" style="background:linear-gradient(135deg,#3b2a63,#B58AFF)">
                <span class="tag" style="position:absolute;right:14px;top:14px;background:#000a"><?= $tournament['game'] ?></span>
              </div>
              <div class="body">
                <h3><?= $tournament['title'] ?></h3>
                <span class="mute"><?= $tournament['location'] ?> · <?= $tournament['started_at'] ?></span>
                <div class="prize">£<?= $tournament['prize'] ?></div>
                <small class="mute">Prize pool</small>
              </div>
            </div>
          </a>
          <?php endforeach ?>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
/* PAGE: Tournaments   (file: tournaments.php)   Styles: css/tournaments.css */
$pageTitle = 'Tournaments';
$pageCss = 'tournaments.css';
$activeTab = 'tournaments.php';
require_once './lib/db.php';
require_once './lib/filters.php';

$games = $pdo->query("SELECT game_id, name FROM games ORDER BY name")->fetchAll();
$gameOptions = array_column($games, 'name', 'game_id');

$selectedGame = query_id('game') ?? "";
if (!isset($gameOptions[$selectedGame])) {
    $selectedGame = null;
}
$tournamentsUrl = fn(array $changes) => filter_url('tournaments.php', ['game' => $selectedGame], $changes, 'list');

$sql = "SELECT tr.*, g.name AS game
        FROM tournaments tr
        JOIN games g USING (game_id)";
$params = [];
if ($selectedGame !== null) {
    $sql .= " WHERE tr.game_id = ?";
    $params[] = $selectedGame;
}
$sql .= " ORDER BY tr.started_at";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tournaments = $stmt->fetchAll();

function utilDate(string $rawString): string
{
  $arr = explode("-", $rawString);
  $months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
  $index = ((int) $arr[1]) - 1;
  $month = $months[$index];
  return $arr[2] . " " . $month;
}

function utilPrize(string $rawString): string
{
  return trim(strrev(chunk_split(strrev($rawString), 3, ' ')));
}

require_once __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
    <div class="wrap ph">
      <h1>Tournaments</h1>
      <p>
        Search by game or streamer. Gemini recommends events based on what you watch. Select a tournament to see its broadcasts.
      </p>
    </div>

    <!-- Section: Tournament list -->
    <section id="list">
      <div class="wrap">
        <div class="inp" style="max-width:520px">Search tournaments, games or streamers…</div>
        <?php
        $chipOptions = $gameOptions;
        $chipSelected = $selectedGame;
        $chipUrl = fn(?int $id) => $tournamentsUrl(['game' => $id]);
        $chipAllLabel = 'All games';
        $chipLabel = 'Filter tournaments by game';
        require __DIR__ . '/includes/filter-chips.php';
        ?>
        <div class="grid g3">
          <?php foreach($tournaments as $tournament): ?>
          <a href="tournament.php?tournament-id=<?= urlencode($tournament['tournament_id']) ?>">
            <div class="card tc gb">
              <div class="banner" style="background:linear-gradient(135deg,#3b2a63,#B58AFF)">
                <span class="tag" style="position:absolute;right:14px;top:14px;background:#000a"><?= htmlspecialchars($tournament['game']) ?></span>
              </div>
              <div class="body">
                <h3><?= htmlspecialchars($tournament['title']) ?></h3>
                <span class="mute"><?= htmlspecialchars($tournament['location']) ?> · <?= htmlspecialchars(utilDate($tournament['started_at'])) ?></span>
                <div class="prize">£<?= htmlspecialchars(utilPrize($tournament['prize'])) ?></div>
                <small class="mute">Prize pool</small>
              </div>
            </div>
          </a>
          <?php endforeach ?>
          <?php if (!$tournaments): ?>
          <p class="mute">No tournaments for this game yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

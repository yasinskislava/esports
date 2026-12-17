<?php
/* PAGE: Site search   (file: search.php?q=...)   Styles: css/teams.css
   Results from the search box in the navigation bar. */
$pageTitle = 'Search';
$pageCss = 'teams.css';
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/helper.php';
require_once __DIR__ . '/lib/matches.php';

$siteSearch = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 100);
$results = ['teams' => [], 'players' => [], 'tournaments' => [], 'products' => []];

if ($siteSearch !== '') {
    $like = '%' . addcslashes($siteSearch, '%_\\') . '%';
    $run = function (string $sql, array $params) use ($pdo): array {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    };
    $results['teams'] = $run("SELECT t.team_id, t.name, t.country, g.name AS game
                              FROM teams t JOIN games g USING (game_id)
                              WHERE t.name LIKE ? ORDER BY t.name LIMIT 12", [$like]);
    $results['players'] = $run("SELECT p.username, p.first_name, p.last_name, t.team_id, t.name AS team
                                FROM players p
                                LEFT JOIN player_team pt ON pt.player_id = p.player_id AND pt.left_at IS NULL
                                LEFT JOIN teams t ON t.team_id = pt.team_id
                                WHERE p.username LIKE ? OR CONCAT(p.first_name, ' ', p.last_name) LIKE ?
                                ORDER BY p.username LIMIT 12", [$like, $like]);
    $results['tournaments'] = $run("SELECT tr.*, g.name AS game
                                    FROM tournaments tr JOIN games g USING (game_id)
                                    WHERE tr.title LIKE ? OR tr.location LIKE ? OR g.name LIKE ?
                                    ORDER BY tr.started_at DESC LIMIT 12", [$like, $like, $like]);
    $results['products'] = $run("SELECT p.title, p.price, p.team_id, t.name AS team
                                 FROM products p JOIN teams t USING (team_id)
                                 WHERE p.title LIKE ? ORDER BY p.title LIMIT 12", [$like]);
}
$total = array_sum(array_map('count', $results));
$pageTitle = $siteSearch !== '' ? "Search: $siteSearch" : 'Search';

require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
    <div class="wrap ph">
      <h1>Search</h1>
      <p><?= $siteSearch === '' ? 'Type in the search box above to find teams, players, tournaments and merch.' : plural_results($total) . ' for “' . htmlspecialchars($siteSearch) . '”.' ?></p>
    </div>

    <section style="padding-top:24px">
      <div class="wrap">
        <?php if ($results['teams']): ?>
        <h2 style="margin:0 0 18px;font-size:26px">Teams</h2>
        <div class="grid g4" style="margin-bottom:36px">
          <?php foreach ($results['teams'] as $team): ?>
          <a href="teams.php?team=<?= (int) $team['team_id'] ?>#team">
          <div class="card">
            <div class="fav" style="border:0;padding:0">
              <div class="crest"><?= htmlspecialchars(team_initials($team['name'])) ?></div>
              <div><h3><?= htmlspecialchars($team['name']) ?></h3><span class="mute"><?= htmlspecialchars($team['game']) ?> · <?= htmlspecialchars(country_name($team['country'])) ?></span></div>
            </div>
          </div>
          </a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($results['players']): ?>
        <h2 style="margin:0 0 18px;font-size:26px">Players</h2>
        <div class="grid g4" style="margin-bottom:36px">
          <?php foreach ($results['players'] as $player): ?>
          <a href="<?= $player['team_id'] ? 'teams.php?team=' . (int) $player['team_id'] . '#team' : '#' ?>">
          <div class="card">
            <div class="fav" style="border:0;padding:0">
              <div class="crest"><?= htmlspecialchars(mb_strtoupper(mb_substr($player['first_name'], 0, 1) . mb_substr($player['last_name'], 0, 1))) ?></div>
              <div><h3><?= htmlspecialchars($player['username']) ?></h3><span class="mute"><?= htmlspecialchars($player['first_name'] . ' ' . $player['last_name']) ?> · <?= htmlspecialchars($player['team'] ?? 'Free agent') ?></span></div>
            </div>
          </div>
          </a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($results['tournaments']): ?>
        <h2 style="margin:0 0 18px;font-size:26px">Tournaments</h2>
        <div class="grid g4" style="margin-bottom:36px">
          <?php foreach ($results['tournaments'] as $tournament): ?>
          <a href="tournament.php?tournament-id=<?= (int) $tournament['tournament_id'] ?>">
          <div class="card">
            <?= status_tag(tournament_status($tournament)) ?>
            <h3 style="margin-top:8px"><?= htmlspecialchars($tournament['title']) ?></h3>
            <span class="mute"><?= htmlspecialchars($tournament['game']) ?> · <?= htmlspecialchars($tournament['location']) ?> · <?= htmlspecialchars(utilDate($tournament['started_at'])) ?></span>
          </div>
          </a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($results['products']): ?>
        <h2 style="margin:0 0 18px;font-size:26px">Merch</h2>
        <div class="grid g4" style="margin-bottom:36px">
          <?php foreach ($results['products'] as $product): ?>
          <a href="marketplace.php?team=<?= (int) $product['team_id'] ?>#products">
          <div class="card">
            <h3><?= htmlspecialchars($product['title']) ?></h3>
            <span class="mute"><?= htmlspecialchars($product['team']) ?> · £<?= htmlspecialchars($product['price']) ?></span>
          </div>
          </a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($siteSearch !== '' && !$total): ?>
        <p class="mute">Nothing matches. Try a team, player, game or city name.</p>
        <?php endif; ?>
      </div>
    </section>
  </main>
<?php
function plural_results(int $n): string
{
    return $n === 1 ? '1 result' : "$n results";
}
require __DIR__ . '/includes/footer.php';

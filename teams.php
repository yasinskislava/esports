<?php
/* PAGE: Teams and players   (file: teams.php)   Styles: css/teams.css
   ?game=ID filters the table, ?team=ID picks the team shown on the right and in the roster. */
$pageTitle = 'Teams and players';
$pageCss = 'teams.css';
$activeTab = 'teams.php';
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/filters.php';
require_once __DIR__ . '/lib/matches.php';

$gameOptions = array_column($pdo->query("SELECT game_id, name FROM games ORDER BY name")->fetchAll(), 'name', 'game_id');
$selectedGame = query_id('game');
if ($selectedGame !== null && !isset($gameOptions[$selectedGame])) {
    $selectedGame = null;
}
$selectedTeamId = query_id('team');
$teamsUrl = fn(array $changes, string $anchor = '') => filter_url('teams.php', ['game' => $selectedGame, 'team' => $selectedTeamId], $changes, $anchor);

// Every team with the matches it has played (finished) and its current roster size
$sql = "SELECT t.team_id, t.name, t.country, t.created_at, t.finished_at, g.name AS game,
               (SELECT COUNT(*) FROM matches m
                 WHERE (m.team_a_id = t.team_id OR m.team_b_id = t.team_id)
                   AND (SELECT MIN(ml.played_at) FROM match_lineups ml WHERE ml.match_id = m.match_id) < CURDATE()) AS played,
               (SELECT COUNT(DISTINCT m.tournament_id) FROM matches m
                 WHERE m.team_a_id = t.team_id OR m.team_b_id = t.team_id) AS tournaments,
               (SELECT COUNT(*) FROM player_team pt
                 WHERE pt.team_id = t.team_id AND (pt.left_at IS NULL OR pt.left_at > CURDATE())) AS roster
        FROM teams t JOIN games g USING (game_id)";
$params = [];
if ($selectedGame !== null) {
    $sql .= " WHERE t.game_id = ?";
    $params[] = $selectedGame;
}
$sql .= " ORDER BY t.finished_at IS NOT NULL, played DESC, t.name";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$teams = $stmt->fetchAll();

// The highlighted team: the one asked for, else the top of the table
$team = null;
foreach ($teams as $row) {
    if ((int) $row['team_id'] === $selectedTeamId) {
        $team = $row;
    }
}
$team ??= $teams[0] ?? null;

$roster = [];
if ($team) {
    $stmt = $pdo->prepare("SELECT p.player_id, p.username, p.first_name, p.last_name, pt.joined_at,
                                  (SELECT COUNT(*) FROM match_lineups ml
                                    WHERE ml.player_id = p.player_id AND ml.team_id = pt.team_id
                                      AND ml.played_at < CURDATE()) AS played
                           FROM player_team pt JOIN players p USING (player_id)
                           WHERE pt.team_id = ? AND (pt.left_at IS NULL OR pt.left_at > CURDATE())
                           ORDER BY played DESC, p.username");
    $stmt->execute([$team['team_id']]);
    $roster = $stmt->fetchAll();
}
$mostPlayed = max(1, ...array_map(fn($p) => (int) $p['played'], $roster ?: [['played' => 1]]));

require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
    <div class="wrap ph">
      <h1>Teams and players</h1>
      <p>Profiles, rosters and match records.</p>
    </div>

    <!-- Section: Rankings -->
    <section>
      <div class="wrap">
        <?php
        $chipOptions = $gameOptions;
        $chipSelected = $selectedGame;
        $chipUrl = fn(?int $id) => $teamsUrl(['game' => $id, 'team' => null]);
        $chipAllLabel = 'All games';
        $chipLabel = 'Filter teams by game';
        require __DIR__ . '/includes/filter-chips.php';
        ?>
        <div class="grid g2" style="grid-template-columns:1.2fr 1fr">
          <div class="card">
            <h3 style="margin-bottom:8px">Teams by matches played</h3>
            <div class="tw">
              <table class="t">
                <tr>
                  <th>#</th>
                  <th>Team</th>
                  <th>Game</th>
                  <th>Matches</th>
                  <th>Roster</th>
                </tr>
                <?php foreach ($teams as $i => $row): $isOn = $team && $row['team_id'] === $team['team_id']; ?>
                <tr<?= $isOn ? ' aria-current="true" style="background:rgba(0,191,255,.08)"' : '' ?>>
                  <td><b><?= $i + 1 ?></b></td>
                  <td><a href="<?= htmlspecialchars($teamsUrl(['team' => (int) $row['team_id']], 'team')) ?>"><?= htmlspecialchars($row['name']) ?></a><?= $row['finished_at'] !== null ? ' <small class="mute">(disbanded)</small>' : '' ?></td>
                  <td><?= htmlspecialchars($row['game']) ?></td>
                  <td><?= (int) $row['played'] ?></td>
                  <td><?= (int) $row['roster'] ?></td>
                </tr>
                <?php endforeach; ?>
              </table>
              <?php if (!$teams): ?>
              <p class="mute">No teams for this game yet.</p>
              <?php endif; ?>
            </div>
          </div>
          <?php if ($team): ?>
          <div class="card gb" id="team">
            <div class="fav" style="border:0">
              <div class="crest" style="width:72px;height:72px;font-size:26px"><?= htmlspecialchars(team_initials($team['name'])) ?></div>
              <div>
                <h3><?= htmlspecialchars($team['name']) ?></h3>
                <span class="mute"><?= htmlspecialchars(country_name($team['country'])) ?> · <?= htmlspecialchars($team['game']) ?> · Founded <?= htmlspecialchars(substr($team['created_at'], 0, 4)) ?><?= $team['finished_at'] !== null ? ' · Disbanded ' . htmlspecialchars(substr($team['finished_at'], 0, 4)) : '' ?></span>
              </div>
            </div>
            <div class="grid g2" style="margin-top:10px">
              <div>
                <div class="big" style="font-size:36px"><?= (int) $team['played'] ?></div>
                <small class="mute">Matches played</small>
              </div>
              <div>
                <div class="big" style="font-size:36px"><?= (int) $team['tournaments'] ?></div>
                <small class="mute">Tournaments</small>
              </div>
            </div>
            <p class="note"><a href="marketplace.php?team=<?= (int) $team['team_id'] ?>#products" style="color:var(--gold)">Shop <?= htmlspecialchars($team['name']) ?> merch</a></p>
          </div>
          <?php endif; ?>
        </div>
        <?php if ($team): ?>
        <h2 style="margin:36px 0 18px;font-size:26px"><?= htmlspecialchars($team['name']) ?> roster</h2>
        <div class="grid g4">
          <?php foreach ($roster as $player): ?>
          <div class="card">
            <div class="fav" style="border:0;padding:0 0 12px">
              <div class="crest"><?= htmlspecialchars(mb_strtoupper(mb_substr($player['first_name'], 0, 1) . mb_substr($player['last_name'], 0, 1))) ?></div>
              <div>
                <h3><?= htmlspecialchars($player['username']) ?></h3>
                <span class="mute"><?= htmlspecialchars($player['first_name'] . ' ' . $player['last_name']) ?></span>
              </div>
            </div>
            <div class="srow"><span class="mute">Matches played</span><b><?= (int) $player['played'] ?></b></div>
            <div class="bar"><i style="width:<?= round((int) $player['played'] / $mostPlayed * 100) ?>%"></i></div>
            <div class="srow"><span class="mute">Joined</span><b><?= htmlspecialchars(date('M Y', strtotime($player['joined_at']))) ?></b></div>
          </div>
          <?php endforeach; ?>
          <?php if (!$roster): ?>
          <p class="mute">This team has no active players.</p>
          <?php endif; ?>
        </div>
        <?php endif; ?>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

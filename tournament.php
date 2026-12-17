<?php
/* PAGE: Tournament details   (file: tournament.php)   Styles: css/tournament.css */
$pageTitle = 'Tournament details';
$pageCss = 'tournament.css';
$activeTab = 'tournaments.php';
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/helper.php';
require_once __DIR__ . '/lib/matches.php';

$id = filter_input(INPUT_GET, 'tournament-id', FILTER_VALIDATE_INT) ?: 0;

$stmt = $pdo->prepare("SELECT tr.*, g.name AS game
                       FROM tournaments tr JOIN games g USING (game_id)
                       WHERE tr.tournament_id = ?");
$stmt->execute([$id]);
$tournament = $stmt->fetch();

if (!$tournament) {
    http_response_code(404);
    $pageTitle = 'Tournament not found';
    require __DIR__ . '/includes/header.php';
    ?>
  <main id="main" tabindex="-1">
    <div class="wrap ph">
      <a class="mute" href="tournaments.php"><svg class="i" aria-hidden="true"><use href="#icon-arrow-left"/></svg> All tournaments</a>
      <h1 style="margin-top:16px">Tournament not found</h1>
      <p class="mute">It may have been removed. Pick another one from the list.</p>
    </div>
  </main>
<?php
    require __DIR__ . '/includes/footer.php';
    exit;
}
$pageTitle = $tournament['title'];
$status = tournament_status($tournament);

$matches = fetch_matches($pdo, ['x.tournament_id = ?'], [$id], 'x.played_at, x.match_id');

// Teams taking part, with how many of their matches here they have played
$stmt = $pdo->prepare("SELECT t.team_id, t.name, t.country, COUNT(*) AS matches
                       FROM matches m
                       JOIN teams t ON t.team_id IN (m.team_a_id, m.team_b_id)
                       WHERE m.tournament_id = ?
                       GROUP BY t.team_id ORDER BY t.name");
$stmt->execute([$id]);
$teams = $stmt->fetchAll();

// Schedule: number of matches on each match day
$schedule = [];
foreach ($matches as $match) {
    $day = $match['played_at'] ?? 'TBA';
    $schedule[$day] = ($schedule[$day] ?? 0) + 1;
}

$statusLabel = ['live' => 'Live', 'upcoming' => 'Upcoming', 'finished' => 'Finished'][$status];
$statusClass = ['live' => 'tag rd', 'upcoming' => 'tag', 'finished' => 'tag pu'][$status];

require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
    <div class="wrap ph">
      <a class="mute" href="tournaments.php"><svg class="i" aria-hidden="true"><use href="#icon-arrow-left"/></svg> All tournaments</a>
    </div>

    <section style="padding-top:16px">
      <div class="wrap">
        <div class="card gb" style="padding:0">
          <div style="height:160px;background:linear-gradient(135deg,#B58AFF,#00BFFF)"></div>
          <div class="ci" style="border:0">
            <div class="cmain">
              <?= $status === 'live' ? '<span class="tag rd"><span class="dot"></span> LIVE NOW</span>' : '<span class="' . $statusClass . '">' . $statusLabel . '</span>' ?>
              <h2 style="font-size:34px;margin:10px 0 4px"><?= htmlspecialchars($tournament['title']) ?></h2>
              <p class="mute"><?= htmlspecialchars($tournament['game']) ?> · Organised by NeSL Official · <?= htmlspecialchars($tournament['location']) ?> · <?= htmlspecialchars(utilDate($tournament['started_at'])) ?> – <?= htmlspecialchars($tournament['finished_at'] === null ? 'TBA' : utilDate($tournament['finished_at'])) ?></p>
              <p style="margin-top:10px;color:var(--text2);max-width:680px">
                <?= count($teams) ?> <?= htmlspecialchars($tournament['game']) ?> teams play <?= count($matches) ?> matches in <?= htmlspecialchars($tournament['location']) ?> for a £<?= htmlspecialchars(utilPrize((string) $tournament['prize'])) ?> prize pool.
              </p>
            </div>
            <div class="cact">
              <div class="prize">£<?= htmlspecialchars(utilPrize((string) $tournament['prize'])) ?></div>
              <small class="mute">Prize pool</small><a class="btn p s" role="button" tabindex="0"><svg class="i" aria-hidden="true"><use href="#icon-heart"/></svg> Follow event</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section: Choose a broadcast -->
    <section style="padding-top:0">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2>Choose a broadcast</h2>
            <p>Select a match to open its stream.</p>
          </div>
        </div>
        <div class="grid g3">
          <?php foreach ($matches as $i => $match): $matchStatus = match_status($match['played_at']); ?>
          <a href="stream.php?match=<?= (int) $match['match_id'] ?>">
          <div class="vid">
            <div class="th" style="background:<?= card_gradient($i) ?>">
              <?php if ($matchStatus === 'live'): ?>
              <span class="tag rd" style="position:absolute;left:8px;top:8px;z-index:1"><span class="dot"></span> LIVE</span><span class="dur">LIVE</span>
              <?php else: ?>
              <span class="dur"><?= $matchStatus === 'finished' ? 'REPLAY' : 'UPCOMING' ?></span>
              <?php endif; ?>
            </div>
            <div class="vb">
              <b class="f"><?= htmlspecialchars($match['team_a']) ?> vs <?= htmlspecialchars($match['team_b']) ?></b><span class="mute"><?= htmlspecialchars($match['game']) ?> · Main stream</span><small class="mute"><?= $match['played_at'] ? htmlspecialchars(utilDate($match['played_at'])) . ' · ' : '' ?><?= htmlspecialchars(relative_day($match['played_at'])) ?></small>
            </div>
          </div>
          </a>
          <?php endforeach; ?>
          <?php if (!$matches): ?>
          <p class="mute">The match list has not been announced yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Section: Participating teams -->
    <section style="padding-top:0">
      <div class="wrap">
        <div class="grid g3">
          <div class="card">
            <h3>Participating teams</h3>
            <?php foreach ($teams as $i => $team): ?>
            <a class="fav" href="teams.php?team=<?= (int) $team['team_id'] ?>">
              <div class="crest<?= $i % 2 ? ' b' : '' ?>"><?= htmlspecialchars(team_initials($team['name'])) ?></div>
              <div style="flex:1"><b><?= htmlspecialchars($team['name']) ?></b><br><small class="mute"><?= htmlspecialchars(country_name($team['country'])) ?> · <?= (int) $team['matches'] ?> <?= $team['matches'] == 1 ? 'match' : 'matches' ?></small></div>
            </a>
            <?php endforeach; ?>
            <?php if (!$teams): ?>
            <p class="mute">Teams to be announced.</p>
            <?php endif; ?>
          </div>
          <div class="card">
            <h3>Event schedule</h3>
            <?php $dayNo = 0; foreach ($schedule as $day => $count): $dayNo++; ?>
            <div class="tg"><span>Day <?= $dayNo ?> · <?= $count ?> <?= $count === 1 ? 'match' : 'matches' ?></span><?= $day === date('Y-m-d') ? '<b>Today</b>' : '<span class="mute">' . htmlspecialchars($day === 'TBA' ? 'TBA' : utilDate($day)) . '</span>' ?></div>
            <?php endforeach; ?>
            <?php if (!$schedule): ?>
            <div class="tg"><span>Starts</span><span class="mute"><?= htmlspecialchars(utilDate($tournament['started_at'])) ?></span></div>
            <?php endif; ?>
          </div>
          <div class="card">
            <h3>Event information</h3>
            <div class="tg"><span>Status</span><span class="<?= $statusClass ?>"><?= $statusLabel ?></span></div>
            <div class="tg"><span>Game</span><b><?= htmlspecialchars($tournament['game']) ?></b></div>
            <div class="tg"><span>Location</span><b><?= htmlspecialchars($tournament['location']) ?></b></div>
            <div class="tg"><span>Matches</span><b><?= count($matches) ?></b></div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

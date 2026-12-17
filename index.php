<?php
/* PAGE: Home   (file: index.php)   Styles: css/home.css */
$pageTitle = 'Home';
$pageCss = 'home.css';
$activeTab = 'index.php';
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/helper.php';
require_once __DIR__ . '/lib/matches.php';

$today = date('Y-m-d');

// Tournaments running today
$liveEvents = (int) $pdo->query("SELECT COUNT(*) FROM tournaments
                                  WHERE started_at <= CURDATE() AND (finished_at IS NULL OR finished_at >= CURDATE())")->fetchColumn();

$stats = $pdo->query("SELECT (SELECT COUNT(*) FROM teams WHERE finished_at IS NULL) AS teams,
                             (SELECT COUNT(*) FROM players) AS players,
                             (SELECT COUNT(*) FROM tournaments) AS tournaments")->fetch();

// Live matches first, then the next ones to be played
$featured = fetch_matches($pdo, ['x.played_at >= ?'], [$today], 'x.played_at, x.match_id', 3);
$heroMatch = $featured[0] ?? null;

$news = $pdo->query("SELECT n.news_id, n.title, n.description, n.created_at, g.name AS game
                     FROM news n LEFT JOIN games g USING (game_id)
                     ORDER BY n.created_at DESC LIMIT 3")->fetchAll();

$upcoming = $pdo->query("SELECT tr.*, g.name AS game
                         FROM tournaments tr JOIN games g USING (game_id)
                         WHERE tr.started_at > CURDATE()
                         ORDER BY tr.started_at LIMIT 3")->fetchAll();

require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">

    <!-- Hero banner -->
    <header class="hero">
      <div class="wrap">
        <div>
          <span class="tag"><span class="dot"></span> <?= $liveEvents ?> <?= $liveEvents === 1 ? 'event' : 'events' ?> live now</span>
          <h1>Every match. <span>Every moment.</span></h1>
          <p class="lead">
            The National eSports League’s home for live tournaments, powered by Google Gemini. Join late and Gemini catches you up in seconds.
          </p>
          <div class="cta">
            <a class="btn g" href="live.php">Watch live</a><a class="btn" href="tournaments.php">Find tournaments</a>
          </div>
          <div class="stats">
            <div><b><?= (int) $stats['teams'] ?></b><span class="mute">active teams</span></div>
            <div><b><?= (int) $stats['players'] ?></b><span class="mute">pro players</span></div>
            <div><b><?= (int) $stats['tournaments'] ?></b><span class="mute">tournaments</span></div>
          </div>
        </div>
        <div class="stage gb">
          <div class="grid-bg"></div>
<?php if ($heroMatch): $heroStatus = match_status($heroMatch['played_at']); ?>
          <div class="hud">
            <?= status_tag($heroStatus, $heroMatch['tournament']) ?><span class="tag"><?= htmlspecialchars($heroMatch['game']) ?></span>
          </div>
          <div class="score"><p><?= htmlspecialchars(mb_strtoupper($heroMatch['team_a'])) ?></p> <p>vs</p> <p><?= htmlspecialchars(mb_strtoupper($heroMatch['team_b'])) ?></p><small><?= htmlspecialchars(relative_day($heroMatch['played_at'])) ?> · <?= htmlspecialchars($heroMatch['location']) ?></small></div>
          <div class="catch gb">
            <h4><span class="spark"></span> Gemini catch-up</h4>
            <ul style="margin:0;padding:0">
              <li><b>Ask</b> Open the chat and ask Gemini about <?= htmlspecialchars($heroMatch['team_a']) ?> or <?= htmlspecialchars($heroMatch['team_b']) ?></li>
            </ul>
          </div>
<?php endif; ?>
          <div class="orb"></div>
        </div>
      </div>
    </header>

    <!-- Section: Featured matches -->
    <section>
      <div class="wrap">
        <div class="sh">
          <div>
            <h2>Featured matches</h2>
            <p>Live and starting soon.</p>
          </div>
          <a class="btn" href="tournaments.php">All tournaments</a>
        </div>
        <div class="grid g3">
          <?php foreach ($featured as $match): $status = match_status($match['played_at']); ?>
          <a href="stream.php?match=<?= (int) $match['match_id'] ?>">
          <div class="card gb">
            <?= $status === 'live' ? status_tag('live', $match['game']) : '<span class="tag">' . htmlspecialchars(relative_day($match['played_at']) . ' · ' . $match['game']) . '</span>' ?>
            <div class="teams" style="grid-template-columns:1fr auto 1fr;margin-top:14px">
              <div class="team"><div class="crest" title="<?= htmlspecialchars($match['team_a']) ?>"><?= htmlspecialchars(team_initials($match['team_a'])) ?></div></div>
              <div class="vs">vs</div>
              <div class="team r"><div class="crest b" title="<?= htmlspecialchars($match['team_b']) ?>"><?= htmlspecialchars(team_initials($match['team_b'])) ?></div></div>
            </div>
            <p style="margin-top:12px"><b><?= htmlspecialchars($match['team_a']) ?></b> vs <b><?= htmlspecialchars($match['team_b']) ?></b><br><?= htmlspecialchars($match['tournament']) ?></p>
          </div>
          </a>
          <?php endforeach; ?>
          <?php if (!$featured): ?>
          <p class="empty">No matches scheduled right now.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Section: Esports news -->
    <section style="padding-top:0">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2>Esports news</h2>
            <p>The latest stories from the league.</p>
          </div>
        </div>
        <div class="grid g3">
          <?php foreach ($news as $i => $article): ?>
          <div class="card">
            <div class="art" style="background:<?= card_gradient($i) ?>"></div>
            <span class="tag"><?= htmlspecialchars($article['game'] ?? 'Star Streams') ?></span>
            <h3 style="margin-top:8px"><?= htmlspecialchars($article['title']) ?></h3>
            <p><?= htmlspecialchars($article['description']) ?></p>
            <small class="mute"><?= htmlspecialchars(relative_day(substr($article['created_at'], 0, 10))) ?></small>
          </div>
          <?php endforeach; ?>
          <?php if (!$news): ?>
          <p class="empty">No news yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Section: Upcoming events -->
    <section style="padding-top:0">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2>Upcoming events</h2>
            <p>Countdowns to the biggest tournaments.</p>
          </div>
          <a class="btn" href="tournaments.php">View all</a>
        </div>
        <div class="grid g3">
          <?php foreach ($upcoming as $i => $tournament):
              $left = (new DateTimeImmutable())->diff(new DateTimeImmutable($tournament['started_at'])); ?>
          <a href="tournament.php?tournament-id=<?= (int) $tournament['tournament_id'] ?>">
          <div class="card tc">
            <div class="banner" style="background:<?= card_gradient($i) ?>">
              <span class="tag" style="position:absolute;right:14px;top:14px;background:#000a"><?= htmlspecialchars($tournament['game']) ?></span>
            </div>
            <div class="body">
              <h3><?= htmlspecialchars($tournament['title']) ?></h3>
              <span class="mute"><?= htmlspecialchars($tournament['location']) ?> · <?= htmlspecialchars(utilDate($tournament['started_at'])) ?></span>
              <div class="cd" aria-label="Starts in <?= $left->days ?> days">
                <div><?= sprintf('%02d', $left->days) ?><small>DAYS</small></div>
                <div><?= sprintf('%02d', $left->h) ?><small>HRS</small></div>
                <div><?= sprintf('%02d', $left->i) ?><small>MIN</small></div>
                <div><?= sprintf('%02d', $left->s) ?><small>SEC</small></div>
              </div>
              <div class="prize">£<?= htmlspecialchars(utilPrize((string) $tournament['prize'])) ?></div>
              <small class="mute">Prize pool</small>
            </div>
          </div>
          </a>
          <?php endforeach; ?>
          <?php if (!$upcoming): ?>
          <p class="empty">No upcoming tournaments announced.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

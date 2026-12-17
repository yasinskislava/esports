<?php
/* PAGE: Live hub   (file: live.php?q=&type=&game=&sort=)   Styles: css/live.css
 *
 * Replays are finished matches (played before today); highlights are rows of the
 * `highlights` table whose match is finished. Both open stream.php?match=ID.
 */
$pageTitle = 'Live hub';
$pageCss = 'live.css';
$activeTab = 'live.php';
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/filters.php';
require_once __DIR__ . '/lib/helper.php';
require_once __DIR__ . '/lib/matches.php';

$games = $pdo->query("SELECT game_id, name FROM games ORDER BY name")->fetchAll();
$gameOptions = array_column($games, 'name', 'game_id');

// ---- Filters from the query string ----
$typeOptions = ['replays' => 'Full replays', 'highlights' => 'Highlights'];
$sortOptions = ['newest' => 'Newest first', 'oldest' => 'Oldest first'];

$search = trim((string) ($_GET['q'] ?? ''));
$search = mb_substr($search, 0, 100);
$type = $_GET['type'] ?? '';
$type = isset($typeOptions[$type]) ? $type : null;
$sort = $_GET['sort'] ?? '';
$sort = isset($sortOptions[$sort]) ? $sort : 'newest';
$selectedGame = query_id('game');
if ($selectedGame !== null && !isset($gameOptions[$selectedGame])) {
    $selectedGame = null;
}

$filters = ['q' => $search !== '' ? $search : null, 'type' => $type, 'game' => $selectedGame, 'sort' => $sort !== 'newest' ? $sort : null];
$liveUrl = fn(array $changes) => filter_url('live.php', $filters, $changes, 'results');
$isFiltered = $search !== '' || $type !== null || $selectedGame !== null || $sort !== 'newest';

// ---- Shared conditions: finished matches only, plus game and search ----
$where = ['x.played_at < CURDATE()'];
$params = [];
if ($selectedGame !== null) {
    $where[] = 'x.game_id = ?';
    $params[] = $selectedGame;
}
$like = '%' . addcslashes($search, '%_\\') . '%';
$matchSearch = '(x.team_a LIKE ? OR x.team_b LIKE ? OR x.tournament LIKE ? OR x.game LIKE ?)';

$dir = $sort === 'oldest' ? 'ASC' : 'DESC';

// Replays
$replayWhere = $where;
$replayParams = $params;
if ($search !== '') {
    $replayWhere[] = $matchSearch;
    array_push($replayParams, $like, $like, $like, $like);
}
$replays = $type === 'highlights' ? [] : fetch_matches($pdo, $replayWhere, $replayParams, "x.played_at $dir, x.match_id $dir", $isFiltered ? 48 : 8);

// Highlights
$highlightWhere = $where;
$highlightParams = $params;
if ($search !== '') {
    $highlightWhere[] = "(h.title LIKE ? OR h.description LIKE ? OR $matchSearch)";
    array_push($highlightParams, $like, $like, $like, $like, $like, $like);
}
$highlights = $type === 'replays' ? [] : fetch_highlights($pdo, $highlightWhere, $highlightParams, "x.played_at $dir, h.highlight_id $dir", $isFiltered ? 48 : 8);

// ---- Front page only (no filters) ----
$featured = [];
$recaps = [];
if (!$isFiltered) {
    // Featured: the grand final (last match) of each completed tournament, newest first
    $finals = fetch_matches($pdo, ['x.played_at < CURDATE()', 'x.tournament_finished_at < CURDATE()']);
    foreach ($finals as $m) {
        $featured[$m['tournament_id']] ??= $m;
    }
    $featured = array_slice(array_values($featured), 0, 3);

    $recaps = fetch_highlights($pdo, ['x.played_at < CURDATE()', "h.title LIKE '%recap%'"], [], 'x.played_at DESC, h.highlight_id DESC', 4);
}

// Browse by game: replay counts per game
$counts = $pdo->query("SELECT x.game_id, COUNT(*) AS n FROM " . match_rows_sql() . " x
                       WHERE x.played_at < CURDATE() GROUP BY x.game_id")->fetchAll(PDO::FETCH_KEY_PAIR);
$plural = fn(int $n, string $word) => $n . ' ' . $word . ($n === 1 ? '' : 's');

/** One video card: a replay (match row) or a highlight (highlight row). */
function video_card(array $row): string
{
    $isClip = isset($row['highlight_id']);
    $title = $isClip ? $row['title'] : $row['team_a'] . ' vs ' . $row['team_b'];
    $meta = $isClip ? $row['team_a'] . ' vs ' . $row['team_b'] : $row['game'] . ' · ' . $row['tournament'];
    $sub = ($isClip ? $row['game'] . ' · ' : '') . relative_day($row['played_at']);
    $n = (int) ($isClip ? $row['highlight_id'] : $row['match_id']);
    ob_start(); ?>
          <a href="stream.php?match=<?= (int) $row['match_id'] ?>"<?= $isClip ? ' title="' . htmlspecialchars($row['description']) . '"' : '' ?>>
          <div class="vid">
            <div class="th" style="background:<?= card_gradient($n) ?>"><span class="dur"><?= $isClip ? 'Clip' : 'Replay' ?></span></div>
            <div class="vb">
              <b class="f"><?= htmlspecialchars($title) ?></b><span class="mute"><?= htmlspecialchars($meta) ?></span><small class="mute"><?= htmlspecialchars($sub) ?></small>
            </div>
          </div>
          </a>
<?php
    return ob_get_clean();
}

/** A titled grid of video cards, or a message when it is empty. */
function video_section(string $title, string $intro, array $rows, string $grid = 'g4', string $empty = ''): void
{
    if (!$rows && $empty === '') {
        return;
    } ?>
    <section style="padding:28px 0 0">
      <div class="wrap">
        <div class="sh">
          <div>
            <h2><?= htmlspecialchars($title) ?></h2>
            <?php if ($intro !== ''): ?><p><?= htmlspecialchars($intro) ?></p><?php endif; ?>
          </div>
        </div>
        <div class="grid <?= $grid ?>">
<?php foreach ($rows as $row) { echo video_card($row); } ?>
          <?php if (!$rows): ?><p class="empty"><?= htmlspecialchars($empty) ?></p><?php endif; ?>
        </div>
      </div>
    </section>
<?php
}

require __DIR__ . '/includes/header.php';
?>
  <main id="main" tabindex="-1">
    <div class="wrap ph">
      <h1>Live hub</h1>
      <p>
        Watch past tournaments, highlights and famous clips. Live events and upcoming matches are on the Tournaments page.
      </p>
    </div>

    <!-- Section: Search and filters -->
    <section id="results" style="padding-bottom:0">
      <div class="wrap">
        <form class="ctl" method="get" action="live.php#results" role="search">
          <?php if ($type !== null): ?><input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>"><?php endif; ?>
          <?php if ($selectedGame !== null): ?><input type="hidden" name="game" value="<?= $selectedGame ?>"><?php endif; ?>
          <label class="inp" style="flex:1"><input class="fin" type="search" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search replays, highlights and clips…" aria-label="Search replays, highlights and clips"></label>
          <label class="inp"><span class="mute">Sort:</span>
            <select class="fin" name="sort" aria-label="Sort" onchange="this.form.submit()">
              <?php foreach ($sortOptions as $value => $label): ?>
              <option value="<?= $value ?>"<?= $value === $sort ? ' selected' : '' ?>><?= $label ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <button class="btn s" type="submit">Search</button>
        </form>
        <nav class="chips" style="margin:0" aria-label="Filter replays">
          <a class="chip<?= $type === null ? ' on' : '' ?>" href="<?= htmlspecialchars($liveUrl(['type' => null])) ?>"<?= $type === null ? ' aria-current="true"' : '' ?>>All</a>
          <?php foreach ($typeOptions as $value => $label): $on = $type === $value; ?>
          <a class="chip<?= $on ? ' on' : '' ?>" href="<?= htmlspecialchars($liveUrl(['type' => $on ? null : $value])) ?>"<?= $on ? ' aria-current="true"' : '' ?>><?= $label ?></a>
          <?php endforeach; ?>
          <?php foreach ($gameOptions as $id => $name): $on = $selectedGame === $id; ?>
          <a class="chip<?= $on ? ' on' : '' ?>" href="<?= htmlspecialchars($liveUrl(['game' => $on ? null : $id])) ?>"<?= $on ? ' aria-current="true"' : '' ?>><?= htmlspecialchars($name) ?></a>
          <?php endforeach; ?>
        </nav>
        <?php if ($isFiltered): ?>
        <p class="mute" style="margin:14px 0 0">
          <?= $plural(count($replays), 'replay') ?> and <?= $plural(count($highlights), 'highlight') ?><?= $search !== '' ? ' for “' . htmlspecialchars($search) . '”' : '' ?>.
          <a href="live.php">Clear filters</a>
        </p>
        <?php endif; ?>
      </div>
    </section>

<?php
if ($isFiltered) {
    if ($type !== 'highlights') {
        video_section('Full replays', '', $replays, 'g3', 'No replays match these filters.');
    }
    if ($type !== 'replays') {
        video_section('Highlights', '', $highlights, 'g4', 'No highlights match these filters.');
    }
} else {
    video_section('Featured replays', 'Grand finals of completed tournaments.', $featured, 'g3');
    video_section('Recent tournament highlights', '', $highlights, 'g4', 'No highlights yet.');
    video_section('Grand final recaps', 'All the best moments from each final.', $recaps);
    video_section('Latest replays', 'Full broadcasts of finished matches.', $replays, 'g4', 'No replays yet.');
}
?>

    <!-- Section: Browse by game -->
    <section>
      <div class="wrap">
        <div class="sh">
          <div>
            <h2>Browse by game</h2>
          </div>
        </div>
        <div class="grid g4">
          <?php foreach ($games as $i => $game): $id = (int) $game['game_id']; ?>
          <a class="gt" style="background:<?= card_gradient($i) ?>" href="<?= htmlspecialchars(filter_url('live.php', ['game' => $id], [], 'results')) ?>"><b class="f"><?= htmlspecialchars($game['name']) ?></b><small><?= $plural((int) ($counts[$id] ?? 0), 'replay') ?></small></a>
          <?php endforeach; ?>
          <a class="gt" style="background:<?= card_gradient(count($games)) ?>" href="live.php?type=replays#results"><b class="f">All games</b><small><?= $plural((int) array_sum($counts), 'replay') ?></small></a>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

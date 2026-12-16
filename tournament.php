<?php
/* PAGE: Tournament details   (file: tournament.php)   Styles: css/tournament.css */
$pageTitle = 'Tournament details';
$pageCss = 'tournament.css';
$activeTab = 'tournaments.php';
require_once "./lib/db.php";
require_once "./lib/helper.php";

$id = isset($_GET['tournament-id']) ? (int) $_GET['tournament-id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM tournaments WHERE tournament_id = ?");
$stmt->execute([$id]);
$tournament = $stmt->fetch();

$stmt2 = $pdo->prepare("SELECT name FROM games WHERE game_id = ?");
$stmt2->execute([$tournament["game_id"]]);
$game = $stmt2->fetch();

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
              <span class="tag rd"><span class="dot"></span> LIVE NOW</span>
              <h2 style="font-size:34px;margin:10px 0 4px"><?= htmlspecialchars($tournament['title']) ?></h2>
              <p class="mute"><?= htmlspecialchars($game['name']) ?> · Organised by NeSL Official · <?= htmlspecialchars($tournament['location']) ?> · <?= htmlspecialchars(utilDate($tournament['started_at'])) ?> – <?= htmlspecialchars(utilDate($tournament['finished_at'])) ?></p>
              <p style="margin-top:10px;color:var(--text2);max-width:680px">
                The biggest event of the NeSL season. Sixteen teams compete across three weeks for the national title.
              </p>
            </div>
            <div class="cact">
              <div class="prize">£<?= htmlspecialchars(utilPrize($tournament['prize'])) ?></div>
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
          <a href="stream.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#B58AFF,#00BFFF)">
              <span class="tag rd" style="position:absolute;left:8px;top:8px;z-index:1"><span class="dot"></span> LIVE</span><span class="dur">LIVE</span>
            </div>
            <div class="vb">
              <b class="f">Grand Final: Nova vs Eclipse</b><span class="mute">Valorant · Main stream</span><small class="mute">412,806 watching views · Live now</small>
            </div>
          </div>
          </a><a href="stream.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#0a3d66,#00BFFF)">
              <span class="tag rd" style="position:absolute;left:8px;top:8px;z-index:1"><span class="dot"></span> LIVE</span><span class="dur">LIVE</span>
            </div>
            <div class="vb">
              <b class="f">Pre-show with Gemini</b><span class="mute">Valorant · Studio</span><small class="mute">18,204 watching views · Live now</small>
            </div>
          </div>
          </a><a href="replay.php">
          <div class="vid">
            <div class="th" style="background:linear-gradient(135deg,#3b2a63,#B58AFF)"><span class="dur">2:58:33</span></div>
            <div class="vb">
              <b class="f">Semi-final 2 replay</b><span class="mute">Valorant · Main stream</span><small class="mute">96K views · Yesterday</small>
            </div>
          </div>
          </a>
        </div>
      </div>
    </section>

    <!-- Section: Participating teams -->
    <section style="padding-top:0">
      <div class="wrap">
        <div class="grid g3">
          <div class="card">
            <h3>Participating teams</h3>
            <div class="fav">
              <div class="crest">NV</div>
              <b>Nova Esports</b>
            </div>
            <div class="fav">
              <div class="crest b">EC</div>
              <b>Team Eclipse</b>
            </div>
            <div class="fav">
              <div class="crest">VX</div>
              <b>Vortex</b>
            </div>
            <div class="fav">
              <div class="crest b">PL</div>
              <b>Pulse</b>
            </div>
          </div>
          <div class="card">
            <h3>Event schedule</h3>
            <div class="tg"><span>Quarter-finals</span><span class="mute">Dec 16</span></div>
            <div class="tg"><span>Semi-finals</span><span class="mute">Dec 17</span></div>
            <div class="tg"><span>Grand Final</span><b>Dec 18 · 19:00</b></div>
            <div class="tg"><span>Awards</span><span class="mute">Dec 18 · 22:00</span></div>
          </div>
          <div class="card">
            <h3>Event information</h3>
            <div class="tg"><span>Status</span><span class="tag rd">Live</span></div>
            <div class="tg"><span>Game</span><b>Valorant</b></div>
            <div class="tg"><span>Format</span><b>Best of five</b></div>
            <div class="tg"><span>Languages</span><b>EN, ES, FR, JA</b></div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
/* PAGE: Tournaments   (file: tournaments.php)   Styles: css/tournaments.css */
$pageTitle = 'Tournaments';
$pageCss = 'tournaments.css';
$activeTab = 'tournaments.php';
require __DIR__ . '/includes/header.php';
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
          <a href="tournament.php">
          <div class="card tc gb">
            <div class="banner" style="background:linear-gradient(135deg,#B58AFF,#00BFFF)">
              <span class="tag pu" style="position:absolute;left:14px;top:14px"><span class="spark"></span> Gemini pick</span><span class="tag" style="position:absolute;right:14px;top:14px;background:#000a">Valorant</span>
            </div>
            <div class="body">
              <h3>NeSL Grand Championship</h3>
              <span class="mute">London · Dec 18</span>
              <div class="cd">
                <div>09<small>DAYS</small></div>
                <div>14<small>HRS</small></div>
                <div>32<small>MIN</small></div>
                <div>07<small>SEC</small></div>
              </div>
              <div class="prize">£2,500,000</div>
              <small class="mute">Prize pool</small>
            </div>
          </div>
          </a><a href="tournament.php">
          <div class="card tc gb">
            <div class="banner" style="background:linear-gradient(135deg,#0a3d66,#00BFFF)">
              <span class="tag pu" style="position:absolute;left:14px;top:14px"><span class="spark"></span> Gemini pick</span><span class="tag" style="position:absolute;right:14px;top:14px;background:#000a">League of Legends</span>
            </div>
            <div class="body">
              <h3>Apex Masters</h3>
              <span class="mute">Manchester · Jan 12</span>
              <div class="cd">
                <div>34<small>DAYS</small></div>
                <div>02<small>HRS</small></div>
                <div>11<small>MIN</small></div>
                <div>45<small>SEC</small></div>
              </div>
              <div class="prize">£1,000,000</div>
              <small class="mute">Prize pool</small>
            </div>
          </div>
          </a><a href="tournament.php">
          <div class="card tc">
            <div class="banner" style="background:linear-gradient(135deg,#3b2a63,#B58AFF)">
              <span class="tag" style="position:absolute;right:14px;top:14px;background:#000a">Rocket League</span>
            </div>
            <div class="body">
              <h3>Spring Split</h3>
              <span class="mute">Online · Feb 3</span>
              <div class="cd">
                <div>57<small>DAYS</small></div>
                <div>19<small>HRS</small></div>
                <div>50<small>MIN</small></div>
                <div>12<small>SEC</small></div>
              </div>
              <div class="prize">£400,000</div>
              <small class="mute">Prize pool</small>
            </div>
          </div>
          </a><a href="tournament.php">
          <div class="card tc">
            <div class="banner" style="background:linear-gradient(135deg,var(--panel2),#B58AFF)">
              <span class="tag" style="position:absolute;right:14px;top:14px;background:#000a">Valorant</span>
            </div>
            <div class="body">
              <h3>Northern Open</h3>
              <span class="mute">Leeds · Feb 20</span>
              <div class="cd">
                <div>72<small>DAYS</small></div>
                <div>08<small>HRS</small></div>
                <div>05<small>MIN</small></div>
                <div>31<small>SEC</small></div>
              </div>
              <div class="prize">£150,000</div>
              <small class="mute">Prize pool</small>
            </div>
          </div>
          </a><a href="tournament.php">
          <div class="card tc">
            <div class="banner" style="background:linear-gradient(135deg,#0a3d66,#00BFFF)">
              <span class="tag" style="position:absolute;right:14px;top:14px;background:#000a">League of Legends</span>
            </div>
            <div class="body">
              <h3>Rift Cup</h3>
              <span class="mute">Online · Mar 4</span>
              <div class="cd">
                <div>85<small>DAYS</small></div>
                <div>11<small>HRS</small></div>
                <div>40<small>MIN</small></div>
                <div>02<small>SEC</small></div>
              </div>
              <div class="prize">£250,000</div>
              <small class="mute">Prize pool</small>
            </div>
          </div>
          </a><a href="tournament.php">
          <div class="card tc">
            <div class="banner" style="background:linear-gradient(135deg,#B58AFF,#00BFFF)">
              <span class="tag" style="position:absolute;right:14px;top:14px;background:#000a">Rocket League</span>
            </div>
            <div class="body">
              <h3>Turbo League</h3>
              <span class="mute">Glasgow · Mar 18</span>
              <div class="cd">
                <div>99<small>DAYS</small></div>
                <div>21<small>HRS</small></div>
                <div>15<small>MIN</small></div>
                <div>48<small>SEC</small></div>
              </div>
              <div class="prize">£120,000</div>
              <small class="mute">Prize pool</small>
            </div>
          </div>
          </a>
        </div>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
